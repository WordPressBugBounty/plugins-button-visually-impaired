<?php
/**
 * Регистрация блоков Gutenberg для BVI.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Setup\Providers\Blocks
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Setup\Providers\Blocks;

use Bvi\Plugin\Blocks\BlockTypes\ButtonBlock;
use Bvi\Plugin\Blocks\BlockTypes\SpeechBlock;
use Bvi\Plugin\Setup\Providers\AbstractServiceProvider;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( ThemeBlocksServiceProvider::class ) ) {

	/**
	 * Регистрирует блоки кнопки и озвучиваемого текста.
	 *
	 * @since 2.5.0
	 */
	class ThemeBlocksServiceProvider extends AbstractServiceProvider {

		/**
		 * Возвращает классы, которые подключают хуки WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @return list<class-string>
		 */
		protected function get_bootable(): array {
			return [
				ButtonBlock::class,
				SpeechBlock::class,
			];
		}
	}
}
