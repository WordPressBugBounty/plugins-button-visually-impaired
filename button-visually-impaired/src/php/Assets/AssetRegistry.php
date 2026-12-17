<?php
/**
 * Регистрирует и подключает ассеты (скрипты/стили) плагина
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Assets
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Assets;

use Bvi\Plugin\Hooks\HookInterface;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AssetRegistry::class ) ) {

	/**
	 * Регистрирует общие пакеты и подключает библиотеку BVI при включённой панели.
	 *
	 * @since 2.4.0
	 */
	class AssetRegistry implements HookInterface {

		/**
		 * Экземпляр API для работы с ассетами.
		 *
		 * @since 2.4.0
		 * @var AssetApi
		 */
		protected AssetApi $asset_api;

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 *
		 * @param AssetApi $asset_api Экземпляр AssetApi.
		 */
		public function __construct( AssetApi $asset_api ) {
			$this->asset_api = $asset_api;
		}

		/**
		 * Регистрирует WordPress-хуки.
		 *
		 * Подключает ассеты только если плагин активен в настройках (active).
		 *
		 * @since 2.4.0
		 */
		public function init(): void {
			add_action( 'init', [ $this, 'register_assets' ], 2 );

			if ( ! filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN ) ) {
				return;
			}

			add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 999, 0 );
		}

		/**
		 * Регистрирует пакеты, которые нужны и в админке, когда панель на сайте выключена.
		 *
		 * @since 2.5.0
		 */
		public function register_assets(): void {
			$this->asset_api->register_script_asset( 'http', 'http' );
			$this->asset_api->register_script_asset( 'react', 'react' );
		}

		/**
		 * Подключает ассеты на фронтенде.
		 *
		 * Выполняется на `wp_enqueue_scripts`.
		 *
		 * @since 2.4.0
		 */
		public function enqueue_scripts(): void {
			$option = bvi_get_option();

			$this->asset_api->register_style( 'styles', 'bvi', [], BVI_VERSION );

			$custom_css = '.bvi-widget,.bvi-shortcode{display:inline-block;padding:5px 10px;border-radius:2px;color:' . Helper::LINK_COLOR . ';background-color:' . Helper::LINK_BG . ';vertical-align:middle;transition:background-color .2s ease-out}'
				. '.bvi-widget .bvi-open,.bvi-shortcode .bvi-open{display:flex;align-items:center;gap:.5em;margin:0;padding:0;border:0;background:none;color:inherit;font:inherit;line-height:inherit;text-decoration:none;cursor:pointer}'
				. '.bvi-widget .bvi-svg-eye,.bvi-shortcode .bvi-svg-eye{flex:none;width:1.125em;height:1em;font-size:2em;overflow:visible}';

			$this->asset_api->add_inline_style( 'styles', $custom_css );
			$this->asset_api->enqueue_style( 'styles', '' );

			$this->asset_api->register_script( 'script', 'bvi', [], BVI_VERSION );

			$script_data = [
				'option' => [
					'theme'         => (string) $option['theme'],
					'fontFamily'    => (string) $option['font'],
					'fontSize'      => (int) $option['fontSize'],
					'letterSpacing' => (string) $option['letterSpacing'],
					'lineHeight'    => (string) $option['lineHeight'],
					'images'        => ( 'grayscale' === $option['images'] ) ? $option['images'] : filter_var( $option['images'], FILTER_VALIDATE_BOOLEAN ),
					'reload'        => filter_var( $option['reload'], FILTER_VALIDATE_BOOLEAN ),
					'speech'        => filter_var( $option['speech'], FILTER_VALIDATE_BOOLEAN ),
					'builtElements' => filter_var( $option['builtElements'], FILTER_VALIDATE_BOOLEAN ),
					'panelHide'     => filter_var( $option['panelHide'], FILTER_VALIDATE_BOOLEAN ),
					'panelFixed'    => filter_var( $option['panelFixed'], FILTER_VALIDATE_BOOLEAN ),
					'panelMenuOpen' => filter_var( $option['panelMenuOpen'] ?? 'false', FILTER_VALIDATE_BOOLEAN ),
					'lang'          => (string) $option['lang'],
					'copyright'     => filter_var( $option['copyright'], FILTER_VALIDATE_BOOLEAN ),
				],
			];

			$this->asset_api->localize_script( 'script', 'wp_bvi', $script_data );
			$this->asset_api->add_inline_script( 'script', 'var Bvi = new isvek.Bvi(wp_bvi.option);' );
			$this->asset_api->enqueue_script( 'script', '' );
		}
	}
}
