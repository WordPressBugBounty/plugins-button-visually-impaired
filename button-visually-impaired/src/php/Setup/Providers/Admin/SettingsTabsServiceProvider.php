<?php
/**
 * Сервисы настроек для админки и REST API.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers\Admin
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers\Admin;

use Bvi\Plugin\Admin\Tabs\PanelSettingsTab;
use Bvi\Plugin\Services\Settings\SettingsSchema;
use Bvi\Plugin\Setup\Providers\AbstractServiceProvider;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( SettingsTabsServiceProvider::class ) ) {

	/**
	 * Регистрирует схему и вкладки настроек в админке и REST.
	 *
	 * @since 2.5.0
	 */
	class SettingsTabsServiceProvider extends AbstractServiceProvider {

		/**
		 * Возвращает сервисы, создаваемые при первом обращении.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_services(): array {
			if ( ! is_admin() && ! Helper::is_settings_rest_request() ) {
				return [];
			}

			return [
				SettingsSchema::class,
			];
		}

		/**
		 * Возвращает классы, которые подключают хуки WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_bootable(): array {
			if ( ! is_admin() && ! Helper::is_settings_rest_request() ) {
				return [];
			}

			return [
				PanelSettingsTab::class,
			];
		}
	}
}
