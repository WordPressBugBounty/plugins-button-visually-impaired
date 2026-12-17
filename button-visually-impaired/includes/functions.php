<?php
/**
 * Общие функции плагина.
 *
 * @since   2.4.0
 * @package Bvi\Plugin
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'bvi_default_options' ) ) {

	/**
	 * Возвращает значения опций плагина по умолчанию.
	 *
	 * @since 2.4.0
	 *
	 * @return array<string, string> Ключ опции => значение (булевы значения — строки 'true'/'false').
	 */
	function bvi_default_options(): array {
		return [
			'active'        => 'false',
			'theme'         => 'white',
			'font'          => 'arial',
			'fontSize'      => '16',
			'letterSpacing' => 'normal',
			'lineHeight'    => 'normal',
			'images'        => 'true',
			'reload'        => 'false',
			'speech'        => 'true',
			'builtElements' => 'true',
			'panelHide'     => 'false',
			'panelFixed'    => 'true',
			'panelMenuOpen' => 'false',
			'lang'          => 'ru-RU',
			'copyright'     => 'true',
		];
	}
}

if ( ! function_exists( 'bvi_get_option' ) ) {

	/**
	 * Возвращает значение опции плагина BVI (или значение по ключу внутри неё).
	 *
	 * Сохранённые настройки дополняются значениями по умолчанию из bvi_default_options().
	 *
	 * @since 2.4.0
	 *
	 * @param string $key Необязательно. Ключ внутри массива опции. Пустая строка — вернуть весь массив.
	 *                              По умолчанию пустая строка.
	 * @param mixed  $default_value Необязательно. Значение, если ключа нет. Для пустого ключа массив задаёт значения по умолчанию.
	 * @return mixed Весь массив опции, значение по ключу или $default_value.
	 *
	 * @example
	 * $active = bvi_get_option( 'active' );
	 */
	function bvi_get_option( string $key = '', mixed $default_value = null ): mixed {
		$stored   = get_option( BVI_OPTION_NAME );
		$defaults = '' === $key && is_array( $default_value ) ? $default_value : bvi_default_options();
		$option   = wp_parse_args( is_array( $stored ) ? $stored : [], $defaults );

		if ( '' === $key ) {
			return $option;
		}

		return $option[ $key ] ?? $default_value;
	}
}

if ( ! function_exists( 'bvi_update_option' ) ) {

	/**
	 * Записывает (создаёт либо обновляет) опцию плагина BVI.
	 *
	 * @since 2.4.0
	 *
	 * @param array<string, string> $option Полный массив опции.
	 * @return bool True, если опция добавлена или обновлена, иначе false.
	 */
	function bvi_update_option( array $option ): bool {
		if ( false === get_option( BVI_OPTION_NAME ) ) {
			return add_option( BVI_OPTION_NAME, $option );
		}

		return update_option( BVI_OPTION_NAME, $option );
	}
}

if ( ! function_exists( 'bvi_activation_hook' ) ) {

	/**
	 * Обёртка активации плагина.
	 *
	 * @since 2.4.0
	 */
	function bvi_activation_hook(): void {
		/**
		 * Срабатывает при активации плагина.
		 *
		 * @since 2.4.0
		 */
		do_action( 'bvi_activation_hook' );
	}
}

if ( ! function_exists( 'bvi_uninstall_hook' ) ) {

	/**
	 * Обёртка деинсталляции плагина.
	 *
	 * @since 2.4.0
	 */
	function bvi_uninstall_hook(): void {
		/**
		 * Срабатывает при удалении плагина.
		 *
		 * @since 2.4.0
		 */
		do_action( 'bvi_uninstall_hook' );
	}
}
