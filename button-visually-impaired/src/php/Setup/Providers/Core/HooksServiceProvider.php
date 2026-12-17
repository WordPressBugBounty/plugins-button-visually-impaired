<?php
/**
 * Регистрация обработчиков WordPress.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers\Core
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers\Core;

use Bvi\Plugin\Hooks\BlockCategoriesHook;
use Bvi\Plugin\Hooks\FrontendHook;
use Bvi\Plugin\Setup\Providers\AbstractServiceProvider;
use Bvi\Plugin\Utils\Notices;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( HooksServiceProvider::class ) ) {

	/**
	 * Подключает шорткод, уведомления и категорию блоков BVI.
	 *
	 * @since 2.5.0
	 */
	class HooksServiceProvider extends AbstractServiceProvider {

		/**
		 * Возвращает классы, которые подключают хуки WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_bootable(): array {
			return [
				Notices::class,
				FrontendHook::class,
				BlockCategoriesHook::class,
			];
		}
	}
}
