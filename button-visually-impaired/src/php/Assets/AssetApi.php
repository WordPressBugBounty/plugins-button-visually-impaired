<?php
/**
 * Регистрация и подключение скриптов и стилей.
 *
 * Обёртка над wp_register_* / wp_enqueue_* с генерацией URL и версии ассетов
 * через Helper (версия плагина, префикс handle, базовые пути assets/js и assets/css).
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Assets
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Assets;

use ReflectionException;
use ReflectionMethod;
use ReflectionProperty;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AssetApi::class ) ) {

	/**
	 * Регистрирует и подключает скрипты и стили плагина.
	 *
	 * Регистрирует и подключает ассеты (CSS/JS) с единым формированием handle, URL и версии.
	 *
	 * @since 2.4.0
	 */
	readonly class AssetApi {

		/**
		 * Инициализация сервиса ассетов.
		 *
		 * @since 2.5.0
		 */
		public function init(): void {
		}

		/**
		 * Регистрирует стиль без подключения.
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор стиля (handle).
		 * @param string|null $file_name Имя файла без расширения (по умолчанию равно $handle).
		 * @param array       $deps Зависимости стиля (handles других стилей).
		 * @param string|null $version Версия файла (если не указано — версия плагина/темы).
		 * @param string      $media Тип носителя (по умолчанию 'all').
		 * @param bool        $raw_path Если true — путь без подстановки assets/css/.
		 */
		public function register_style(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			string $media = 'all',
			bool $raw_path = false
		): void {
			[ $handle, $src, $version ] = $this->get_asset_props( $handle, $file_name, 'css', $version, $raw_path );

			wp_register_style( $handle, $src, $deps, $version, $media );
		}

		/**
		 * Подключает стиль (регистрирует и подключает при необходимости).
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор стиля.
		 * @param string|null $file_name Имя файла без расширения. Пустая строка подключает уже зарегистрированный стиль без src, как wp_enqueue_style().
		 * @param array       $deps Зависимости.
		 * @param string|null $version Версия файла (по умолчанию версия плагина/темы).
		 * @param string      $media Медиа-тип (по умолчанию 'all').
		 * @param bool        $raw_path Если true — путь без assets/css/.
		 * @param bool        $prefixed Если true — будет применён Helper::handle() к $handle.
		 * @param bool|null   $use_min Использовать минифицированный файл; null учитывает SCRIPT_DEBUG.
		 */
		public function enqueue_style(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			string $media = 'all',
			bool $raw_path = false,
			bool $prefixed = true,
			?bool $use_min = null
		): void {
			$asset_handle = $handle;

			if ( $prefixed ) {
				$asset_handle = Helper::handle( $handle );
			}

			if ( '' === $file_name ) {
				wp_enqueue_style( $asset_handle );

				return;
			}

			[ , $src, $version ] = $this->get_asset_props( $handle, $file_name, 'css', $version, $raw_path, $use_min );

			wp_enqueue_style( $asset_handle, $src, $deps, $version, $media );
		}

		/**
		 * Регистрирует скрипт без подключения.
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор скрипта.
		 * @param string|null $file_name Имя файла без расширения (если отличается от $handle).
		 * @param array       $deps Зависимости.
		 * @param string|null $version Версия файла (по умолчанию версия плагина/темы).
		 * @param bool        $in_footer Подключать в футере (по умолчанию true).
		 * @param bool        $raw_path Если true — путь без assets/js/.
		 * @param bool|null   $use_min Использовать минифицированный файл; null учитывает SCRIPT_DEBUG.
		 */
		public function register_script(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			bool $in_footer = true,
			bool $raw_path = false,
			?bool $use_min = null
		): void {
			[ $handle, $src, $version ] = $this->get_asset_props( $handle, $file_name, 'js', $version, $raw_path, $use_min );

			wp_register_script( $handle, $src, $deps, $version, $in_footer );
		}

		/**
		 * Регистрирует обычный пакет по метаданным сборки без постановки в очередь.
		 *
		 * Использует точное имя файла без суффикса .min. Если метаданные ещё не
		 * созданы сборкой, регистрация пропускается.
		 *
		 * @since 2.5.0
		 *
		 * @param string $handle Идентификатор скрипта без префикса плагина.
		 * @param string $file_name Папка пакета в assets/client/packages/ (например `settings`).
		 */
		public function register_script_asset( string $handle, string $file_name ): void {
			$asset = $this->get_package_asset( $file_name );

			if ( null === $asset ) {
				return;
			}

			$this->register_script(
				handle: $handle,
				file_name: Helper::PACKAGES_PATH . "/$file_name/index",
				deps: (array) ( $asset['dependencies'] ?? [] ),
				version: (string) ( $asset['version'] ?? Helper::get_asset_version( Helper::PACKAGES_PATH . "/$file_name/index.js" ) ),
				raw_path: true,
				use_min: false
			);
		}

		/**
		 * Регистрирует общий script module по файлу сборки `assets/client/packages/{$file_name}/index.js`.
		 *
		 * Зависимости и версия берутся из `index.asset.php`, который создаёт
		 * DependencyExtractionWebpackPlugin (`npm run packages:form:compile`). Блоки, импортирующие
		 * модуль по ID (`@bvi/settings`), получают его в import map, WordPress подключает модуль
		 * один раз на страницу. Если модуль ещё не собран, регистрация пропускается.
		 *
		 * @since 2.5.0
		 *
		 * @param string $id ID модуля, как его импортируют блоки (например `@bvi/settings`).
		 * @param string $file_name Папка пакета в `assets/client/packages/` (например `form`).
		 */
		public function register_script_module_asset( string $id, string $file_name ): void {
			if ( ! function_exists( 'wp_register_script_module' ) ) {
				return;
			}

			$asset = $this->get_package_asset( $file_name );

			if ( null === $asset ) {
				return;
			}

			wp_register_script_module(
				$id,
				Helper::get_dir_url( Helper::PACKAGES_PATH . "/$file_name/index.js" ),
				(array) ( $asset['dependencies'] ?? [] ),
				(string) ( $asset['version'] ?? Helper::get_asset_version( Helper::PACKAGES_PATH . "/$file_name/index.js" ) )
			);
		}

		/**
		 * Читает метаданные собранного пакета.
		 *
		 * @since 2.5.0
		 *
		 * @param string $file_name Папка пакета в assets/client/packages/.
		 * @return array|null Метаданные либо null, если файл отсутствует или некорректен.
		 */
		private function get_package_asset( string $file_name ): ?array {
			$asset_file = Helper::get_dir_path( Helper::PACKAGES_PATH . "/$file_name/index.asset.php" );

			if ( ! is_readable( $asset_file ) ) {
				return null;
			}

			$asset = require $asset_file;

			return is_array( $asset ) ? $asset : null;
		}

		/**
		 * Подключает скрипт (регистрирует и подключает при необходимости).
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор скрипта.
		 * @param string|null $file_name Имя файла без расширения. Пустая строка подключает уже зарегистрированный скрипт без src, как wp_enqueue_script().
		 * @param array       $deps Зависимости.
		 * @param string|null $version Версия файла (по умолчанию версия плагина/темы).
		 * @param bool        $in_footer Подключать в футере (по умолчанию true).
		 * @param bool        $raw_path Если true — путь без assets/js/.
		 * @param bool        $use_min Использовать .min (по умолчанию true).
		 * @param bool        $prefixed Если true — будет применён Helper::handle() к $handle.
		 */
		public function enqueue_script(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			bool $in_footer = true,
			bool $raw_path = false,
			bool $use_min = true,
			bool $prefixed = true
		): void {
			$asset_handle = $handle;

			if ( $prefixed ) {
				$asset_handle = Helper::handle( $handle );
			}

			if ( '' === $file_name ) {
				wp_enqueue_script( $asset_handle );

				return;
			}

			[ , $src, $version ] = $this->get_asset_props( $handle, $file_name, 'js', $version, $raw_path, $use_min );

			wp_enqueue_script( $asset_handle, $src, $deps, $version, $in_footer );
		}

		/**
		 * Локализует данные для скрипта.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор скрипта (без префикса, будет нормализован).
		 * @param string $object_name Имя JS-объекта.
		 * @param array  $data Данные для передачи в JS.
		 */
		public function localize_script( string $handle, string $object_name, array $data ): void {
			$handle = Helper::handle( $handle );

			wp_localize_script( $handle, $object_name, $data );
		}

		/**
		 * Добавляет инлайновый скрипт к зарегистрированному скрипту.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор скрипта.
		 * @param string $data Код скрипта.
		 * @param string $position Позиция вставки: 'before' или 'after'.
		 * @param bool   $prefixed Добавлять префикс плагина; false — стандартный handle WordPress.
		 */
		public function add_inline_script( string $handle, string $data, string $position = 'after', bool $prefixed = true ): void {
			if ( $prefixed ) {
				$handle = Helper::handle( $handle );
			}

			wp_add_inline_script( $handle, $data, $position );
		}

		/**
		 * Подключает медиатеку со стандартными настройками и шаблонами WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @param array $args Аргументы подключения медиатеки.
		 */
		public function enqueue_media( array $args = [] ): void {
			wp_enqueue_media( $args );
		}

		/**
		 * Подключает стандартный визуальный редактор WordPress.
		 *
		 * @since 2.5.0
		 */
		public function enqueue_editor(): void {
			wp_enqueue_editor();
		}

		/**
		 * Подключает ресурсы каталога блоков редактора WordPress.
		 *
		 * @since 2.5.0
		 */
		public function enqueue_editor_block_directory_assets(): void {
			wp_enqueue_editor_block_directory_assets();
		}

		/**
		 * Подключает редактор кода и возвращает его настройки WordPress.
		 *
		 * @since 2.5.0
		 *
		 * @param array $args Настройки редактора и MIME-тип.
		 * @return array|false Настройки либо false, если подсветка синтаксиса отключена.
		 */
		public function enqueue_code_editor( array $args ): array|false {
			return wp_enqueue_code_editor( $args );
		}

		/**
		 * Добавляет CSS к зарегистрированному стилю.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор стиля.
		 * @param string $data Код CSS.
		 * @param bool   $prefixed Добавлять префикс плагина.
		 */
		public function add_inline_style( string $handle, string $data, bool $prefixed = true ): void {
			wp_add_inline_style( $prefixed ? Helper::handle( $handle ) : $handle, $data );
		}

		/**
		 * Выводит служебный inline JS в текущей точке документа через WordPress.
		 *
		 * Используется для самостоятельных ответов и загрузчиков, привязанных к хуку вывода.
		 *
		 * @since 2.5.0
		 *
		 * @param string $data Код JavaScript.
		 */
		public function print_inline_script( string $data ): void {
			wp_print_inline_script_tag( $data );
		}

		/**
		 * Генерирует handle (с префиксом), URL и версию для ассета.
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Исходный handle (будет нормализован через Helper::handle()).
		 * @param string|null $file_name Имя файла без расширения (по умолчанию равно $handle).
		 * @param string|null $ext Расширение: 'js' или 'css'.
		 * @param string|null $version Версия ассета (по умолчанию версия плагина/темы).
		 * @param bool        $raw_path Если true — путь без assets/js или assets/css.
		 * @param bool|null   $use_min Использовать .min. Если null — зависит от SCRIPT_DEBUG.
		 * @return array{0:string,1:string,2:string} [ $handle, $src, $version ]
		 */
		protected function get_asset_props(
			string $handle,
			?string $file_name = null,
			?string $ext = 'js',
			?string $version = null,
			bool $raw_path = false,
			?bool $use_min = null
		): array {
			$use_min = $use_min ?? ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG );
			$suffix  = $use_min ? '.min' : '';

			$file_name = $file_name ?? $handle;
			$handle    = Helper::handle( $handle );

			$src = match ( $ext ) {
				'js' => $raw_path
					? Helper::get_dir_url( "$file_name$suffix.js" )
					: Helper::get_dir_url_js( "$file_name$suffix.js" ),
				'css' => $raw_path
					? Helper::get_dir_url( "$file_name$suffix.css" )
					: Helper::get_dir_url_css( "$file_name$suffix.css" ),
				default => '',
			};

			$relative_path = ( $raw_path ? '' : "assets/$ext/" ) . "$file_name$suffix.$ext";
			$version       = $version ?? Helper::get_asset_version( $relative_path );

			return [ $handle, $src, $version ];
		}

		/**
		 * Удаляет стиль из очереди и отменяет его регистрацию.
		 *
		 * @since 2.5.0
		 *
		 * @param string $handle Идентификатор стиля.
		 * @param bool   $prefixed Если true — будет применён Helper::handle() к $handle.
		 * @param bool   $deregister Отменять регистрацию после удаления из очереди.
		 */
		public function dequeue_style( string $handle, bool $prefixed = true, bool $deregister = true ): void {
			if ( $prefixed ) {
				$handle = Helper::handle( $handle );
			}

			wp_dequeue_style( $handle );

			if ( $deregister ) {
				wp_deregister_style( $handle );
			}
		}

		/**
		 * Удаляет скрипт из очереди и отменяет его регистрацию.
		 *
		 * @since 2.5.0
		 *
		 * @param string $handle Идентификатор скрипта.
		 * @param bool   $prefixed Если true — будет применён Helper::handle() к $handle.
		 * @param bool   $deregister Отменять регистрацию после удаления из очереди.
		 */
		public function dequeue_script( string $handle, bool $prefixed = true, bool $deregister = true ): void {
			if ( $prefixed ) {
				$handle = Helper::handle( $handle );
			}

			wp_dequeue_script( $handle );

			if ( $deregister ) {
				wp_deregister_script( $handle );
			}
		}

		/**
		 * Проверяет состояние скрипта в очереди WordPress.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор скрипта (без префикса, будет нормализован).
		 * @param string $status Статус проверки. По умолчанию 'enqueued'.
		 * Допустимые значения: 'enqueued', 'registered', 'queue', 'to_do', 'done'.
		 * @return bool True если скрипт находится в указанном состоянии.
		 */
		public function script_is( string $handle, string $status = 'enqueued' ): bool {
			$original_handle = $handle;
			$handle          = Helper::handle( $handle );

			if ( $this->classic_script_is( $handle, $status, false ) ) {
				return true;
			}

			return $this->script_module_is(
				str_starts_with( $original_handle, '@' ) ? $original_handle : $handle,
				$status
			);
		}

		/**
		 * Проверяет состояние классического скрипта в WP_Scripts без fallback на Script Modules API.
		 *
		 * @since 2.5.0
		 *
		 * @param string $handle Идентификатор скрипта.
		 * @param string $status Статус проверки.
		 * @param bool   $prefixed Если true — будет применён Helper::handle() к $handle.
		 * @return bool True если classic script находится в указанном состоянии.
		 */
		public function classic_script_is( string $handle, string $status = 'enqueued', bool $prefixed = true ): bool {
			if ( $prefixed ) {
				$handle = Helper::handle( $handle );
			}

			return wp_script_is( $handle, $status );
		}

		/**
		 * Проверяет состояние script module в WordPress Script Modules API.
		 *
		 * @since 2.5.0
		 *
		 * @param string $handle Идентификатор module или modulepreload link id.
		 * @param string $status Статус проверки.
		 * @return bool True если module находится в указанном состоянии.
		 */
		public function script_module_is( string $handle, string $status = 'queue' ): bool {
			if ( ! function_exists( 'wp_script_modules' ) ) {
				return false;
			}

			$module_id = $this->normalize_script_module_id( $handle );
			$modules   = wp_script_modules();

			if ( 'registered' === $status ) {
				return array_key_exists( $module_id, $this->get_script_module_registered( $modules ) );
			}

			if ( ! in_array( $status, [ 'enqueued', 'queue' ], true ) ) {
				return false;
			}

			$queue = $this->get_script_module_queue( $modules );

			return in_array( $module_id, $queue, true )
				|| in_array( $module_id, $this->get_script_module_preloads( $modules, $queue ), true );
		}

		/**
		 * Нормализует handle classic settings script в module id.
		 *
		 * @since 2.5.0
		 *
		 * @param string $handle Handle скрипта.
		 * @return string Идентификатор модуля в реестре WordPress.
		 */
		private function normalize_script_module_id( string $handle ): string {
			$modulepreload_suffix = '-js-modulepreload';

			if ( str_ends_with( $handle, $modulepreload_suffix ) ) {
				return substr( $handle, 0, -strlen( $modulepreload_suffix ) );
			}

			if ( str_starts_with( $handle, '@' ) ) {
				return $handle;
			}

			if ( Helper::handle( 'settings' ) === $handle || 'settings' === $handle ) {
				return '@' . Helper::NAMESPACE . '/settings';
			}

			return $handle;
		}

		/**
		 * Возвращает queue script modules с поддержкой WP 6.8.
		 *
		 * @since 2.5.0
		 *
		 * @param object $modules Экземпляр WP_Script_Modules.
		 * @return string[]
		 */
		private function get_script_module_queue( object $modules ): array {
			if ( method_exists( $modules, 'get_queue' ) ) {
				return $modules->get_queue();
			}

			try {
				$property = new ReflectionProperty( $modules, 'queue' );

				return (array) $property->getValue( $modules );
			} catch ( ReflectionException ) {
				return [];
			}
		}

		/**
		 * Возвращает зарегистрированные script modules.
		 *
		 * @since 2.5.0
		 *
		 * @param object $modules Экземпляр WP_Script_Modules.
		 * @return array<string, array>
		 */
		private function get_script_module_registered( object $modules ): array {
			try {
				$property = new ReflectionProperty( $modules, 'registered' );

				return (array) $property->getValue( $modules );
			} catch ( ReflectionException ) {
				return [];
			}
		}

		/**
		 * Возвращает static dependencies, которые WordPress печатает как modulepreload.
		 *
		 * @since 2.5.0
		 *
		 * @param object $modules Экземпляр WP_Script_Modules.
		 * @param array  $queue Очередь script modules.
		 * @return string[]
		 */
		private function get_script_module_preloads( object $modules, array $queue ): array {
			if ( empty( $queue ) ) {
				return [];
			}

			try {
				$method = new ReflectionMethod( $modules, 'get_sorted_dependencies' );

				return (array) $method->invoke( $modules, $queue, [ 'static' ] );
			} catch ( ReflectionException ) {
				return [];
			}
		}
	}
}
