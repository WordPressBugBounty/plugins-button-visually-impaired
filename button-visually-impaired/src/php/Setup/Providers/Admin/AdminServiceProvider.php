<?php
/**
 * Регистрация страниц админки BVI.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers\Admin
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers\Admin;

use Bvi\Plugin\Admin\AdminSettingsPage;
use Bvi\Plugin\Setup\Providers\AbstractServiceProvider;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AdminServiceProvider::class ) ) {

	/**
	 * Подключает страницы BVI в панели управления WordPress.
	 *
	 * @since 2.5.0
	 */
	class AdminServiceProvider extends AbstractServiceProvider {

		/**
		 * Возвращает классы, которые подключают хуки WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_bootable(): array {
			if ( ! is_admin() ) {
				return [];
			}

			return [
				AdminSettingsPage::class,
			];
		}
	}
}
