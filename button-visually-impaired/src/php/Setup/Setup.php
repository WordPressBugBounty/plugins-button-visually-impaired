<?php
/**
 * Класс Setup
 *
 * Инициализация плагина: установка опций при активации, удаление при деинсталляции.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Setup
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup;

use Bvi\Plugin\Widget\Widget;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Setup::class ) ) {

	/**
	 * Класс Setup.
	 *
	 * Отвечает за жизненный цикл плагина: первичную установку и деинсталляцию.
	 *
	 * @since 2.4.0
	 */
	class Setup {

		/**
		 * Регистрирует хуки жизненного цикла плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function init(): void {
			add_action( 'bvi_activation_hook', [ $this, 'install' ], 1 );
			add_action( 'bvi_uninstall_hook', [ $this, 'uninstall' ], 1 );
			add_action( 'init', [ $this, 'upgrade' ], 5 );

			$this->register_widget();
		}

		/**
		 * Регистрирует виджет BVI, если плагин активен в настройках.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function register_widget(): void {
			if ( ! filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN ) ) {
				return;
			}

			add_action( 'widgets_init', static function () {
				register_widget( Widget::class );
			} );
		}

		/**
		 * Установка/обновление опций плагина.
		 *
		 * Использует опцию BVI_OPTION_VERSION_DB для отслеживания версии схемы.
		 * Выполняется только при первичной установке или при повышении версии БД —
		 * недостающие ключи добавляются к уже сохранённым настройкам без их перезаписи.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function install(): void {
			$current_version_db = get_option( BVI_OPTION_VERSION_DB, '0' );

			if ( version_compare( BVI_VERSION_DB, (string) $current_version_db, '<=' ) ) {
				return;
			}

			$option = wp_parse_args( (array) bvi_get_option(), bvi_default_options() );

			bvi_update_option( $option );
			update_option( BVI_OPTION_VERSION_DB, BVI_VERSION_DB, true );
		}

		/**
		 * Обновляет данные плагина до текущей версии схемы (BVI_VERSION_DB), если нужно.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function upgrade(): void {
			$current = (string) get_option( BVI_OPTION_VERSION_DB, '0' );

			if ( version_compare( $current, BVI_VERSION_DB, '>=' ) ) {
				return;
			}

			if ( version_compare( $current, '2', '<' ) ) {
				$this->migrate_link_settings();
			}

			if ( version_compare( $current, '3', '<' ) ) {
				$this->migrate_option_prefix();
			}

			update_option( BVI_OPTION_VERSION_DB, BVI_VERSION_DB, true );
		}

		/**
		 * Переносит текст, цвет и фон кнопки из общих настроек плагина в существующие виджеты.
		 *
		 * Эти настройки убраны из страницы настроек: теперь их задают блок и виджет. Значения виджета
		 * не перезаписываются, а удалённые ключи убираются из опции плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function migrate_link_settings(): void {
			$stored = get_option( BVI_OPTION_NAME );

			if ( ! is_array( $stored ) ) {
				return;
			}

			$legacy = array_intersect_key( $stored, array_flip( [ 'bviLinkText', 'bviLinkColor', 'bviLinkBg' ] ) );

			if ( empty( $legacy ) ) {
				return;
			}

			$widgets = get_option( 'widget_bvi_widget' );

			if ( is_array( $widgets ) ) {
				foreach ( $widgets as $number => $instance ) {
					if ( is_int( $number ) && is_array( $instance ) ) {
						$widgets[ $number ] = $instance + $legacy;
					}
				}

				update_option( 'widget_bvi_widget', $widgets );
			}

			update_option( BVI_OPTION_NAME, array_diff_key( $stored, $legacy ) );
		}

		/**
		 * Убирает префикс `bvi` у ключей опции плагина: `bviActive` → `active`, `bviFontSize` → `fontSize` и т.д.
		 *
		 * Выполняется после migrate_link_settings(), которая ещё читает старые ключи `bviLink*`.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function migrate_option_prefix(): void {
			$stored = get_option( BVI_OPTION_NAME );

			if ( ! is_array( $stored ) ) {
				return;
			}

			$migrated = [];

			foreach ( $stored as $key => $value ) {
				$new_key = is_string( $key ) && preg_match( '/^bvi([A-Z].*)$/', $key, $matches ) ? lcfirst( $matches[1] ) : $key;

				$migrated[ $new_key ] = $value;
			}

			update_option( BVI_OPTION_NAME, $migrated );
		}

		/**
		 * Удаление опций плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function uninstall(): void {
			delete_option( BVI_OPTION_NAME );
			delete_option( BVI_OPTION_VERSION_DB );
		}
	}
}
