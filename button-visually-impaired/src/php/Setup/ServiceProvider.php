<?php
/**
 * ServiceProvider — регистратор и загрузчик сервисов
 *
 * Формирует список сервисов плагина и регистрирует их в DI-контейнере.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Setup
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup;

defined( 'ABSPATH' ) || exit;

use Bvi\Plugin\Admin\Admin;
use Bvi\Plugin\Assets\AssetDataRegistry;
use Bvi\Plugin\Assets\AssetRegistry;
use Bvi\Plugin\Blocks\BlockTypes\ButtonBlock;
use Bvi\Plugin\Blocks\BlockTypes\SpeechBlock;
use Bvi\Plugin\Hooks\FrontendHook;
use Bvi\Plugin\Utils\Notices;
use RuntimeException;

if ( ! class_exists( ServiceProvider::class ) ) {

	/**
	 * Регистрирует и загружает сервисы плагина.
	 *
	 * @since 2.4.0
	 */
	class ServiceProvider {

		/**
		 * Контейнер зависимостей.
		 *
		 * @since 2.4.0
		 * @var Container
		 */
		protected Container $container;

		/**
		 * Карта сервисов: алиас => FQCN.
		 *
		 * @since 2.4.0
		 * @var array<string, class-string>
		 */
		protected array $services = [];

		/**
		 * Флаг: сервисы уже зарегистрированы.
		 *
		 * @since 2.4.0
		 * @var bool
		 */
		protected bool $registered = false;

		/**
		 * Флаг: сервисы уже загружены.
		 *
		 * @since 2.4.0
		 * @var bool
		 */
		protected bool $booted = false;

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 *
		 * @param Container $container Контейнер зависимостей.
		 */
		public function __construct( Container $container ) {
			$this->container = $container;

			$this->register_core_services();
		}

		/**
		 * Формирует карту сервисов ядра плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		private function register_core_services(): void {
			$this->services['setup']        = Setup::class;
			$this->services['notices']      = Notices::class;
			$this->services['admin']        = Admin::class;
			$this->services['frontend']     = FrontendHook::class;
			$this->services['assets']       = AssetRegistry::class;
			$this->services['asset_data']   = AssetDataRegistry::class;
			$this->services['button_block'] = ButtonBlock::class;
			$this->services['speech_block'] = SpeechBlock::class;
		}

		/**
		 * Регистрирует сервисы в контейнере (как singleton по алиасу).
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 * @throws RuntimeException Если сервис не удалось создать.
		 */
		public function register(): void {
			if ( $this->registered ) {
				return;
			}

			$this->registered = true;

			foreach ( $this->services as $key => $service_class ) {
				if ( $this->container->has( $key ) ) {
					continue;
				}

				$this->container->singleton(
					$key,
					function ( Container $container ) use ( $service_class, $key ) {
						$instance = $container->make( $service_class );

						if ( ! is_object( $instance ) ) {
							throw new RuntimeException(
								sprintf( "Сервис '%s' (%s) не удалось создать.", esc_html( $key ), esc_html( $service_class ) )
							);
						}

						return $instance;
					}
				);
			}
		}

		/**
		 * Инициализирует зарегистрированные сервисы (создаёт экземпляры через контейнер).
		 *
		 * Конструкторы сервисов сами регистрируют свои WordPress-хуки.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function boot(): void {
			if ( $this->booted ) {
				return;
			}

			$this->booted = true;

			foreach ( $this->services as $key => $service_class ) {
				if ( ! $this->container->has( $key ) ) {
					continue;
				}

				$instance = $this->container->make( $key );

				if ( is_object( $instance ) && method_exists( $instance, 'init' ) ) {
					$instance->init();
				}
			}
		}
	}
}
