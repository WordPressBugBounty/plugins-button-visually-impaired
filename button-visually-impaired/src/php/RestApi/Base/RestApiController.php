<?php
/**
 * Базовый REST-контроллер плагина.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\RestApi\Base
 */

declare( strict_types=1 );

namespace Bvi\Plugin\RestApi\Base;

use Bvi\Plugin\Utils\Helper;
use WP_Error;
use WP_REST_Controller;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( RestApiController::class ) ) {

	/**
	 * Регистрирует маршруты и проверяет nonce REST.
	 *
	 * @since 2.4.0
	 */
	abstract class RestApiController extends WP_REST_Controller {

		/**
		 * Пространство имён API.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected $namespace = Helper::NAMESPACE . '/v1';

		/**
		 * Базовый путь эндпоинта.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected $rest_base = '';

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			add_action( 'rest_api_init', [ $this, 'register_routes' ] );
		}

		/**
		 * Проверяет nonce запроса (`X-WP-Nonce`).
		 *
		 * @since 2.4.0
		 *
		 * @param WP_REST_Request $request Запрос.
		 * @return true|WP_Error
		 */
		protected function check_wp_rest_nonce( WP_REST_Request $request ): true|WP_Error {
			if ( apply_filters( 'bvi_rest_disable_nonce_check', false ) ) {
				return true;
			}

			$nonce = $request->get_header( 'X-WP-Nonce' );

			if ( ! is_string( $nonce ) || '' === $nonce ) {
				$nonce = isset( $_SERVER['HTTP_X_WP_NONCE'] ) ? (string) wp_unslash( $_SERVER['HTTP_X_WP_NONCE'] ) : '';
			}

			if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
				return new WP_Error( 'bvi_rest_invalid_nonce', __( 'Неверный или отсутствующий nonce.', 'button-visually-impaired' ), [ 'status' => 403 ] );
			}

			return true;
		}
	}
}
