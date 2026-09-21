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
	 * Реестр ассетов: подключение стилей/скриптов панели для слабовидящих на фронтенде.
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
		 *
		 * @return void
		 */
		public function init(): void {
			if ( ! filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN ) ) {
				return;
			}

			add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 999, 0 );
		}

		/**
		 * Подключает ассеты на фронтенде.
		 *
		 * Выполняется на `wp_enqueue_scripts`.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function enqueue_scripts(): void {
			$option = bvi_get_option();

			$this->asset_api->register_style( 'styles', 'bvi', [], BVI_VERSION );

			$custom_css = sprintf(
				'.bvi-widget,.bvi-shortcode{display:inline-block;padding:5px 10px;border-radius:2px;color:%1$s;background-color:%2$s;vertical-align:middle;transition:background-color .2s ease-out}'
				. '.bvi-widget .bvi-open,.bvi-shortcode .bvi-open{display:flex;align-items:center;gap:.5em;margin:0;padding:0;border:0;background:none;color:inherit;font:inherit;line-height:inherit;text-decoration:none;cursor:pointer}'
				. '.bvi-widget .bvi-svg-eye,.bvi-shortcode .bvi-svg-eye{flex:none;width:1.125em;height:1em;font-size:2em;overflow:visible}',
				Helper::LINK_COLOR,
				Helper::LINK_BG
			);

			$this->asset_api->add_inline_style( 'styles', $custom_css );
			$this->asset_api->enqueue_style( 'styles', 'bvi', [], BVI_VERSION );

			$this->asset_api->register_script( 'script', 'bvi', [], BVI_VERSION );
			$this->asset_api->localize_script( 'script', 'wp_bvi', [
				'option' => [
					'theme'         => (string) $option['theme'],
					'fontFamily'    => (string) $option['font'],
					'fontSize'      => (int) $option['fontSize'],
					'letterSpacing' => (string) $option['letterSpacing'],
					'lineHeight'    => (string) $option['lineHeight'],
					'images'        => ( $option['images'] === 'grayscale' ) ? $option['images'] : filter_var( $option['images'], FILTER_VALIDATE_BOOLEAN ),
					'reload'        => filter_var( $option['reload'], FILTER_VALIDATE_BOOLEAN ),
					'speech'        => filter_var( $option['speech'], FILTER_VALIDATE_BOOLEAN ),
					'speechVoice'   => (string) $option['speechVoice'],
					'builtElements' => filter_var( $option['builtElements'], FILTER_VALIDATE_BOOLEAN ),
					'panelHide'     => filter_var( $option['panelHide'], FILTER_VALIDATE_BOOLEAN ),
					'panelFixed'    => filter_var( $option['panelFixed'], FILTER_VALIDATE_BOOLEAN ),
					'lang'          => (string) $option['lang'],
					'copyright'     => filter_var( $option['copyright'], FILTER_VALIDATE_BOOLEAN ),
				],
			] );
			$this->asset_api->add_inline_script( 'script', 'var Bvi = new isvek.Bvi(wp_bvi.option);' );
			$this->asset_api->enqueue_script( 'script', 'bvi', [], BVI_VERSION );
		}
	}
}
