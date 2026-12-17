<?php
/**
 * Регистрация категории блоков плагина в редакторе.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Hooks
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Hooks;

use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( BlockCategoriesHook::class ) ) {

	/**
	 * Добавляет категорию блоков плагина в список категорий редактора один раз,
	 * а не отдельным обработчиком от каждого блока.
	 *
	 * @since 2.5.0
	 */
	readonly class BlockCategoriesHook implements HookInterface {

		/**
		 * Регистрирует фильтр категорий блоков.
		 *
		 * @since 2.5.0
		 */
		public function init(): void {
			add_filter( 'block_categories_all', [ $this, 'register_block_categories' ] );
		}

		/**
		 * Добавляет категорию блоков плагина в конец списка.
		 *
		 * @since 2.5.0
		 *
		 * @param array $categories Список существующих категорий блоков.
		 * @return array Список категорий с категорией плагина.
		 *
		 * @example
		 * // slug — Helper::get_block_category_slug(), заголовок — Helper::get_name().
		 */
		public function register_block_categories( array $categories ): array {
			$categories[] = [
				'slug'  => Helper::get_block_category_slug(),
				'title' => Helper::get_name(),
			];

			return $categories;
		}
	}
}
