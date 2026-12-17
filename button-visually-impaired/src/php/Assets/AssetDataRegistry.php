<?php
/**
 * Передача настроек плагина и блоков из PHP в JavaScript.
 *
 * Данные попадают в `window.{namespace}Settings` и `window.{namespace}BlockSettings`
 * (`Helper::NAMESPACE`) и читаются модулем `@bvi/settings`.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Assets
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Assets;

use Bvi\Plugin\Hooks\HookInterface;
use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AssetDataRegistry::class ) ) {

	/**
	 * Собирает настройки и предзагруженные ответы REST для пакета @bvi/settings.
	 *
	 * Позволяет регистрировать данные (в том числе лениво, через callable) и передаёт их в редактор блоков.
	 *
	 * @since 2.4.0
	 */
	class AssetDataRegistry implements HookInterface {

		/**
		 * Handle скрипта `@bvi/settings` (без префикса, префикс добавляет AssetApi).
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private string $handle = 'settings';

		/**
		 * Зарегистрированные данные для передачи в JS.
		 *
		 * @since 2.4.0
		 * @var array<string, mixed>
		 */
		private array $data = [];

		/**
		 * Ленивые данные (callable, вычисляются перед выводом).
		 *
		 * @since 2.4.0
		 * @var array<string, callable>
		 */
		private array $lazy_data = [];

		/**
		 * Настройки блоков, отдельно от общих данных.
		 *
		 * @since 2.4.0
		 * @var array<string, array<string, mixed>>
		 */
		private array $block_settings = [];

		/**
		 * Предзагруженные ответы REST: путь => `body` и `headers`.
		 *
		 * @since 2.5.0
		 * @var array<string, array<string, mixed>>
		 */
		private array $preloaded_api_requests = [];

		/**
		 * Экземпляр AssetApi (регистрация скриптов и inline-скриптов).
		 *
		 * @since 2.4.0
		 * @var AssetApi
		 */
		protected AssetApi $asset_api;

		/**
		 * Предзагрузка ответов REST.
		 *
		 * @since 2.5.0
		 * @var Hydration
		 */
		protected Hydration $hydration;

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 *
		 * @param Hydration $hydration Предзагрузка REST.
		 * @param AssetApi  $asset_api Регистрация скриптов.
		 */
		public function __construct( Hydration $hydration, AssetApi $asset_api ) {
			$this->hydration = $hydration;
			$this->asset_api = $asset_api;
		}

		/**
		 * Регистрирует WordPress-хуки.
		 *
		 * @since 2.4.0
		 */
		public function init(): void {
			add_action( 'init', [ $this, 'register_script' ], 1 );

			if ( ! is_admin() && function_exists( 'wp_is_block_theme' ) && ! wp_is_block_theme() ) {
				add_action( 'wp_print_footer_scripts', [ $this, 'enqueue_asset_data' ], 1 );
			} else {
				add_action( 'enqueue_block_assets', [ $this, 'enqueue_asset_data' ] );
				add_action( 'admin_print_footer_scripts', [ $this, 'enqueue_asset_data' ], 1 );
			}
		}

		/**
		 * Возвращает данные по ключу или весь реестр.
		 *
		 * @since 2.4.0
		 *
		 * @param string $key Ключ данных. Пустая строка — весь реестр.
		 * @return array<string, mixed>
		 */
		public function get( string $key = '' ): array {
			if ( '' !== $key && $this->exists( $key ) ) {
				return (array) $this->data[ $key ];
			}

			return $this->data;
		}

		/**
		 * Добавляет данные в реестр.
		 *
		 * Если значение — callable, оно будет выполнено позже (lazy), перед выводом данных.
		 * Повторная запись по существующему ключу не выполняется.
		 *
		 * @since 2.4.0
		 *
		 * @param string $key Ключ данных.
		 * @param mixed  $value Значение или callable для ленивой загрузки.
		 *
		 * @example
		 * $registry->add( 'settingsTab', fn(): array => $schema->get_tab() );
		 */
		public function add( string $key, mixed $value ): void {
			if ( $this->exists( $key ) ) {
				return;
			}

			if ( is_callable( $value ) ) {
				$this->lazy_data[ $key ] = $value;

				return;
			}

			$this->data[ $key ] = $value;
		}

		/**
		 * Проверяет наличие ключа в данных.
		 *
		 * @since 2.4.0
		 *
		 * @param string $key Ключ.
		 * @return bool True, если ключ существует.
		 */
		public function exists( string $key ): bool {
			return array_key_exists( $key, $this->data );
		}

		/**
		 * Дописывает в массив по ключу только отсутствующие элементы.
		 *
		 * Если ключа нет, записывает массив целиком.
		 *
		 * @since 2.5.0
		 *
		 * @param string               $key Ключ реестра.
		 * @param array<string, mixed> $value Добавляемые значения.
		 */
		public function merge( string $key, array $value ): void {
			if ( $this->exists( $key ) && is_array( $this->data[ $key ] ) ) {
				foreach ( $value as $item_key => $item_value ) {
					if ( ! array_key_exists( $item_key, $this->data[ $key ] ) ) {
						$this->data[ $key ][ $item_key ] = $item_value;
					}
				}

				return;
			}

			$this->data[ $key ] = $value;
		}

		/**
		 * Возвращает уже записанные данные реестра.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, mixed>
		 */
		public function get_data(): array {
			return $this->data;
		}

		/**
		 * Добавляет настройки блока. Повторный вызов дополняет уже записанные.
		 *
		 * @since 2.5.0
		 *
		 * @param string               $block_id Идентификатор блока.
		 * @param array<string, mixed> $settings Настройки блока.
		 */
		public function add_block_settings( string $block_id, array $settings ): void {
			if ( '' === $block_id || [] === $settings ) {
				return;
			}

			$current = $this->block_settings[ $block_id ] ?? [];

			$this->block_settings[ $block_id ] = array_replace_recursive( $current, $settings );
		}

		/**
		 * Возвращает настройки всех блоков.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, array<string, mixed>>
		 */
		public function get_block_settings(): array {
			return $this->block_settings;
		}

		/**
		 * Регистрирует скрипт `bvi-settings` — пакет `@bvi/settings` из `assets/client/packages/settings`.
		 *
		 * Handle совпадает с тем, который webpack добавляет в зависимости блоков (`index.asset.php`).
		 *
		 * @since 2.4.0
		 */
		public function register_script(): void {
			$this->asset_api->register_script_asset( $this->handle, 'settings' );
		}

		/**
		 * Предзагружает ответ REST и запоминает его для middleware `wp.apiFetch`.
		 *
		 * @since 2.5.0
		 *
		 * @param string $path Путь REST, начинается с `/`.
		 */
		public function hydrate_api_request( string $path ): void {
			if ( isset( $this->preloaded_api_requests[ $path ] ) ) {
				return;
			}

			$this->preloaded_api_requests[ $path ] = $this->hydration->get_rest_api_response_data( $path );
		}

		/**
		 * Кладёт тело предзагруженного REST-ответа в реестр под ключом.
		 *
		 * Если ответ уже есть после `hydrate_api_request()`, повторный запрос не выполняется.
		 *
		 * @since 2.5.0
		 *
		 * @param string $key Ключ в `window.bviSettings`.
		 * @param string $path Путь REST.
		 */
		public function hydrate_data_from_api_request( string $key, string $path ): void {
			$this->add(
				$key,
				function () use ( $path ) {
					if ( isset( $this->preloaded_api_requests[ $path ]['body'] ) ) {
						return $this->preloaded_api_requests[ $path ]['body'];
					}

					$response = $this->hydration->get_rest_api_response_data( $path );

					return $response['body'] ?? [];
				}
			);
		}

		/**
		 * Выводит перед скриптом `bvi-settings` глобалы `{namespace}Settings` и `{namespace}BlockSettings`.
		 *
		 * @since 2.4.0
		 */
		public function enqueue_asset_data(): void {
			if ( ! $this->asset_api->script_is( $this->handle ) ) {
				return;
			}

			$this->initialize_core_data();
			$this->execute_lazy_data();

			$data_settings         = rawurlencode( wp_json_encode( $this->data ) ?: '{}' );
			$data_block_settings   = rawurlencode( wp_json_encode( $this->block_settings ) ?: '{}' );
			$settings_script       = sprintf(
				'var %1$sSettings = JSON.parse( decodeURIComponent( \'%2$s\' ) );',
				Helper::NAMESPACE,
				esc_js( $data_settings )
			);
			$settings_block_script = sprintf(
				'var %1$sBlockSettings = JSON.parse( decodeURIComponent( \'%2$s\' ) );',
				Helper::NAMESPACE,
				esc_js( $data_block_settings )
			);

			$preloaded_api_requests_script = '';

			if ( count( $this->preloaded_api_requests ) > 0 ) {
				$preloaded_api_requests        = rawurlencode( wp_json_encode( $this->preloaded_api_requests ) ?: '{}' );
				$preloaded_api_requests_script = "wp.apiFetch.use( wp.apiFetch.createPreloadingMiddleware( JSON.parse( decodeURIComponent( '" . esc_js( $preloaded_api_requests ) . "' ) ) ) );";
			}

			$this->asset_api->add_inline_script(
				$this->handle,
				$settings_script . "\n" . $settings_block_script . "\n" . $preloaded_api_requests_script,
				'before'
			);
		}

		/**
		 * Добавляет общие данные плагина. Одноимённые ключи берутся из этих данных.
		 *
		 * @since 2.4.0
		 */
		public function initialize_core_data(): void {
			$this->data = array_merge( $this->data, $this->get_core_data() );
		}

		/**
		 * Возвращает общие данные плагина для JS.
		 *
		 * @since 2.4.0
		 *
		 * @return array<string, mixed> Ключи: `namespace`, `restNamespace`, `restUrl`, `adminUrl`, `settingsUrl`, `isActive`, `defaultLinkText`, `wpResetNonce`.
		 */
		protected function get_core_data(): array {
			return [
				'namespace'       => Helper::NAMESPACE,
				'restNamespace'   => Helper::NAMESPACE . '/v1',
				'restUrl'         => get_rest_url(),
				'adminUrl'        => admin_url(),
				'settingsUrl'     => admin_url( 'admin.php?page=' . BVI_MENU_SLUG ),
				'isActive'        => filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN ),
				'defaultLinkText' => Helper::get_default_link_text(),
				'wpResetNonce'    => Helper::get_rest_nonce(),
			];
		}

		/**
		 * Выполняет все ленивые (отложенные) загрузки данных.
		 *
		 * @since 2.4.0
		 */
		protected function execute_lazy_data(): void {
			foreach ( $this->lazy_data as $key => $callback ) {
				$this->data[ $key ] = $callback();
			}
		}
	}
}
