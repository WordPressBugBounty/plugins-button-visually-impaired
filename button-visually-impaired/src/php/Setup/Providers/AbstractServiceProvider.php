<?php
/**
 * Базовый класс доменного провайдера сервисов DI-контейнера.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers;

use Bvi\Plugin\Setup\Container;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AbstractServiceProvider::class ) ) {

	/**
	 * Реализует регистрацию сервисов и их алиасов, а также инициализацию компонентов.
	 *
	 * @since 2.5.0
	 */
	abstract class AbstractServiceProvider implements ServiceProviderInterface {

		/**
		 * Возвращает список FQCN ленивых сервисов, регистрируемых как singleton.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_services(): array {
			return [];
		}

		/**
		 * Возвращает список FQCN компонентов, которые инстанцируются и инициализируются при boot().
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_bootable(): array {
			return [];
		}

		/**
		 * Возвращает карту алиасов контейнера.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, class-string> Алиасы и соответствующие им FQCN.
		 */
		protected function get_aliases(): array {
			return [];
		}

		/**
		 * Регистрирует сервисы, загружаемые компоненты и их алиасы в контейнере.
		 *
		 * @since 2.5.0
		 *
		 * @param Container $container Экземпляр DI-контейнера.
		 */
		public function register( Container $container ): void {
			$aliases = $this->get_aliases();
			$classes = array_merge( $this->get_services(), $this->get_bootable(), array_values( $aliases ) );

			foreach ( $classes as $class_name ) {
				if ( $container->has( $class_name ) ) {
					continue;
				}

				$container->singleton_class( $class_name );
			}

			foreach ( $aliases as $alias => $class_name ) {
				if ( $alias === $class_name || $container->has( $alias ) ) {
					continue;
				}

				$container->singleton(
					$alias,
					static fn( Container $container ): ?object => $container->make( $class_name )
				);
			}
		}

		/**
		 * Создаёт загружаемые компоненты из контейнера и вызывает их метод init(), если он определён.
		 *
		 * @since 2.5.0
		 *
		 * @param Container $container Экземпляр DI-контейнера.
		 */
		public function boot( Container $container ): void {
			foreach ( $this->get_bootable() as $class_name ) {
				if ( ! $container->has( $class_name ) ) {
					continue;
				}

				$instance = $container->make( $class_name );

				if ( is_object( $instance ) && method_exists( $instance, 'init' ) ) {
					$instance->init();
				}
			}
		}
	}
}
