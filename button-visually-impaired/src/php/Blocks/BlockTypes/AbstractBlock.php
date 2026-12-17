<?php
/**
 * Абстрактный AbstractBlock класс для блоков Gutenberg.
 *
 * Этот класс предоставляет базовую структуру для регистрации блоков в редакторе Gutenberg,
 * а также методы для подключения стилей, скриптов и рендеринга блоков.
 *
 * @abstract
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Blocks\BlockTypes
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Blocks\BlockTypes;

use ReflectionException;
use ReflectionMethod;
use Bvi\Plugin\Assets\AssetDataRegistry;
use Bvi\Plugin\Utils\Helper;
use WP_Block;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AbstractBlock::class ) ) {

	/**
	 * Предоставляет общую логику регистрации и рендеринга блоков WordPress.
	 *
	 * @since 2.4.0
	 */
	abstract class AbstractBlock {

		/**
		 * Имя блока, используется при регистрации блока.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $block_name;

		/**
		 * Слаг блока, используется для группировки блоков в редакторе.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private string $block_slug;

		/**
		 * Путь к директории с блоком, используется для загрузки файлов.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private string $block_dir_path;

		/**
		 * URL-адрес директории с блоком, используется для загрузки файлов.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		protected string $block_url_path;

		/**
		 * Экземпляр AssetDataRegistry (инициализируется лениво).
		 *
		 * @since 2.5.0
		 * @var AssetDataRegistry|null
		 */
		private ?AssetDataRegistry $asset_data_registry = null;

		/**
		 * Кеш признаков переопределения методов жизненного цикла по классу блока.
		 *
		 * @since 2.5.0
		 * @var array<class-string<self>, array{
		 *     has_render: bool,
		 *     has_enqueue_data: bool,
		 *     has_enqueue_assets: bool,
		 *     has_prepare_settings_data: bool,
		 *     has_render_callback: bool
		 * }>
		 */
		private static array $lifecycle_capabilities = [];

		/**
		 * Относительный путь к директории текущего блока (относительно корня блоков).
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $dir_path = '';

		/**
		 * Отслеживает, были ли активы поставлены в очередь.
		 *
		 * @since 2.5.0
		 * @var boolean
		 */
		private bool $enqueued_assets = false;

		/**
		 * Флаг включения передачи настроек блока на клиентскую часть.
		 *
		 * @since 2.5.0
		 * @var bool
		 */
		protected bool $enable_block_settings = false;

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
			$this->block_url_path = Helper::get_blocks_url_path( $this->dir_path );

			add_action( 'init', [ $this, 'register_block' ] );

			if ( is_admin() && $this->get_lifecycle_capabilities()['has_enqueue_data'] ) {
				add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_editor_assets' ] );
			}
		}

		/**
		 * Инициализация блока.
		 *
		 * Дочерние блоки переопределяют метод только если им нужны собственные хуки.
		 *
		 * @since 2.5.0
		 */
		public function init() {
		}

		/**
		 * Регистрирует блок в WordPress.
		 *
		 * Если имя блока установлено, регистрирует его с настройками. Блок без собранного `block.json`
		 * (например, во время пересборки `assets/blocks`) пропускается: иначе WordPress принимает путь за имя блока
		 * и пишет замечание `WP_Block_Type_Registry::register` в журнал.
		 *
		 * @since 2.4.0
		 */
		public function register_block(): void {
			if ( ! isset( $this->block_name ) ) {
				return;
			}

			$block_path = $this->block_dir_path . $this->block_name;

			if ( ! is_readable( trailingslashit( $block_path ) . 'block.json' ) ) {
				return;
			}

			$args = $this->needs_render_callback()
				? [
					'render_callback' => [ $this, 'render_callback' ],
				]
				: [];

			$block_type = register_block_type( $block_path, $args );

			if ( ! $block_type ) {
				return;
			}

			$handles = $block_type->editor_script_handles ?? (array) $block_type->editor_script;

			foreach ( $handles as $handle ) {
				wp_set_script_translations( $handle, BVI_TEXT_DOMAIN, BVI_DIR_PATH . 'languages' );
			}
		}

		/**
		 * Подготавливает атрибуты и данные экземпляра блока перед выводом.
		 *
		 * @since 2.4.0
		 *
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content Содержимое блока. По умолчанию пустая строка.
		 * @param WP_Block|null $block Экземпляр блока.
		 * @return string HTML блока.
		 */
		public function render_callback( array $attributes = [], string $content = '', ?WP_Block $block = null ): string {
			if ( null === $block ) {
				return '';
			}

			$render_callback_attributes = $this->parse_render_callback_attributes( $attributes );

			if ( ! function_exists( 'wp_unique_prefixed_id' ) ) {
				$render_callback_attributes['blockId'] = wp_unique_id( $render_callback_attributes['blockId'] ?? $this->get_block_name() );
			} elseif ( empty( $render_callback_attributes['blockId'] ) ) {
				$render_callback_attributes['blockId'] = wp_unique_prefixed_id( $this->get_block_name() );
			} else {
				$render_callback_attributes['blockId'] = wp_unique_prefixed_id( $render_callback_attributes['blockId'] );
			}

			if ( $this->enable_block_settings ) {
				$settings_data = $this->prepare_settings_data( $render_callback_attributes, $content, $block );

				$this->get_asset_data_registry()->add_block_settings( $render_callback_attributes['blockId'], $settings_data );
			}

			$capabilities = $this->get_lifecycle_capabilities();

			if ( ( $capabilities['has_enqueue_data'] || $capabilities['has_enqueue_assets'] ) && ! is_admin() && ! $this->is_rest_api_request() ) {
				$this->enqueue_assets( $render_callback_attributes, $content, $block );
			}

			return $this->render( $render_callback_attributes, $content, $block );
		}

		/**
		 * Записывает активы, используемые для рендеринга блока в контексте редактора.
		 *
		 * Это необходимо, если блок еще не находится в содержимом посте - ``render`` и ``enqueue_assets`` могут быть не запущены.
		 *
		 * @since 2.5.0
		 */
		public function enqueue_editor_assets(): void {
			if ( $this->enqueued_assets ) {
				return;
			}

			$this->enqueued_assets = true;
			$this->enqueue_data();
		}

		/**
		 * Подготавливает массив настроек блока для передачи в JavaScript.
		 *
		 * @since 2.5.0
		 *
		 * @param array    $attributes Ассоциативный массив атрибутов блока.
		 * @param string   $content Контент блока.
		 * @param WP_Block $block Объект блока.
		 * @return array Массив настроек, который будет сериализован и передан на клиент.
		 */
		protected function prepare_settings_data( array $attributes, string $content, WP_Block $block ): array {
			unset( $content, $block );

			return [ ...$attributes ];
		}

		/**
		 * Разбирает атрибуты блока из render_callback.
		 *
		 * @since 2.5.0
		 *
		 * @param WP_Block|array $attributes Атрибуты блока, или экземпляр WP_Block. По умолчанию - пустой массив.
		 * @return WP_Block|array
		 */
		protected function parse_render_callback_attributes( WP_Block|array $attributes ): WP_Block|array {
			return is_a( $attributes, 'WP_Block' ) ? $attributes->attributes : $attributes;
		}

		/**
		 * Подключает ресурсы и данные при каждом выводе блока на сайте.
		 *
		 * WordPress может отменить подключение ресурсов после пустого вывода первого экземпляра.
		 *
		 * @since 2.4.0
		 *
		 * @param array    $attributes Атрибуты блока.
		 * @param string   $content Содержимое блока.
		 * @param WP_Block $block Экземпляр блока.
		 */
		protected function enqueue_assets( array $attributes, string $content, WP_Block $block ): void {
			$this->enqueue_data( $attributes, $content, $block );
		}

		/**
		 * Подключает ассеты и данные блока для редактора и витрины.
		 *
		 * Этот метод можно переопределить в дочернем классе, чтобы передавать специфичные данные
		 * из PHP в JavaScript и подключать vendor-ассеты. В редакторе вызывается без аргументов.
		 *
		 * @since 2.5.0
		 *
		 * @param array         $attributes Атрибуты блока.
		 * @param string        $content Контент блока.
		 * @param WP_Block|null $block Экземпляр блока; в редакторе отсутствует.
		 */
		protected function enqueue_data( array $attributes = [], string $content = '', ?WP_Block $block = null ): void {
		}

		/**
		 * Лениво возвращает экземпляр AssetDataRegistry.
		 *
		 * @since 2.5.0
		 *
		 * @return AssetDataRegistry
		 */
		private function get_asset_data_registry(): AssetDataRegistry {
			if ( null === $this->asset_data_registry ) {
				$this->asset_data_registry = bvi_get_container()->make( AssetDataRegistry::class );
			}

			return $this->asset_data_registry;
		}

		/**
		 * Возвращает карту переопределённых методов жизненного цикла для текущего класса блока.
		 *
		 * @since 2.5.0
		 *
		 * @return array{
		 *     has_render: bool,
		 *     has_enqueue_data: bool,
		 *     has_enqueue_assets: bool,
		 *     has_prepare_settings_data: bool,
		 *     has_render_callback: bool
		 * }
		 */
		private function get_lifecycle_capabilities(): array {
			$class_name = static::class;

			if ( isset( self::$lifecycle_capabilities[ $class_name ] ) ) {
				return self::$lifecycle_capabilities[ $class_name ];
			}

			try {
				self::$lifecycle_capabilities[ $class_name ] = [
					'has_render'                => ( new ReflectionMethod( $class_name, 'render' ) )->getDeclaringClass()->getName() !== self::class,
					'has_enqueue_data'          => ( new ReflectionMethod( $class_name, 'enqueue_data' ) )->getDeclaringClass()->getName() !== self::class,
					'has_enqueue_assets'        => ( new ReflectionMethod( $class_name, 'enqueue_assets' ) )->getDeclaringClass()->getName() !== self::class,
					'has_prepare_settings_data' => ( new ReflectionMethod( $class_name, 'prepare_settings_data' ) )->getDeclaringClass()->getName() !== self::class,
					'has_render_callback'       => ( new ReflectionMethod( $class_name, 'render_callback' ) )->getDeclaringClass()->getName() !== self::class,
				];
			} catch ( ReflectionException ) {
				self::$lifecycle_capabilities[ $class_name ] = [
					'has_render'                => true,
					'has_enqueue_data'          => true,
					'has_enqueue_assets'        => true,
					'has_prepare_settings_data' => true,
					'has_render_callback'       => true,
				];
			}

			return self::$lifecycle_capabilities[ $class_name ];
		}

		/**
		 * Определяет, требуется ли блоку PHP render_callback при регистрации.
		 *
		 * Статические блоки-обёртки без переопределений PHP-рендера, enqueue-хуков и настроек
		 * регистрируются без render_callback, что исключает лишние вызовы при обходе дерева блоков.
		 *
		 * @since 2.5.0
		 *
		 * @return bool
		 */
		private function needs_render_callback(): bool {
			if ( $this->enable_block_settings ) {
				return true;
			}

			$capabilities = $this->get_lifecycle_capabilities();

			return $capabilities['has_render']
				|| $capabilities['has_enqueue_data']
				|| $capabilities['has_enqueue_assets']
				|| $capabilities['has_prepare_settings_data']
				|| $capabilities['has_render_callback'];
		}

		/**
		 * Рендерит HTML-код блока.
		 *
		 * Должен быть реализован в дочернем классе для генерации HTML-кода на основе атрибутов и контента.
		 *
		 * @since 2.4.0
		 *
		 * @param array    $attributes Атрибуты блока.
		 * @param string   $content Контент блока.
		 * @param WP_Block $block Объект блока.
		 * @return string HTML-код блока.
		 */
		protected function render( array $attributes, string $content, WP_Block $block ): string {
			unset( $attributes, $block );

			return $content;
		}

		/**
		 * Определяет REST-запрос по маршруту WordPress или префиксу URL.
		 *
		 * @since 2.5.0
		 *
		 * @return bool
		 */
		protected function is_rest_api_request(): bool {
			static $cached_key    = null;
			static $cached_result = false;

			$rest_route  = $GLOBALS['wp']->query_vars['rest_route'] ?? '';
			$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
			$current_key = $rest_route . '|' . $request_uri;

			if ( $cached_key === $current_key && ! has_filter( 'bvi_is_rest_api_request' ) && ! has_filter( 'rest_url_prefix' ) ) {
				return $cached_result;
			}

			if ( '' !== $rest_route ) {
				$result = (bool) apply_filters( 'bvi_is_rest_api_request', true );
			} elseif ( '' === $request_uri ) {
				$result = false;
			} else {
				$rest_prefix         = trailingslashit( rest_get_url_prefix() );
				$is_rest_api_request = str_contains( $request_uri, $rest_prefix );
				$result              = (bool) apply_filters( 'bvi_is_rest_api_request', $is_rest_api_request );
			}

			$cached_key    = $current_key;
			$cached_result = $result;

			return $result;
		}

		/**
		 * Проверяет, является ли текущий запрос REST API запросом WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @return bool True если запрос выполняется через REST API WordPress, иначе false.
		 */
		public function is_rest_request(): bool {
			return defined( 'REST_REQUEST' ) && REST_REQUEST;
		}

		/**
		 * Получает полное имя блока, используемое в API интерактивности.
		 *
		 * @since 2.4.0
		 *
		 * @return string Полное имя блока в формате "category/block-name".
		 */
		protected function get_full_block_name(): string {
			return $this->block_slug . '/' . $this->block_name;
		}

		/**
		 * Получает имя блока в формате "slug-name".
		 *
		 * Используется для генерации уникального префикса для скриптов и стилей.
		 *
		 * @since 2.5.0
		 *
		 * @return string Имя блока.
		 */
		protected function get_block_name(): string {
			return $this->block_slug . '-' . $this->block_name;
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

		/**
		 * Генерация уникального навигационного идентификатора для блока.
		 *
		 * @since 2.5.0
		 *
		 * @param mixed $block — Экземпляр блока.
		 * @return string — Уникальный навигационный идентификатор.
		 */
		protected function generate_navigation_id( mixed $block ): string {
			return sprintf( 'bvi-plugin-router-region-%s', md5( (string) wp_json_encode( $block->parsed_block['innerBlocks'] ) ) );
		}
	}
}
