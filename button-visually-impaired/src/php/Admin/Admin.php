<?php
/**
 * Общие стили и справка в админке BVI.
 *
 * @since   1.0.0
 * @package Bvi\Plugin\Admin
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Admin;

use Bvi\Plugin\Assets\AssetApi;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Admin::class ) ) {

	/**
	 * Подключает стили страниц BVI и выводит справку.
	 *
	 * Страницу настроек регистрирует `AdminSettingsPage`.
	 *
	 * @since 1.0.0
	 */
	class Admin {

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 *
		 * @param AssetApi $asset_api API ассетов.
		 */
		public function __construct( protected readonly AssetApi $asset_api ) {
		}

		/**
		 * Подключает стили страниц плагина.
		 *
		 * @since 2.4.0
		 */
		public function enqueue_styles(): void {
			$relative = 'assets/css/admin-settings.min.css';

			if ( ! is_readable( Helper::get_dir_path( $relative ) ) ) {
				return;
			}

			$this->asset_api->enqueue_style(
				'admin-settings',
				'admin-settings.min',
				version: Helper::get_asset_version( $relative ),
				use_min: false
			);
		}

		/**
		 * Выводит страницу «Инструкция и FAQ».
		 *
		 * @since 2.4.0
		 */
		public function display_help_page(): void {
			if ( ! current_user_can( Helper::get_capability() ) ) {
				return;
			}

			include BVI_DIR_PATH . 'templates/admin/html-admin-page-help.php';
		}
	}
}
