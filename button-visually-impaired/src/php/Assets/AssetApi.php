<?php
/**
 * Класс AssetApi для регистрации и подключения скриптов/стилей
 *
 * Обёртка над wp_register_* / wp_enqueue_* с генерацией URL и версии ассетов
 * через Helper (версия плагина, префикс handle, базовые пути assets/js и assets/css).
 *
 * Урезанная версия по мотивам Strt\Plugin\Assets\AssetApi — без Script Modules
 * API и Select2, которые BVI не использует.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Assets
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Assets;

use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AssetApi::class ) ) {

	/**
	 * Класс AssetApi.
	 *
	 * Регистрирует и подключает ассеты (CSS/JS) с единым формированием handle, URL и версии.
	 *
	 * @since 2.4.0
	 */
	class AssetApi {

		/**
		 * Регистрирует стиль без подключения.
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор стиля (handle).
		 * @param string|null $file_name Имя файла без расширения (по умолчанию равно $handle).
		 * @param array       $deps Зависимости стиля (handles других стилей).
		 * @param string|null $version Версия файла (если не указано — версия плагина).
		 * @param string      $media Тип носителя (по умолчанию 'all').
		 *
		 * @return void
		 */
		public function register_style(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			string $media = 'all'
		): void {
			[ $handle, $src, $version ] = $this->get_asset_props( $handle, $file_name, 'css', $version );

			wp_register_style( $handle, $src, $deps, $version, $media );
		}

		/**
		 * Подключает стиль (регистрирует и подключает при необходимости).
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор стиля.
		 * @param string|null $file_name Имя файла без расширения (если отличается от $handle).
		 * @param array       $deps Зависимости.
		 * @param string|null $version Версия файла (по умолчанию версия плагина).
		 * @param string      $media Медиа-тип (по умолчанию 'all').
		 * @param bool        $prefixed Если true — будет применён Helper::handle() к $handle.
		 *
		 * @return void
		 */
		public function enqueue_style(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			string $media = 'all',
			bool $prefixed = true
		): void {
			$asset_handle = $handle;

			if ( $prefixed ) {
				[ $asset_handle ] = $this->get_asset_props( $handle );
			}

			[ , $src, $version ] = $this->get_asset_props( $handle, $file_name, 'css', $version );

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
		 * @param string|null $version Версия файла (по умолчанию версия плагина).
		 * @param bool        $in_footer Подключать в футере (по умолчанию true).
		 *
		 * @return void
		 */
		public function register_script(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			bool $in_footer = true
		): void {
			[ $handle, $src, $version ] = $this->get_asset_props( $handle, $file_name, 'js', $version );

			wp_register_script( $handle, $src, $deps, $version, $in_footer );
		}

		/**
		 * Подключает скрипт (регистрирует и подключает при необходимости).
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Уникальный идентификатор скрипта.
		 * @param string|null $file_name Имя файла без расширения (если отличается от $handle).
		 * @param array       $deps Зависимости.
		 * @param string|null $version Версия файла (по умолчанию версия плагина).
		 * @param bool        $in_footer Подключать в футере (по умолчанию true).
		 * @param bool        $prefixed Если true — будет применён Helper::handle() к $handle.
		 *
		 * @return void
		 */
		public function enqueue_script(
			string $handle,
			?string $file_name = null,
			array $deps = [],
			?string $version = null,
			bool $in_footer = true,
			bool $prefixed = true
		): void {
			$asset_handle = $handle;

			if ( $prefixed ) {
				[ $asset_handle ] = $this->get_asset_props( $handle );
			}

			[ , $src, $version ] = $this->get_asset_props( $handle, $file_name, 'js', $version );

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
		 *
		 * @return void
		 */
		public function localize_script( string $handle, string $object_name, array $data ): void {
			[ $handle ] = $this->get_asset_props( $handle );

			wp_localize_script( $handle, $object_name, $data );
		}

		/**
		 * Добавляет инлайновый скрипт к зарегистрированному скрипту.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор скрипта (без префикса, будет нормализован).
		 * @param string $data Код скрипта.
		 * @param string $position Позиция вставки: 'before' или 'after' (по умолчанию 'after').
		 *
		 * @return void
		 */
		public function add_inline_script( string $handle, string $data, string $position = 'after' ): void {
			[ $handle ] = $this->get_asset_props( $handle );

			wp_add_inline_script( $handle, $data, $position );
		}

		/**
		 * Добавляет инлайновые стили к зарегистрированному стилю.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор стиля (без префикса, будет нормализован).
		 * @param string $data CSS-код.
		 *
		 * @return void
		 */
		public function add_inline_style( string $handle, string $data ): void {
			[ $handle ] = $this->get_asset_props( $handle );

			wp_add_inline_style( $handle, $data );
		}

		/**
		 * Проверяет состояние скрипта/стиля в очереди WordPress.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор (без префикса, будет нормализован).
		 * @param string $status Статус проверки. По умолчанию 'enqueued'.
		 *
		 * @return bool
		 */
		public function script_is( string $handle, string $status = 'enqueued' ): bool {
			[ $handle ] = $this->get_asset_props( $handle );

			return wp_script_is( $handle, $status );
		}

		/**
		 * Генерирует handle (с префиксом), URL и версию для ассета.
		 *
		 * Файл ищется в assets/js или assets/css (в имени можно указать подпапку, например `settings/index`).
		 * Суффикс `.min` добавляется, если не включён SCRIPT_DEBUG и минифицированный файл существует.
		 *
		 * @since 2.4.0
		 *
		 * @param string      $handle Исходный handle (будет нормализован через Helper::handle()).
		 * @param string|null $file_name Имя файла без расширения (по умолчанию равно $handle).
		 * @param string|null $ext Расширение: 'js' или 'css'.
		 * @param string|null $version Версия ассета (по умолчанию версия плагина).
		 *
		 * @return array{0:string,1:string,2:string} [ $handle, $src, $version ]
		 */
		protected function get_asset_props(
			string $handle,
			?string $file_name = null,
			?string $ext = 'js',
			?string $version = null
		): array {
			$version   = $version ?? Helper::get_version();
			$file_name = $file_name ?? $handle;
			$handle    = Helper::handle( $handle );

			// Минифицированная версия нужна, если не включён SCRIPT_DEBUG и такой файл есть (сборки webpack отдают один минифицированный файл).
			$use_min = ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG )
				&& is_readable( Helper::get_dir_path( "assets/{$ext}/{$file_name}.min.{$ext}" ) );
			$suffix  = $use_min ? '.min' : '';

			$src = match ( (string) $ext ) {
				'js'    => Helper::get_dir_url_js( "{$file_name}{$suffix}.js" ),
				'css'   => Helper::get_dir_url_css( "{$file_name}{$suffix}.css" ),
				default => '',
			};

			return [ $handle, $src, (string) $version ];
		}

		/**
		 * Удаляет стиль из очереди и отменяет его регистрацию.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор стиля.
		 * @param bool   $prefixed Если true — будет применён Helper::handle() к $handle.
		 *
		 * @return void
		 */
		public function dequeue_style( string $handle, bool $prefixed = true ): void {
			if ( $prefixed ) {
				[ $handle ] = $this->get_asset_props( $handle );
			}

			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}

		/**
		 * Удаляет скрипт из очереди и отменяет его регистрацию.
		 *
		 * @since 2.4.0
		 *
		 * @param string $handle Идентификатор скрипта.
		 * @param bool   $prefixed Если true — будет применён Helper::handle() к $handle.
		 *
		 * @return void
		 */
		public function dequeue_script( string $handle, bool $prefixed = true ): void {
			if ( $prefixed ) {
				[ $handle ] = $this->get_asset_props( $handle );
			}

			wp_dequeue_script( $handle );
			wp_deregister_script( $handle );
		}
	}
}
