<?php
/**
 * Класс Helper — набор вспомогательных методов плагина
 *
 * Урезанная версия по мотивам Strt\Plugin\Utils\Helper — только то, что
 * реально нужно BVI (пути, URL, версия, slug/handle).
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Utils
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Utils;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Helper::class ) ) {

	/**
	 * Класс Helper.
	 *
	 * @since 2.4.0
	 */
	class Helper {

		/**
		 * Цвет текста кнопки по умолчанию.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		public const LINK_COLOR = '#ffffff';

		/**
		 * Цвет фона кнопки по умолчанию.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		public const LINK_BG = '#e53935';

		/**
		 * Возвращает человекочитаемое имя плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string
		 */
		public static function get_name(): string {
			return BVI_NAME;
		}

		/**
		 * Возвращает путь к основному файлу плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string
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
		 *
		 * @return string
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
		 *
		 * @return string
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
		 *
		 * @return string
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
		 *
		 * @return string
		 */
		public static function get_dir_url_js( string $path = '' ): string {
			return self::get_dir_url( 'assets/js/' . ltrim( $path, '/' ) );
		}

		/**
		 * Возвращает slug плагина (используется как префикс handle и др.).
		 *
		 * @since 2.4.0
		 *
		 * @return string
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
		 *
		 * @return string
		 */
		public static function handle( ?string $handle = null ): string {
			return $handle ? self::get_slug() . '-' . $handle : self::get_slug();
		}

		/**
		 * Возвращает версию плагина.
		 *
		 * @since 2.4.0
		 *
		 * @return string
		 */
		public static function get_version(): string {
			return BVI_VERSION;
		}

		/**
		 * Возвращает абсолютный путь к директории блоков assets/blocks с добавлением относительного пути.
		 *
		 * @since 2.4.0
		 *
		 * @param string $path Относительный путь внутри assets/blocks.
		 *
		 * @return string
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
		 *
		 * @return string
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
		 * @param mixed  $value         Проверяемое значение.
		 * @param string $default_color Цвет по умолчанию (hex).
		 *
		 * @return string Цвет в формате #rgb или #rrggbb.
		 */
		public static function sanitize_color( mixed $value, string $default_color ): string {
			$color = sanitize_hex_color( is_scalar( $value ) ? (string) $value : '' );

			return $color ? $color : $default_color;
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
		 * @return string
		 */
		public static function get_block_category_slug(): string {
			return self::get_slug();
		}
	}
}
