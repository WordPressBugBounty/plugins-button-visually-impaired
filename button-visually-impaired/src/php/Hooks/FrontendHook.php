<?php
/**
 * Шорткод и виджет кнопки BVI.
 *
 * @since   1.0.0
 * @package Bvi\Plugin\Hooks
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Hooks;

use Bvi\Plugin\Blocks\BlockTypes\ButtonBlock;
use Bvi\Plugin\Widget\Widget;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( FrontendHook::class ) ) {

	/**
	 * Регистрирует шорткод и виджет при включённой панели BVI.
	 *
	 * @since 1.0.0
	 */
	class FrontendHook implements HookInterface {

		/**
		 * Регистрирует WordPress-хуки.
		 *
		 * @since 1.0.0
		 */
		public function init(): void {
			if ( filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN ) ) {
				add_shortcode( 'bvi', [ $this, 'shortcode' ] );
				add_action( 'widgets_init', [ $this, 'register_widget' ] );
			}
		}

		/**
		 * Регистрирует виджет кнопки BVI.
		 *
		 * @since 2.5.0
		 */
		public function register_widget(): void {
			register_widget( Widget::class );
		}

		/**
		 * Выводит кнопку включения версии для слабовидящих (шорткод [bvi]).
		 *
		 * Без атрибута `text` выводится только иконка, с ним — иконка и текст. Цвета по умолчанию:
		 * белый текст на красном фоне, свои задаются атрибутами `color` и `background` (hex).
		 *
		 * @since 1.0.0
		 *
		 * @param array|string $attributes {
		 *     Атрибуты шорткода. Если атрибуты не заданы, WordPress передаёт пустую строку или пустой массив.
		 *
		 *     @type string $text       Необязательно. Текст кнопки. По умолчанию пустая строка (только иконка).
		 *     @type string $icon       Необязательно. Показывать ли иконку: `true` или `false`. По умолчанию `true`.
		 *     @type string $color      Необязательно. Цвет текста в формате #rgb или #rrggbb. По умолчанию белый.
		 *     @type string $background Необязательно. Цвет фона в формате #rgb или #rrggbb. По умолчанию красный.
		 * }
		 * @return string HTML кнопки.
		 */
		public function shortcode( array|string $attributes ): string {
			$shortcode_atts = shortcode_atts(
				[
					'text'       => '',
					'icon'       => 'true',
					'color'      => '',
					'background' => '',
				],
				is_array( $attributes ) ? $attributes : []
			);

			$text      = trim( wp_strip_all_tags( (string) $shortcode_atts['text'] ) );
			$show_icon = filter_var( $shortcode_atts['icon'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE ) ?? true;
			$style     = '';
			$color     = sanitize_hex_color( (string) $shortcode_atts['color'] );
			$bg        = sanitize_hex_color( (string) $shortcode_atts['background'] );

			if ( $color ) {
				$style .= 'color:' . $color . ';';
			}

			if ( $bg ) {
				$style .= 'background-color:' . $bg . ';';
			}

			$button = ButtonBlock::get_button( $text, '', $show_icon );

			if ( '' !== $style ) {
				return '<span class="bvi-shortcode" style="' . esc_attr( $style ) . '">' . $button . '</span>';
			}

			return '<span class="bvi-shortcode">' . $button . '</span>';
		}
	}
}
