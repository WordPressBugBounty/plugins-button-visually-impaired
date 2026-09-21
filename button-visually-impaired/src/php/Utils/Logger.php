<?php
/**
 * Logger — хелпер логирования в error_log
 *
 * Пишет только когда включён `WP_DEBUG_LOG` (стандартная WP-конвенция),
 * чтобы не засорять лог на продакшене без явного включения отладки.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Utils
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Utils;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Logger::class ) ) {

	/**
	 * Class Logger.
	 *
	 * @since 2.4.0
	 */
	class Logger {

		/**
		 * Пишет сообщение уровня INFO.
		 *
		 * @since 2.4.0
		 *
		 * @param string $message Текст сообщения.
		 * @param array  $context Дополнительные данные (сериализуются в JSON).
		 *
		 * @return void
		 */
		public static function info( string $message, array $context = [] ): void {
			self::write( 'INFO', $message, $context );
		}

		/**
		 * Пишет сообщение уровня WARNING.
		 *
		 * @since 2.4.0
		 *
		 * @param string $message Текст сообщения.
		 * @param array  $context Дополнительные данные (сериализуются в JSON).
		 *
		 * @return void
		 */
		public static function warning( string $message, array $context = [] ): void {
			self::write( 'WARNING', $message, $context );
		}

		/**
		 * Пишет сообщение уровня ERROR.
		 *
		 * @since 2.4.0
		 *
		 * @param string $message Текст сообщения.
		 * @param array  $context Дополнительные данные (сериализуются в JSON).
		 *
		 * @return void
		 */
		public static function error( string $message, array $context = [] ): void {
			self::write( 'ERROR', $message, $context );
		}

		/**
		 * Пишет строку лога в error_log (если включён WP_DEBUG_LOG).
		 *
		 * @since 2.4.0
		 *
		 * @param string $level Уровень (INFO/WARNING/ERROR).
		 * @param string $message Текст сообщения.
		 * @param array  $context Дополнительные данные (сериализуются в JSON).
		 *
		 * @return void
		 */
		private static function write( string $level, string $message, array $context ): void {
			if ( ! defined( 'WP_DEBUG_LOG' ) || ! WP_DEBUG_LOG ) {
				return;
			}

			$line = sprintf( '[bvi] %s: %s', $level, $message );

			if ( ! empty( $context ) ) {
				$line .= ' ' . wp_json_encode( $context, JSON_UNESCAPED_UNICODE );
			}

			error_log( $line ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	}
}
