<?php
/**
 * Класс ButtonBlock — блок «Кнопка для слабовидящих».
 *
 * Серверный (динамический) блок: выводит ссылку `.bvi-open`, которая включает
 * версию сайта для слабовидящих, так же как шорткод `[bvi]` и виджет.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Blocks\BlockTypes
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Blocks\BlockTypes;

use Bvi\Plugin\Utils\Helper;
use WP_Block;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( ButtonBlock::class ) ) {

	/**
	 * Блок кнопки включения версии для слабовидящих.
	 *
	 * @since 2.4.0
	 */
	class ButtonBlock extends AbstractBlock {

		/**
		 * Название блока (директория внутри assets/blocks с block.json).
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $block_name = 'button';

		/**
		 * Возвращает HTML кнопки включения версии для слабовидящих.
		 *
		 * Общая разметка блока, шорткода и виджета: библиотека находит кнопку по классу `bvi-open`.
		 * Без текста выводится только иконка, поэтому кнопке задаётся `aria-label`. Если нет ни иконки,
		 * ни текста, выводится текст по умолчанию — кнопка не бывает пустой.
		 *
		 * @since 2.4.0
		 *
		 * @param string $text       Необязательно. Текст кнопки. Пустая строка — без текста. По умолчанию пустая строка.
		 * @param string $aria_label Необязательно. Название кнопки для скринридеров, когда текста нет.
		 *                           По умолчанию текст кнопки по умолчанию.
		 * @param bool   $show_icon  Необязательно. Показывать ли иконку. По умолчанию true.
		 *
		 * @return string HTML кнопки.
		 */
		public static function get_button( string $text = '', string $aria_label = '', bool $show_icon = true ): string {
			if ( ! $show_icon && '' === $text ) {
				$text = '' !== $aria_label ? $aria_label : Helper::get_default_link_text();
			}

			$label = '';

			if ( '' === $text ) {
				$label = sprintf( ' aria-label="%s"', esc_attr( '' !== $aria_label ? $aria_label : Helper::get_default_link_text() ) );
			}

			return sprintf(
				'<button type="button" class="bvi-open"%1$s>%2$s%3$s</button>',
				$label,
				$show_icon ? Helper::get_icon_eye() : '',
				'' !== $text ? '<span>' . esc_html( $text ) . '</span>' : ''
			);
		}

		/**
		 * Рендерит HTML-код блока на фронтенде.
		 *
		 * Пока плагин выключен в настройках, блок ничего не выводит: ассеты панели не подключены
		 * и кнопка не сработала бы (так же ведут себя шорткод и виджет).
		 *
		 * @since 2.4.0
		 *
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content    Содержимое блока.
		 * @param WP_Block|null $block      Экземпляр блока.
		 *
		 * @return string HTML кнопки или пустая строка.
		 */
		protected function render( array $attributes, string $content, ?WP_Block $block ): string {
			if ( ! $this->is_plugin_active() ) {
				return '';
			}

			$show_icon = (bool) ( $attributes['showIcon'] ?? true );
			$show_text = (bool) ( $attributes['showText'] ?? true ) || ! $show_icon;
			$text      = trim( wp_strip_all_tags( (string) ( $attributes['text'] ?? '' ) ) );
			$text      = '' !== $text ? $text : Helper::get_default_link_text();
			$icon_size = max( 0.5, min( 6.0, (float) ( $attributes['iconSize'] ?? 2 ) ) );

			$classes = [];
			$style   = sprintf( '--bvi-button-icon-size:%sem', $icon_size );

			$hover_color = sanitize_hex_color( (string) ( $attributes['hoverColor'] ?? '' ) );
			$hover_bg    = sanitize_hex_color( (string) ( $attributes['hoverBackground'] ?? '' ) );

			if ( $hover_color ) {
				$classes[] = 'has-hover-color';
				$style    .= ';--bvi-button-hover-color:' . $hover_color;
			}

			if ( $hover_bg ) {
				$classes[] = 'has-hover-background';
				$style    .= ';--bvi-button-hover-bg:' . $hover_bg;
			}

			return sprintf(
				'<div %1$s>%2$s</div>',
				get_block_wrapper_attributes( [ 'class' => implode( ' ', $classes ), 'style' => $style ] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Экранируется в get_block_wrapper_attributes().
				self::get_button( $show_text ? $text : '', $text, $show_icon ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Экранируется в ButtonBlock::get_button().
			);
		}

		/**
		 * Включён ли плагин в настройках (active).
		 *
		 * @since 2.4.0
		 *
		 * @return bool
		 */
		protected function is_plugin_active(): bool {
			return filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN );
		}
	}
}
