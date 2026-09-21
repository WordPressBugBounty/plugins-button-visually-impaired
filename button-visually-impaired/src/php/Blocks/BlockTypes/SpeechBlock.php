<?php
/**
 * Класс SpeechBlock — блок «Озвучиваемый текст».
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
	 * Блок-контейнер, содержимое которого можно озвучить.
	 *
	 * @since 2.4.0
	 */
	class SpeechBlock extends AbstractBlock {

		/**
		 * Название блока (директория внутри assets/blocks с block.json).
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
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content    Содержимое блока (HTML вложенных блоков).
		 * @param WP_Block|null $block      Экземпляр блока.
		 *
		 * @return string HTML блока или пустая строка, если внутри нет содержимого.
		 */
		protected function render( array $attributes, string $content, ?WP_Block $block ): string {
			if ( '' === trim( $content ) ) {
				return '';
			}

			return sprintf(
				'<div %1$s>%2$s</div>',
				get_block_wrapper_attributes( [ 'class' => 'bvi-speech' ] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Экранируется в get_block_wrapper_attributes().
				$content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML вложенных блоков, уже подготовлен ядром.
			);
		}
	}
}
