<?php
/**
 * Основные сервисы плагина BVI.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers\Core
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers\Core;

use Bvi\Plugin\Assets\AssetApi;
use Bvi\Plugin\Assets\AssetDataRegistry;
use Bvi\Plugin\Assets\AssetRegistry;
use Bvi\Plugin\Assets\Hydration;
use Bvi\Plugin\Setup\Providers\AbstractServiceProvider;
use Bvi\Plugin\Setup\Setup;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( CoreServiceProvider::class ) ) {

	/**
	 * Регистрирует установку плагина, ассеты и предзагрузку REST.
	 *
	 * @since 2.5.0
	 */
	class CoreServiceProvider extends AbstractServiceProvider {

		/**
		 * Возвращает сервисы, создаваемые при первом обращении.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_services(): array {
			return [
				Hydration::class,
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
			return [
				Setup::class,
				AssetApi::class,
				AssetRegistry::class,
				AssetDataRegistry::class,
			];
		}

		/**
		 * Возвращает алиасы базовых сервисов для совместимости с внешними модулями.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, class-string> Алиасы и соответствующие им FQCN.
		 */
		protected function get_aliases(): array {
			return [
				'asset_api'           => AssetApi::class,
				'asset_data_registry' => AssetDataRegistry::class,
				'asset_registry'      => AssetRegistry::class,
				'hydration'           => Hydration::class,
				'setup'               => Setup::class,
			];
		}
	}
}
