<?php
/**
 * Регистрация контроллеров REST API.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers\RestApi
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers\RestApi;

use Bvi\Plugin\RestApi\Settings\SettingsController;
use Bvi\Plugin\Setup\Providers\AbstractServiceProvider;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( RestApiServiceProvider::class ) ) {

	/**
	 * Подключает контроллеры REST API плагина.
	 *
	 * @since 2.5.0
	 */
	class RestApiServiceProvider extends AbstractServiceProvider {

		/**
		 * Возвращает классы, которые подключают хуки WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_bootable(): array {
			return [
				SettingsController::class,
			];
		}
	}
}
