<?php
/**
 * Предзагрузка ответов REST API для передачи в браузер.
 *
 * Сервер один раз выполняет запрос через `rest_preload_api_request()` и отдаёт тело
 * в `window.bviSettings` и в middleware `wp.apiFetch`, без повторного запроса со страницы.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Assets
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Assets;

use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Hydration::class ) ) {

	/**
	 * Безопасно читает ответ REST API на сервере.
	 *
	 * @since 2.5.0
	 */
	readonly class Hydration {

		/**
		 * Возвращает предзагруженный ответ REST API.
		 *
		 * Для маршрутов плагина на время внутреннего запроса отключается проверка nonce:
		 * у серверного запроса нет заголовка `X-WP-Nonce`. Право пользователя проверяется как обычно.
		 *
		 * @since 2.5.0
		 *
		 * @param string $path Путь REST, начинается с `/` (например `/bvi/v1/settings/panel`).
		 * @return array{body?: mixed, headers?: array<string, mixed>} Ответ либо пустой массив.
		 */
		public function get_rest_api_response_data( string $path ): array {
			if ( '' === $path || ! str_starts_with( $path, '/' ) ) {
				return [];
			}

			$is_plugin_request = str_starts_with( $path, '/' . Helper::NAMESPACE . '/' );

			if ( $is_plugin_request ) {
				$this->disable_nonce_check();
			}

			try {
				$preloaded = rest_preload_api_request( [], $path );
			} finally {
				if ( $is_plugin_request ) {
					$this->restore_nonce_check();
				}
			}

			if ( isset( $preloaded[ $path ] ) && is_array( $preloaded[ $path ] ) ) {
				return $preloaded[ $path ];
			}

			return [];
		}

		/**
		 * Сообщает REST-контроллеру, что текущий запрос — серверная гидрация.
		 *
		 * @since 2.5.0
		 *
		 * @return bool Всегда true для внутреннего запроса.
		 */
		public function disable_nonce_check_callback(): bool {
			return true;
		}

		/**
		 * Отключает проверку nonce на время гидрации.
		 *
		 * @since 2.5.0
		 */
		protected function disable_nonce_check(): void {
			add_filter( 'bvi_rest_disable_nonce_check', [ $this, 'disable_nonce_check_callback' ] );
		}

		/**
		 * Возвращает проверку nonce после гидрации.
		 *
		 * @since 2.5.0
		 */
		protected function restore_nonce_check(): void {
			remove_filter( 'bvi_rest_disable_nonce_check', [ $this, 'disable_nonce_check_callback' ] );
		}
	}
}
