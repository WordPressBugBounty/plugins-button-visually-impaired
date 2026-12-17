<?php
/**
 * Административные уведомления BVI.
 *
 * Позволяет добавлять уведомления в админке WordPress через option-хранилище:
 * - типы: error|warning|success|info,
 * - поддержка закрываемых уведомлений (is-dismissible),
 * - вывод всех уведомлений или одного по ключу,
 * - автоматическая очистка после вывода.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Utils
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Utils;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Notices::class ) ) {

	/**
	 * Хранит уведомления до показа в админке и удаляет их после вывода.
	 *
	 * @since 2.4.0
	 */
	class Notices {

		/**
		 * Имя опции для хранения уведомлений.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected static string $option_name = 'bvi-notices';

		/**
		 * Регистрирует хуки вывода уведомлений.
		 *
		 * @since 2.4.0
		 */
		public function init(): void {
			add_action( 'admin_notices', [ $this, 'display' ], 12 );
		}

		/**
		 * Добавляет (или обновляет) уведомление по ключу.
		 *
		 * @since 2.4.0
		 *
		 * @param string $setting Ключ уведомления (уникальный идентификатор).
		 * @param string $notice Текст уведомления.
		 * @param string $type Тип уведомления: 'error'|'warning'|'success'|'info'. По умолчанию 'error'.
		 * @param bool   $dismissible Можно ли закрыть уведомление (is-dismissible). По умолчанию true.
		 */
		public static function add( string $setting = '', string $notice = '', string $type = 'error', bool $dismissible = true ): void {
			if ( '' === $setting || '' === $notice ) {
				return;
			}

			$notices         = get_option( self::$option_name, [] );
			$dismissible_css = $dismissible ? 'is-dismissible' : '';

			$notices[ $setting ] = [
				'notice'      => $notice,
				'type'        => $type,
				'dismissible' => $dismissible_css,
			];

			update_option( self::$option_name, $notices );
		}

		/**
		 * Выводит все накопленные уведомления и очищает хранилище.
		 *
		 * @since 2.4.0
		 */
		public static function display(): void {
			$notices = get_option( self::$option_name, [] );

			if ( empty( $notices ) || ! is_array( $notices ) ) {
				return;
			}

			foreach ( $notices as $notice ) {
				$type        = isset( $notice['type'] ) ? (string) $notice['type'] : 'info';
				$dismissible = isset( $notice['dismissible'] ) ? (string) $notice['dismissible'] : '';
				$message     = isset( $notice['notice'] ) ? (string) $notice['notice'] : '';

				if ( '' === $message ) {
					continue;
				}

				echo '<div class="notice notice-' . esc_attr( $type ) . ' ' . esc_attr( $dismissible ) . '"><p>' . esc_html( $message ) . '</p></div>';
			}

			update_option( self::$option_name, [] );
		}

		/**
		 * Выводит уведомление по ключу и очищает хранилище.
		 *
		 * @since 2.4.0
		 *
		 * @param string $setting Ключ уведомления.
		 */
		public static function get( string $setting = '' ): void {
			if ( '' === $setting ) {
				return;
			}

			$notices = get_option( self::$option_name, [] );

			if ( empty( $notices ) || ! is_array( $notices ) || ! isset( $notices[ $setting ] ) ) {
				return;
			}

			$notice      = (array) $notices[ $setting ];
			$type        = isset( $notice['type'] ) ? (string) $notice['type'] : 'info';
			$dismissible = isset( $notice['dismissible'] ) ? (string) $notice['dismissible'] : '';
			$message     = isset( $notice['notice'] ) ? (string) $notice['notice'] : '';

			if ( '' !== $message ) {
				echo '<div class="notice notice-' . esc_attr( $type ) . ' ' . esc_attr( $dismissible ) . '"><p>' . esc_html( $message ) . '</p></div>';
			}

			update_option( self::$option_name, [] );
		}
	}
}
