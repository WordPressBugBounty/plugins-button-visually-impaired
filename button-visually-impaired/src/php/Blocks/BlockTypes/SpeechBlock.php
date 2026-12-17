<?php
/**
 * Динамический блок «Озвучиваемый текст».
 *
 * Серверный (динамический) блок-контейнер: выводит обёртку с классом `bvi-speech` вокруг вложенных
 * блоков. Библиотека добавляет над такой обёрткой кнопки озвучки, когда включена версия для слабовидящих.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Blocks\BlockTypes
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Blocks\BlockTypes;

use WP_Block;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( SpeechBlock::class ) ) {

	/**
	 * Оборачивает вложенные блоки в контейнер для озвучивания текста.
	 *
	 * @since 2.4.0
	 */
	class SpeechBlock extends AbstractBlock {

		/**
		 * Название блока, используемое при регистрации.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $block_name = 'speech';

		/**
		 * Рендерит HTML-код блока на фронтенде.
		 *
		 * @since 2.4.0
		 *
		 * @param array    $attributes Атрибуты блока, переданные из редактора.
		 * @param string   $content Содержимое блока (HTML вложенных блоков).
		 * @param WP_Block $block Объект блока.
		 * @return string HTML блока или пустая строка, если внутри нет содержимого.
		 */
		protected function render( array $attributes, string $content, WP_Block $block ): string {
			if ( '' === trim( $content ) ) {
				return '';
			}

			$wrapper_attributes = [
				'data-block-id' => $attributes['blockId'],
				'class'         => 'bvi-speech',
			];

			return '<div ' . get_block_wrapper_attributes( $wrapper_attributes ) . '>' . $content . '</div>';
		}
	}
}
