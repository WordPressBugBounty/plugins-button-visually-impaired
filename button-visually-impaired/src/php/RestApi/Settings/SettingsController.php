<?php
/**
 * REST API настроек плагина.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\RestApi\Settings
 */

declare( strict_types=1 );

namespace Bvi\Plugin\RestApi\Settings;

use Bvi\Plugin\RestApi\Base\RestApiController;
use Bvi\Plugin\Services\Settings\SettingsSchema;
use Bvi\Plugin\Utils\Helper;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( SettingsController::class ) ) {

	/**
	 * Отдаёт схему настроек, сохраняет её и сбрасывает к значениям по умолчанию.
	 *
	 * Маршруты: `GET|PUT /bvi/v1/settings/panel`, `POST /bvi/v1/settings/reset`.
	 *
	 * @since 2.4.0
	 */
	class SettingsController extends RestApiController {

		/**
		 * Базовый путь маршрута.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected $rest_base = 'settings';

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 *
		 * @param SettingsSchema $settings_schema Схема настроек.
		 */
		public function __construct( private readonly SettingsSchema $settings_schema ) {
			parent::__construct();
		}

		/**
		 * Регистрирует маршруты.
		 *
		 * @since 2.4.0
		 */
		public function register_routes(): void {
			register_rest_route(
				$this->namespace,
				'/' . $this->rest_base . '/' . SettingsSchema::TAB_ID,
				[
					[
						'methods'             => WP_REST_Server::READABLE,
						'callback'            => [ $this, 'get_tab' ],
						'permission_callback' => [ $this, 'permissions_check' ],
					],
					[
						'methods'             => WP_REST_Server::EDITABLE,
						'callback'            => [ $this, 'update_tab' ],
						'permission_callback' => [ $this, 'permissions_check' ],
						'args'                => [
							'values' => [
								'type'     => 'object',
								'required' => true,
							],
						],
					],
				]
			);

			register_rest_route(
				$this->namespace,
				'/' . $this->rest_base . '/reset',
				[
					[
						'methods'             => WP_REST_Server::CREATABLE,
						'callback'            => [ $this, 'reset_settings' ],
						'permission_callback' => [ $this, 'permissions_check' ],
					],
				]
			);
		}

		/**
		 * Проверяет nonce и право администратора.
		 *
		 * @since 2.4.0
		 *
		 * @param WP_REST_Request $request Запрос.
		 * @return true|WP_Error True, если nonce верен и у пользователя есть право администратора.
		 */
		public function permissions_check( WP_REST_Request $request ): true|WP_Error {
			$nonce_check = $this->check_wp_rest_nonce( $request );

			if ( true !== $nonce_check ) {
				return $nonce_check;
			}

			if ( ! current_user_can( Helper::get_capability() ) ) {
				return new WP_Error( 'bvi_settings_forbidden', __( 'Недостаточно прав для изменения настроек.', 'button-visually-impaired' ), [ 'status' => rest_authorization_required_code() ] );
			}

			return true;
		}

		/**
		 * Возвращает схему и значения.
		 *
		 * @since 2.4.0
		 *
		 * @return WP_REST_Response|WP_Error Схема вкладки и текущие значения либо ошибка.
		 *
		 * @example
		 * GET /wp-json/bvi/v1/settings/panel
		 */
		public function get_tab(): WP_REST_Response|WP_Error {
			$tab = $this->settings_schema->get_tab( SettingsSchema::TAB_ID );

			if ( is_wp_error( $tab ) ) {
				return $tab;
			}

			return rest_ensure_response( $tab );
		}

		/**
		 * Сохраняет значения вкладки.
		 *
		 * @since 2.4.0
		 *
		 * @param WP_REST_Request $request Запрос.
		 * @return WP_REST_Response|WP_Error Сохранённые значения и уведомления либо ошибка проверки.
		 */
		public function update_tab( WP_REST_Request $request ): WP_REST_Response|WP_Error {
			$values = $request->get_param( 'values' );

			if ( ! is_array( $values ) ) {
				return new WP_Error( 'bvi_settings_invalid_values', __( 'Некорректные значения настроек.', 'button-visually-impaired' ), [ 'status' => 400 ] );
			}

			$result = $this->settings_schema->save( SettingsSchema::TAB_ID, $values );

			if ( is_wp_error( $result ) ) {
				return $result;
			}

			return rest_ensure_response( $result );
		}

		/**
		 * Сбрасывает настройки, оставляя прежним «Плагин активен».
		 *
		 * @since 2.4.0
		 *
		 * @return WP_REST_Response|WP_Error Значения после сброса и уведомление либо ошибка записи.
		 */
		public function reset_settings(): WP_REST_Response|WP_Error {
			$result = $this->settings_schema->reset();

			if ( is_wp_error( $result ) ) {
				return $result;
			}

			return rest_ensure_response( $result );
		}
	}
}
