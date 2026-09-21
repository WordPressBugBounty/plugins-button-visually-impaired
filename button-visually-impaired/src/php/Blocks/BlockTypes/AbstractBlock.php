<?php
/**
 * Абстрактный AbstractBlock класс для блоков Gutenberg
 *
 * Этот класс предоставляет базовую структуру для регистрации блоков в редакторе Gutenberg,
 * а также методы для подключения стилей, скриптов и рендеринга блоков.
 *
 * Урезанная версия по мотивам Strt\Plugin\Blocks\BlockTypes\AbstractBlock — без
 * WooCommerce и hydration блоков (данные редактору отдаёт AssetDataRegistry, см. src/php/Assets).
 *
 * @abstract
 * @since   2.4.0
 * @package Bvi\Plugin\Blocks\BlockTypes
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Blocks\BlockTypes;

use Bvi\Plugin\Utils\Helper;
use WP_Block;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AbstractBlock::class ) ) {

	/**
	 * Абстрактный класс AbstractBlock для создания блоков WordPress.
	 *
	 * @since 2.4.0
	 */
	abstract class AbstractBlock {

		/**
		 * Имя блока (директория внутри assets/blocks с block.json), используется при регистрации.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $block_name;

		/**
		 * Слаг категории блоков.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private string $block_slug;

		/**
		 * Путь к директории с блоками плагина.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private string $block_dir_path;

		/**
		 * Заголовок категории блоков.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private string $title_category = '';

		/**
		 * Относительный путь к директории текущего блока (относительно корня блоков).
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $dir_path = '';

		/**
		 * Конструктор класса.
		 *
		 * Регистрирует блок и подключает скрипты и стили.
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			$this->block_slug     = Helper::get_block_category_slug();
			$this->block_dir_path = Helper::get_blocks_dir_path( $this->dir_path );
			$this->title_category = Helper::get_name();

			add_action( 'init', [ $this, 'register_block' ] );
			add_filter( 'block_categories_all', [ $this, 'add_block_categories' ] );
		}

		/**
		 * Регистрирует блок в WordPress.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function register_block(): void {
			if ( ! isset( $this->block_name ) ) {
				return;
			}

			$block_type = register_block_type(
				$this->block_dir_path . $this->block_name,
				[
					'render_callback' => [ $this, 'render_callback' ],
				]
			);

			if ( ! $block_type ) {
				return;
			}

			// Переводы строк редактора (JSON собирается `wp i18n make-json`, см. CLAUDE.md).
			foreach ( $block_type->editor_script_handles as $handle ) {
				wp_set_script_translations( $handle, BVI_TEXT_DOMAIN, BVI_DIR_PATH . 'languages' );
			}
		}

		/**
		 * Добавляет категорию блоков плагина для редактора WordPress.
		 *
		 * @since 2.4.0
		 *
		 * @param array $categories Список существующих категорий блоков.
		 *
		 * @return array
		 */
		public function add_block_categories( array $categories ): array {
			foreach ( $categories as $category ) {
				if ( ( $category['slug'] ?? '' ) === $this->block_slug ) {
					return $categories;
				}
			}

			return array_merge(
				$categories,
				[
					[
						'slug'  => $this->block_slug,
						'title' => $this->title_category,
					],
				]
			);
		}

		/**
		 * Выводит блок: подключает ассеты и вызывает рендер (render_callback по умолчанию для всех блоков).
		 *
		 * @since 2.4.0
		 *
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content Содержимое блока.
		 * @param WP_Block|null $block Экземпляр блока.
		 *
		 * @return string
		 */
		public function render_callback( array $attributes = [], string $content = '', ?WP_Block $block = null ): string {
			if ( ! is_admin() ) {
				$this->enqueue_assets( $attributes, $content, $block );
			}

			return $this->render( $attributes, $content, $block );
		}

		/**
		 * Подключает ассеты, необходимые блоку на фронтенде, непосредственно перед рендером.
		 *
		 * По умолчанию ничего не делает — переопределяется в дочернем классе.
		 *
		 * @since 2.4.0
		 *
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content Содержимое блока.
		 * @param WP_Block|null $block Экземпляр блока.
		 *
		 * @return void
		 */
		protected function enqueue_assets( array $attributes, string $content, ?WP_Block $block ): void {
		}

		/**
		 * Рендерит HTML-код блока.
		 *
		 * Должен быть реализован в дочернем классе для генерации HTML-кода на основе атрибутов и контента.
		 *
		 * @since 2.4.0
		 *
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content Контент блока.
		 * @param WP_Block|null $block Объект блока.
		 *
		 * @return string
		 */
		abstract protected function render( array $attributes, string $content, ?WP_Block $block ): string;

		/**
		 * Возвращает полное имя блока в формате "category/block-name".
		 *
		 * @since 2.4.0
		 *
		 * @return string
		 */
		protected function get_full_block_name(): string {
			return $this->block_slug . '/' . $this->block_name;
		}

		/**
		 * Мы сейчас находимся на экране редактора блоков администратора?
		 *
		 * @since 2.4.0
		 *
		 * @return bool
		 */
		protected function is_block_editor(): bool {
			if ( ! is_admin() || ! function_exists( 'get_current_screen' ) ) {
				return false;
			}

			$screen = get_current_screen();

			return $screen && $screen->is_block_editor();
		}
	}
}
