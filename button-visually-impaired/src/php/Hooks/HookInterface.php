<?php
/**
 * HookInterface class.
 *
 * Контракт хуков, инициализируемых через `ServiceProvider::boot()`.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Hooks
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Hooks;

defined( 'ABSPATH' ) || exit;

if ( ! interface_exists( HookInterface::class ) ) {

	/**
	 * Контракт init-хуков плагина.
	 *
	 * @since 2.4.0
	 */
	interface HookInterface {

		/**
		 * Регистрирует WordPress-хуки.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function init(): void;
	}
}
