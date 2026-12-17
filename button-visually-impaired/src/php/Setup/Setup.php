<?php
/**
 * Установка и удаление данных плагина.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Setup
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup;

use Bvi\Plugin\Hooks\HookInterface;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Setup::class ) ) {

	/**
	 * Выполняет установку плагина и удаление его данных.
	 *
	 * @since 2.4.0
	 */
	readonly class Setup implements HookInterface {

		/**
		 * Регистрирует хуки жизненного цикла плагина.
		 *
		 * @since 2.4.0
		 */
		public function init(): void {
			add_action( 'bvi_activation_hook', [ $this, 'install' ], 1 );

			add_action( 'bvi_uninstall_hook', [ $this, 'uninstall' ], 1 );
		}

		/**
		 * Установка/обновление для текущего сайта.
		 *
		 * Использует опцию Helper::OPTION_VERSION_DB для отслеживания версии схемы.
		 * Дефолтные значения опций берёт из фильтра `bvi_plugin_options`.
		 * При первичной установке и обновлении версии БД дополняет опции
		 * недостающими ключами из дефолтов, сохраняя уже сохранённые значения.
		 *
		 * @since 2.4.0
		 */
		public function install(): void {
			$current_version_db = get_option( Helper::OPTION_VERSION_DB, '0' );
			$new_version_db     = Helper::get_version_db();

			/**
			 * Определяет опции плагина и значения по умолчанию для установки.
			 * При деинсталляции перечисленные опции удаляются целиком.
			 *
			 * @since 2.5.0
			 *
			 * @param array<string, array> $options Карта имён опций и их значений по умолчанию.
			 */
			$site_defaults = apply_filters( 'bvi_plugin_options', [ BVI_OPTION_NAME => bvi_default_options() ] );

			if ( version_compare( $new_version_db, (string) $current_version_db, '>' ) ) {
				if ( is_array( $site_defaults ) ) {
					foreach ( $site_defaults as $option_name => $defaults ) {
						if ( ! is_string( $option_name ) || '' === $option_name || ! is_array( $defaults ) ) {
							continue;
						}

						$current = BVI_OPTION_NAME === $option_name ? bvi_get_option( '', [] ) : get_option( $option_name, [] );
						$current = is_array( $current ) ? $current : [];

						$option = array_merge( $defaults, $current );

						if ( BVI_OPTION_NAME === $option_name ) {
							bvi_update_option( $option );
						} else {
							update_option( $option_name, $option, true );
						}
					}
				}

				update_option( Helper::OPTION_VERSION_DB, $new_version_db, true );
			}
		}

		/**
		 * Деинсталляция для текущего сайта (wp_options).
		 *
		 * Удаляет:
		 * - опцию версии Helper::OPTION_VERSION_DB
		 * - опции, перечисленные в фильтре `bvi_plugin_options`
		 *
		 * @since 2.4.0
		 */
		public function uninstall(): void {
			delete_option( Helper::OPTION_VERSION_DB );

			/** Этот фильтр описан в Setup::install(). */
			$site_options = apply_filters( 'bvi_plugin_options', [ BVI_OPTION_NAME => bvi_default_options() ] );

			if ( is_array( $site_options ) ) {
				foreach ( $site_options as $option_name => $defaults ) {
					if ( ! is_string( $option_name ) || '' === $option_name || ! is_array( $defaults ) ) {
						continue;
					}

					delete_option( $option_name );
				}
			}
		}
	}
}
