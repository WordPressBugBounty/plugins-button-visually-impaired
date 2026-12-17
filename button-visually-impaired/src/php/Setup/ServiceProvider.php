<?php
/**
 * Координатор доменных провайдеров сервисов.
 *
 * Подключает провайдеры плагина с учётом активного окружения (админка и REST),
 * регистрирует сервисы в DI-контейнере и инициализирует активные компоненты.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Setup
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup;

use Bvi\Plugin\Setup\Providers\Admin\AdminServiceProvider;
use Bvi\Plugin\Setup\Providers\Admin\SettingsTabsServiceProvider;
use Bvi\Plugin\Setup\Providers\Blocks\ThemeBlocksServiceProvider;
use Bvi\Plugin\Setup\Providers\Core\CoreServiceProvider;
use Bvi\Plugin\Setup\Providers\Core\HooksServiceProvider;
use Bvi\Plugin\Setup\Providers\RestApi\RestApiServiceProvider;
use Bvi\Plugin\Setup\Providers\ServiceProviderInterface;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( ServiceProvider::class ) ) {

	/**
	 * Управляет регистрацией и инициализацией доменных провайдеров в DI-контейнере.
	 *
	 * @since 2.4.0
	 */
	class ServiceProvider {

		/**
		 * Экземпляр DI-контейнера.
		 *
		 * @since 2.4.0
		 * @var Container
		 */
		protected Container $container;

		/**
		 * Активные доменные провайдеры текущего запроса.
		 *
		 * @since 2.4.0
		 * @var list<ServiceProviderInterface>
		 */
		private array $providers;

		/**
		 * Флаг регистрации сервисов.
		 *
		 * @since 2.4.0
		 * @var bool
		 */
		private bool $registered = false;

		/**
		 * Флаг инициализации сервисов.
		 *
		 * @since 2.4.0
		 * @var bool
		 */
		private bool $booted = false;

		/**
		 * Конструктор класса ServiceProvider.
		 *
		 * @since 2.4.0
		 *
		 * @param Container $container Экземпляр DI-контейнера.
		 */
		public function __construct( Container $container ) {
			$this->container = $container;
			$this->providers = $this->create_providers();
		}

		/**
		 * Регистрирует сервисы и загружаемые компоненты всех провайдеров в контейнере.
		 *
		 * @since 2.4.0
		 */
		public function register(): void {
			if ( $this->registered ) {
				return;
			}

			$this->registered = true;

			foreach ( $this->providers as $provider ) {
				$provider->register( $this->container );
			}
		}

		/**
		 * Инициализирует загружаемые компоненты всех активных провайдеров.
		 *
		 * @since 2.4.0
		 */
		public function boot(): void {
			if ( $this->booted ) {
				return;
			}

			$this->booted = true;

			foreach ( $this->providers as $provider ) {
				$provider->boot( $this->container );
			}
		}

		/**
		 * Формирует список активных провайдеров для текущего запроса.
		 *
		 * @since 2.4.0
		 *
		 * @return list<ServiceProviderInterface>
		 */
		private function create_providers(): array {
			return [
				new CoreServiceProvider(),
				new HooksServiceProvider(),
				new AdminServiceProvider(),
				new SettingsTabsServiceProvider(),
				new ThemeBlocksServiceProvider(),
				new RestApiServiceProvider(),
			];
		}
	}
}
