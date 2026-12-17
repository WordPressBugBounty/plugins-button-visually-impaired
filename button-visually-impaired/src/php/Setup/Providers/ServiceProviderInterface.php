<?php
/**
 * Контракт доменного провайдера сервисов DI-контейнера.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers;

use Bvi\Plugin\Setup\Container;

defined( 'ABSPATH' ) || exit;

if ( ! interface_exists( ServiceProviderInterface::class ) ) {

	/**
	 * Определяет контракт регистрации и инициализации группы сервисов плагина.
	 *
	 * @since 2.5.0
	 */
	interface ServiceProviderInterface {

		/**
		 * Регистрирует сервисы и загружаемые компоненты провайдера в контейнере.
		 *
		 * @since 2.5.0
		 *
		 * @param Container $container Экземпляр DI-контейнера.
		 */
		public function register( Container $container ): void;

		/**
		 * Инициализирует компоненты провайдера, требующие подключения хуков при старте.
		 *
		 * @since 2.5.0
		 *
		 * @param Container $container Экземпляр DI-контейнера.
		 */
		public function boot( Container $container ): void;
	}
}
