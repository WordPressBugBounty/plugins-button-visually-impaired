<?php
/**
 * Plugin Name: Button visually impaired
 * Plugin URI: http://bvi.isvek.ru/
 * Description: Button visually impaired — это плагин, который автоматически изменяет версию вашего сайта для слабовидящих людей. Панель на сайте для слабовидящих дает возможность изменять цветовую гамму сайта, размеры шрифтов, синтезатор речи озвучит вслух изменения настроек. С помощью неё можно изменять функции сайта, которые удовлетворят потребностями людей с ограниченными возможностями.
 * Version: 2.5.0
 * Requires at least: 6.0
 * Requires PHP: 8.3
 * Author: Veks
 * Text Domain: button-visually-impaired
 * Domain Path: /languages
 * Author URI: https://github.com/veks
 * License: GPLv2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 *
 * Основной файл плагина: константы, проверка окружения, автозагрузка и запуск сервисов.
 *
 * @since   1.0.0
 * @package Bvi\Plugin
 */

declare( strict_types=1 );

use Bvi\Plugin\Setup\Container;
use Bvi\Plugin\Setup\ServiceProvider;

defined( 'ABSPATH' ) || exit;

/**
 * Абсолютный путь к директории плагина со слэшем в конце.
 *
 * @since 2.4.0
 */
define( 'BVI_DIR_PATH', plugin_dir_path( __FILE__ ) );

/**
 * URL директории плагина со слэшем в конце.
 *
 * @since 2.4.0
 */
define( 'BVI_URL', plugin_dir_url( __FILE__ ) );

/**
 * Абсолютный путь к основному файлу плагина.
 *
 * @since 2.4.0
 */
const BVI_FILE = __FILE__;

/**
 * Путь к директории переводов относительно директории плагинов (для load_plugin_textdomain()).
 *
 * @since 2.4.0
 */
define( 'BVI_LANG_PATH', dirname( plugin_basename( __FILE__ ) ) . '/languages' );

/**
 * URL директории CSS-файлов плагина.
 *
 * @since 2.4.0
 */
const BVI_URL_CSS = BVI_URL . 'assets/css/';

/**
 * URL директории JS-файлов плагина.
 *
 * @since 2.4.0
 */
const BVI_URL_JS = BVI_URL . 'assets/js/';

/**
 * Версия плагина. Используется как версия ассетов (сброс кеша браузера).
 *
 * @since 2.4.0
 */
const BVI_VERSION = '2.5.0';

/**
 * Минимальная версия PHP для работы плагина.
 *
 * @since 2.4.0
 */
const BVI_PHP_VERSION = '8.3';

/**
 * Полное название плагина.
 *
 * @since 2.4.0
 */
const BVI_NAME = 'Button visually impaired';

/**
 * Короткое название плагина (пункт меню админки).
 *
 * @since 2.4.0
 */
const BVI_NAME_SHORT = 'BVI';

/**
 * Имя опции WordPress, в которой хранятся настройки плагина.
 *
 * @since 2.4.0
 */
const BVI_OPTION_NAME = 'bvi-option';

/**
 * Группа настроек для register_setting() и settings_fields().
 *
 * @since 2.4.0
 */
const BVI_OPTION_GROUP = 'bvi-option-group';

/**
 * Slug страницы настроек плагина в админке.
 *
 * @since 2.4.0
 */
const BVI_MENU_SLUG = 'bvi';

/**
 * Text domain плагина (совпадает со slug плагина в репозитории WordPress.org).
 *
 * Используется там, где домен передаётся аргументом (`wp_set_script_translations()`): в вызовах
 * `__()`, `esc_html__()` и т.п. домен должен быть строковым литералом, иначе строки не извлекаются.
 *
 * @since 2.4.0
 */
const BVI_TEXT_DOMAIN = 'button-visually-impaired';

/**
 * Slug страницы «Инструкция» (подменю плагина в админке).
 *
 * @since 2.4.0
 */
const BVI_HELP_SLUG = 'bvi-help';

/**
 * Идентификатор основной секции настроек.
 *
 * @since 2.4.0
 */
const BVI_SETTINGS_SECTION = 'bvi-settings-section';

/**
 * Версия схемы хранимых опций. Повышается только при изменении структуры данных.
 *
 * @since 2.4.0
 */
const BVI_VERSION_DB = '3';

/**
 * Имя опции WordPress, в которой хранится версия схемы опций.
 *
 * @since 2.4.0
 */
const BVI_OPTION_VERSION_DB = 'bvi_version_db';

/*
 * Плагин работает только на PHP 8.3 и выше: иначе показываем уведомление и прекращаем загрузку.
 */
