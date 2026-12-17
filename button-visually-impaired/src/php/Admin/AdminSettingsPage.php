<?php
/**
 * Страница настроек плагина.
 *
 * React-приложение читает единственную вкладку. Панель переключения вкладок не выводится.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Admin
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Admin;

use Bvi\Plugin\Assets\AssetApi;
use Bvi\Plugin\Assets\AssetDataRegistry;
use Bvi\Plugin\Services\Settings\SettingsSchema;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AdminSettingsPage::class ) ) {

	/**
	 * Добавляет страницы BVI в меню и передаёт схему настроек приложению React.
	 *
	 * @since 2.5.0
	 */
	class AdminSettingsPage extends Admin {

		/**
		 * Путь к сборке React-приложения относительно каталога плагина.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		private const string REACT_APP_PATH = 'assets/client/admin/settings-app';

		/**
		 * Конструктор.
		 *
		 * @since 2.5.0
		 *
		 * @param AssetApi          $asset_api API ассетов.
		 * @param AssetDataRegistry $asset_data_registry Данные для `@bvi/settings`.
		 * @param SettingsSchema    $settings_schema Схема вкладок.
		 */
		public function __construct(
			AssetApi $asset_api,
			private readonly AssetDataRegistry $asset_data_registry,
			private readonly SettingsSchema $settings_schema
		) {
			parent::__construct( $asset_api );
		}

		/**
		 * Регистрирует меню и ссылку на странице плагинов.
		 *
		 * @since 2.5.0
		 */
		public function init(): void {
			add_action( 'admin_menu', [ $this, 'admin_menu' ] );
			add_filter( 'plugin_action_links_' . plugin_basename( Helper::get_file() ), [ $this, 'add_settings_link' ] );
		}

		/**
		 * Добавляет пункт меню, страницу настроек и инструкцию.
		 *
		 * @since 2.5.0
		 */
		public function admin_menu(): void {
			$menu = add_menu_page(
				BVI_NAME,
				BVI_NAME_SHORT,
				Helper::get_capability(),
				BVI_MENU_SLUG,
				[ $this, 'page_site_settings' ],
				'dashicons-universal-access-alt',
				80
			);

			add_action( 'admin_print_styles-' . $menu, [ $this, 'enqueue_styles' ], 99 );
			add_action( 'admin_print_scripts-' . $menu, [ $this, 'print_scripts' ], 99 );

			add_submenu_page(
				BVI_MENU_SLUG,
				BVI_NAME,
				__( 'Настройки', 'button-visually-impaired' ),
				Helper::get_capability(),
				BVI_MENU_SLUG,
				[ $this, 'page_site_settings' ]
			);

			$help = add_submenu_page(
				BVI_MENU_SLUG,
				__( 'Инструкция и FAQ', 'button-visually-impaired' ),
				__( 'Инструкция', 'button-visually-impaired' ),
				Helper::get_capability(),
				BVI_HELP_SLUG,
				[ $this, 'display_help_page' ]
			);

			if ( $help ) {
				add_action( 'admin_print_styles-' . $help, [ $this, 'enqueue_styles' ], 99 );
			}
		}

		/**
		 * Добавляет ссылку «Настройки» в списке плагинов.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, string> $links Существующие ссылки.
		 * @return array<int, string>
		 */
		public function add_settings_link( array $links ): array {
			$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=' . BVI_MENU_SLUG ) ) . '">' . esc_html__( 'Настройки', 'button-visually-impaired' ) . '</a>';

			return $links;
		}

		/**
		 * Подключает React-приложение и передаёт ему схему текущей вкладки.
		 *
		 * @since 2.5.0
		 *
		 * @example
		 * // Хук admin_print_scripts-{page}: схема уходит в @bvi/settings до скрипта приложения.
		 */
		public function print_scripts(): void {
			$this->enqueue_react_app();
		}

		/**
		 * Передаёт схему и значения текущей вкладки в `@bvi/settings` и подключает сборку страницы.
		 *
		 * Схема читается лениво в момент вывода данных, без отдельного запроса браузера.
		 *
		 * @since 2.5.0
		 */
		private function enqueue_react_app(): void {
			$tab_id = $this->get_current_site_tab();

			$this->asset_data_registry->add(
				'settingsTab',
				function () use ( $tab_id ): array {
					$tab = $this->settings_schema->get_tab( $tab_id );

					if ( ! is_wp_error( $tab ) ) {
						return $tab;
					}

					return [
						'id'        => sanitize_key( $tab_id ),
						'loadError' => $tab->get_error_message(),
						'sections'  => [],
						'values'    => [],
					];
				}
			);

			$this->enqueue_settings_app();
		}

		/**
		 * Подключает сборку React-приложения настроек и стили компонентов WordPress.
		 *
		 * @since 2.5.0
		 */
		public function enqueue_settings_app(): void {
			$asset_file_path = Helper::get_dir_path( self::REACT_APP_PATH . '/index.asset.php' );
			$asset_file      = is_readable( $asset_file_path ) ? include $asset_file_path : [];
			$dependencies    = isset( $asset_file['dependencies'] ) && is_array( $asset_file['dependencies'] ) ? $asset_file['dependencies'] : [];
			$version         = isset( $asset_file['version'] ) ? (string) $asset_file['version'] : Helper::get_version();

			$this->asset_api->enqueue_script(
				handle: 'admin-settings-app',
				file_name: self::REACT_APP_PATH . '/index',
				deps: $dependencies,
				version: $version,
				raw_path: true,
				use_min: false
			);
			$this->asset_api->enqueue_style( 'wp-components', '', prefixed: false );

			wp_set_script_translations( Helper::handle( 'admin-settings-app' ), BVI_TEXT_DOMAIN, BVI_DIR_PATH . 'languages' );
		}

		/**
		 * Возвращает текущую вкладку: из адреса или вкладку по умолчанию.
		 *
		 * @since 2.5.0
		 *
		 * @return string Идентификатор выбранной вкладки.
		 */
		private function get_current_site_tab(): string {
			$tabs    = (array) apply_filters( 'bvi_settings_tabs_array', [] );
			$default = (string) apply_filters( 'bvi_settings_tab_default', '' );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- идентификатор вкладки только читается.
			$current = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( (string) $_GET['tab'] ) ) : $default;

			if ( '' === $current && ! empty( $tabs ) ) {
				$current = (string) array_key_first( $tabs );
			}

			if ( '' === $current ) {
				$current = $this->settings_schema->resolve_tab_id( '' );
			}

			return $current;
		}

		/**
		 * Выводит страницу настроек без панели вкладок.
		 *
		 * @since 2.5.0
		 */
		public function page_site_settings(): void {
			if ( ! current_user_can( Helper::get_capability() ) ) {
				return;
			}

			$tab_current = $this->get_current_site_tab();

			include BVI_DIR_PATH . 'templates/admin/html-admin-page-settings.php';
		}
	}
}
