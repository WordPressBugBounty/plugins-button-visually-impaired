<?php
/**
 * Общие параметры и пути плагина BVI.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Utils
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Utils;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Helper::class ) ) {

	/**
	 * Предоставляет пути, URL, версии ассетов и общие параметры BVI.
	 *
	 * @since 2.4.0
	 */
	class Helper {

		/**
		 * Префикс REST и JS-глобалов плагина.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		public const string NAMESPACE = 'bvi';

		/**
		 * Имя опции версии схемы данных.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		public const string OPTION_VERSION_DB = BVI_OPTION_VERSION_DB;

		/**
		 * Каталог собранных пакетов относительно корня плагина.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		public const string PACKAGES_PATH = 'assets/client/packages';

		/**
		 * Цвет текста кнопки по умолчанию.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		public const string LINK_COLOR = '#ffffff';

		/**
		 * Цвет фона кнопки по умолчанию.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		public const string LINK_BG = '#e53935';

		/**
		 * Возвращает человекочитаемое имя плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string Название плагина из BVI_NAME.
		 */
		public static function get_name(): string {
			return BVI_NAME;
		}

		/**
		 * Возвращает путь к основному файлу плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string Путь к основному файлу плагина.
		 */
		public static function get_file(): string {
			return BVI_FILE;
		}

		/**
		 * Возвращает абсолютный путь к директории плагина с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь внутри плагина.
		 * @return string Абсолютный путь внутри каталога плагина.
		 */
		public static function get_dir_path( string $path = '' ): string {
			return trailingslashit( BVI_DIR_PATH ) . ltrim( $path, '/' );
		}

		/**
		 * Возвращает URL директории плагина с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь внутри плагина.
		 * @return string
		 *
		 * @example
		 * Helper::get_dir_url( 'assets/js/bvi.js' );
		 */
		public static function get_dir_url( string $path = '' ): string {
			return trailingslashit( BVI_URL ) . ltrim( $path, '/' );
		}

		/**
		 * Возвращает URL директории assets/css с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь к CSS-файлу.
		 * @return string Абсолютный URL ресурса из assets/css/.
		 */
		public static function get_dir_url_css( string $path = '' ): string {
			return self::get_dir_url( 'assets/css/' . ltrim( $path, '/' ) );
		}

		/**
		 * Возвращает URL директории assets/js с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь к JS-файлу.
		 * @return string Абсолютный URL ресурса из assets/js/.
		 */
		public static function get_dir_url_js( string $path = '' ): string {
			return self::get_dir_url( 'assets/js/' . ltrim( $path, '/' ) );
		}

		/**
		 * Возвращает slug плагина (используется как префикс handle и др.).
		 *
		 * @since 2.4.0
		 *
		 * @return string Идентификатор меню плагина.
		 */
		public static function get_slug(): string {
			return BVI_MENU_SLUG;
		}

		/**
		 * Формирует handle с префиксом slug плагина.
		 *
		 * Если $handle пустой — возвращает только slug.
		 *
		 * @since 2.4.0
		 *
		 * @param string|null $handle Суффикс handle (опционально).
		 * @return string Идентификатор ресурса с префиксом BVI.
		 */
		public static function handle( ?string $handle = null ): string {
			return $handle ? self::get_slug() . '-' . $handle : self::get_slug();
		}

		/**
		 * Возвращает версию плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string Версия плагина.
		 */
		public static function get_version(): string {
			return BVI_VERSION;
		}

		/**
		 * Возвращает версию схемы данных плагина.
		 *
		 * @since 2.5.0
		 *
		 * @return string Версия БД.
		 */
		public static function get_version_db(): string {
			return BVI_VERSION_DB;
		}

		/**
		 * Возвращает версию локального файла: версия плагина и время изменения.
		 *
		 * @since 2.4.0
		 *
		 * @param string $relative_path Путь относительно каталога плагина.
		 * @return string Версия плагина с отметкой времени файла, если файл доступен.
		 */
		public static function get_asset_version( string $relative_path ): string {
			$file  = self::get_dir_path( $relative_path );
			$mtime = is_readable( $file ) ? (int) filemtime( $file ) : 0;

			return $mtime > 0 ? self::get_version() . '.' . $mtime : self::get_version();
		}

		/**
		 * Возвращает capability страниц и REST настроек плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string Право доступа к настройкам BVI.
		 */
		public static function get_capability(): string {
			return 'administrator';
		}

		/**
		 * Возвращает абсолютный путь к директории блоков assets/blocks с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь внутри assets/blocks.
		 * @return string Абсолютный путь внутри assets/blocks/.
		 */
		public static function get_blocks_dir_path( string $path = '' ): string {
			return self::get_dir_path( 'assets/blocks/' . ltrim( $path, '/' ) );
		}

		/**
		 * Возвращает URL директории блоков assets/blocks с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь внутри assets/blocks.
		 * @return string URL ресурса блока.
		 */
		public static function get_blocks_url_path( string $path = '' ): string {
			return self::get_dir_url( 'assets/blocks/' . ltrim( $path, '/' ) );
		}

		/**
		 * Возвращает SVG-иконку глаза для кнопки включения версии для слабовидящих.
		 *
		 * @since 2.4.0
		 *
		 * @return string HTML SVG-иконки (декоративная, скрыта от скринридеров).
		 */
		public static function get_icon_eye(): string {
			return '<svg aria-hidden="true" focusable="false" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="bvi-svg-eye"><path fill="currentColor" d="M572.52 241.4C518.29 135.59 410.93 64 288 64S57.68 135.64 3.48 241.41a32.35 32.35 0 0 0 0 29.19C57.71 376.41 165.07 448 288 448s230.32-71.64 284.52-177.41a32.35 32.35 0 0 0 0-29.19zM288 400a144 144 0 1 1 144-144 143.93 143.93 0 0 1-144 144zm0-240a95.31 95.31 0 0 0-25.31 3.79 47.85 47.85 0 0 1-66.9 66.9A95.78 95.78 0 1 0 288 160z" class="bvi-svg-eye"></path></svg>';
		}

		/**
		 * Проверяет hex-цвет; для пустого или недопустимого значения возвращает цвет по умолчанию.
		 *
		 * @since 2.4.0
		 *
		 * @param mixed  $value Проверяемое значение.
		 * @param string $default_color Цвет по умолчанию (hex).
		 * @return string Цвет в формате #rgb или #rrggbb.
		 */
		public static function sanitize_color( mixed $value, string $default_color ): string {
			$color = sanitize_hex_color( is_scalar( $value ) ? (string) $value : '' );

			return $color ?: $default_color;
		}

		/**
		 * Возвращает nonce для REST API (`X-WP-Nonce`).
		 *
		 * @since 2.5.0
		 *
		 * @return string Токен для запросов к REST API WordPress.
		 */
		public static function get_rest_nonce(): string {
			return wp_create_nonce( 'wp_rest' );
		}

		/**
		 * Проверяет, что текущий запрос — REST настроек плагина.
		 *
		 * @since 2.5.0
		 *
		 * @return bool Относится ли запрос к маршрутам настроек BVI.
		 */
		public static function is_settings_rest_request(): bool {
			$route = '/' . self::NAMESPACE . '/v1/settings';

			if ( isset( $_GET['rest_route'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- маршрут только читается.
				$rest_route = '/' . ltrim( (string) wp_unslash( $_GET['rest_route'] ), '/' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

				return str_starts_with( $rest_route, $route );
			}

			$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$path = (string) wp_parse_url( $uri, PHP_URL_PATH );

			return str_contains( $path, '/' . rest_get_url_prefix() . $route );
		}

		/**
		 * Возвращает текст кнопки включения версии для слабовидящих по умолчанию.
		 *
		 * @since 2.4.0
		 *
		 * @return string Переведённый текст без HTML.
		 */
		public static function get_default_link_text(): string {
			return __( 'Версия сайта для слабовидящих', 'button-visually-impaired' );
		}

		/**
		 * Возвращает slug категории блоков для редактора.
		 *
		 * @since 2.4.0
		 *
		 * @return string Идентификатор категории блоков BVI.
		 */
		public static function get_block_category_slug(): string {
			return self::get_slug();
		}
	}
}