if ( version_compare( PHP_VERSION, BVI_PHP_VERSION, '<' ) ) {
	/**
	 * Выводит уведомление о неподходящей версии PHP.
	 *
	 * @since 2.4.0
	 */
	add_action(
		'admin_notices',
		function (): void {
			printf(
				'<div class="notice notice-error is-dismissible"><p>%s</p></div>',
				sprintf(
					/* translators: 1: минимально необходимая версия PHP, 2: версия PHP на сервере. */
					esc_html__( 'Для работы плагина Button visually impaired требуется минимум версия %1$s PHP. У Вас %2$s PHP версия.', 'button-visually-impaired' ),
					'<strong>' . esc_html( BVI_PHP_VERSION ) . '</strong>',
					'<strong>' . esc_html( PHP_VERSION ) . '</strong>'
				)
			);
		}
	);

	return;
}

/*
 * Автозагрузка через Composer.
 */
$bvi_autoload_path = BVI_DIR_PATH . 'vendor/autoload.php';

if ( ! is_readable( $bvi_autoload_path ) ) {
	/**
	 * Выводит уведомление об отсутствии автозагрузчика Composer.
	 *
	 * @since 2.4.0
	 */
	add_action(
		'admin_notices',
		function (): void {
			echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Button visually impaired: не найден vendor/autoload.php. Выполните composer install.', 'button-visually-impaired' ) . '</p></div>';
		}
	);

	return;
}

require_once $bvi_autoload_path;

unset( $bvi_autoload_path );

if ( ! function_exists( 'bvi_get_container' ) ) {

	/**
	 * Возвращает глобальный экземпляр контейнера BVI.
	 *
	 * @since 2.4.0
	 *
	 * @return Container
	 */
	function bvi_get_container(): Container {
		static $container = null;

		return $container ??= new Container();
	}
}

if ( ! function_exists( 'bvi_render_boot_error' ) ) {

	/**
	 * Показывает ошибку инициализации BVI в админке.
	 *
	 * @since 2.4.0
	 *
	 * @param Throwable $error Ошибка.
	 */
	function bvi_render_boot_error( Throwable $error ): void {
		/**
		 * Выводит уведомление об ошибке инициализации плагина.
		 *
		 * @since 2.4.0
		 */
		add_action(
			'admin_notices',
			function () use ( $error ): void {
				printf(
					'<div class="notice notice-error is-dismissible"><p>Button visually impaired: %s</p></div>',
					esc_html( $error->getMessage() )
				);
			}
		);
	}
}

if ( ! function_exists( 'bvi_boot_services' ) ) {

	/**
	 * Регистрирует и инициализирует основные сервисы BVI.
	 *
	 * @since 2.4.0
	 */
	function bvi_boot_services(): void {
		$container        = bvi_get_container();
		$service_provider = new ServiceProvider( $container );

		$service_provider->register();
		$service_provider->boot();
	}
}

if ( ! function_exists( 'bvi_register_lifecycle_hooks' ) ) {

	/**
	 * Регистрирует activation/uninstall-хуки плагина.
	 *
	 * @since 2.4.0
	 */
	function bvi_register_lifecycle_hooks(): void {
		register_activation_hook( BVI_FILE, 'bvi_activation_hook' );
		register_uninstall_hook( BVI_FILE, 'bvi_uninstall_hook' );
	}
}

/*
 * Запуск сервисов и регистрация lifecycle-хуков.
 */
if ( ! function_exists( 'bvi_boot_modules' ) ) {

	/**
	 * Подключает внешние модули после загрузки всех плагинов.
	 *
	 * Основные сервисы к этому моменту уже запущены через bvi_boot_services().
	 *
	 * @since 2.4.0
	 */
	function bvi_boot_modules(): void {
		try {
			$container = bvi_get_container();

			/**
			 * Сторонний код регистрирует сервисы в общем контейнере.
			 *
			 * @since 2.4.0
			 *
			 * @param Container $container Контейнер плагина.
			 */
			do_action( 'bvi_register_services', $container );

			/**
			 * Список внешних модулей с методами register() и boot().
			 *
			 * @since 2.4.0
			 *
			 * @param array<int, object> $modules Модули.
			 */
			$modules = apply_filters( 'bvi_modules', [] );

			foreach ( $modules as $module ) {
				if ( is_object( $module ) && method_exists( $module, 'register' ) ) {
					$module->register( $container );
				}
			}

			foreach ( $modules as $module ) {
				if ( is_object( $module ) && method_exists( $module, 'boot' ) ) {
					$module->boot( $container );
				}
			}

			do_action( 'bvi_loaded', $container );
		} catch ( Throwable $error ) {
			bvi_render_boot_error( $error );
		}
	}
}

try {
	bvi_boot_services();
	bvi_register_lifecycle_hooks();
} catch ( Throwable $error ) {
	bvi_render_boot_error( $error );
}

add_action( 'plugins_loaded', 'bvi_boot_modules', 20 );
