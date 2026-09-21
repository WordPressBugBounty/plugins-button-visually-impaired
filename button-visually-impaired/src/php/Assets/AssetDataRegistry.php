<?php
/**
 * Реестр данных ассетов (AssetDataRegistry) — гидрация данных из PHP в JavaScript.
 *
 * Урезанная версия по мотивам Strt\Plugin\Assets\AssetDataRegistry — без предзагрузки REST API,
 * настроек блоков и WooCommerce. Данные попадают в глобальную переменную `bviSettings`,
 * а читаются в JS через модуль `@bvi/settings` (`getSetting()`), см. `src/js/settings`.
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
	 * Реестр данных ассетов.
	 *
	 * Позволяет регистрировать данные (в том числе лениво, через callable) и передаёт их в редактор блоков.
	 *
	 * @since 2.4.0
	 */
	class AssetDataRegistry implements HookInterface {

		/**
		 * Имя глобальной JS-переменной с данными.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private const GLOBAL_NAME = 'bviSettings';

		/**
		 * Handle скрипта `@bvi/settings` (без префикса, префикс добавляет AssetApi).
		 *
		 * @since 2.4.0
		 * @var string
		 */
		private const HANDLE = 'settings';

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
		 * Экземпляр AssetApi (регистрация скриптов и inline-скриптов).
		 *
		 * @since 2.4.0
		 * @var AssetApi
		 */
		protected AssetApi $asset_api;

		/**
		 * Конструктор.
		 *
		 * @since 2.4.0
		 *
		 * @param AssetApi $asset_api Экземпляр AssetApi.
		 */
		public function __construct( AssetApi $asset_api ) {
			$this->asset_api = $asset_api;
		}

		/**
		 * Регистрирует WordPress-хуки.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function init(): void {
			add_action( 'init', [ $this, 'register_script' ], 1 );
			add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue_asset_data' ], 20 );
		}

		/**
		 * Возвращает данные по ключу или весь реестр.
		 *
		 * @since 2.4.0
		 *
		 * @param string $key Необязательно. Ключ данных. Пустая строка — весь реестр. По умолчанию пустая строка.
		 *
		 * @return mixed Значение по ключу (null, если ключа нет) или массив всех данных.
		 */
		public function get( string $key = '' ): mixed {
			if ( '' === $key ) {
				return $this->data;
			}

			return $this->data[ $key ] ?? null;
		}

		/**
		 * Добавляет данные в реестр.
		 *
		 * Если значение — callable, оно будет выполнено позже (lazy), перед выводом данных.
		 * Повторная запись по существующему ключу не выполняется.
		 *
		 * @since 2.4.0
		 *
		 * @param string $key   Ключ данных.
		 * @param mixed  $value Значение или callable для ленивой загрузки.
		 *
		 * @return void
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
		 *
		 * @return bool True, если ключ существует.
		 */
		public function exists( string $key ): bool {
			return array_key_exists( $key, $this->data ) || array_key_exists( $key, $this->lazy_data );
		}

		/**
		 * Регистрирует скрипт `bvi-settings` — модуль `@bvi/settings`, собранный в assets/js/settings.
		 *
		 * Handle совпадает с тем, который webpack добавляет в зависимости блоков (`index.asset.php`).
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function register_script(): void {
			$this->asset_api->register_script( self::HANDLE, 'settings/index' );
		}

		/**
		 * Выводит данные реестра перед скриптом `bvi-settings` (глобальная переменная `bviSettings`).
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function enqueue_asset_data(): void {
			$this->initialize_core_data();
			$this->execute_lazy_data();

			$script = sprintf(
				'var %1$s = JSON.parse( decodeURIComponent( \'%2$s\' ) );',
				self::GLOBAL_NAME,
				esc_js( rawurlencode( (string) wp_json_encode( $this->data ) ) )
			);

			$this->asset_api->add_inline_script( self::HANDLE, $script, 'before' );
		}

		/**
		 * Добавляет в реестр общие данные плагина, не перезаписывая уже добавленные.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function initialize_core_data(): void {
			$this->data = array_merge( $this->get_core_data(), $this->data );
		}

		/**
		 * Возвращает общие данные плагина для JS.
		 *
		 * @since 2.4.0
		 *
		 * @return array<string, mixed> Ключи: `namespace`, `adminUrl`, `settingsUrl`, `isActive`, `defaultLinkText`.
		 */
		protected function get_core_data(): array {
			return [
				'namespace'       => Helper::get_slug(),
				'adminUrl'        => admin_url(),
				'settingsUrl'     => admin_url( 'admin.php?page=' . BVI_MENU_SLUG ),
				'isActive'        => filter_var( bvi_get_option( 'active' ), FILTER_VALIDATE_BOOLEAN ),
				'defaultLinkText' => Helper::get_default_link_text(),
			];
		}

		/**
		 * Выполняет все ленивые (отложенные) загрузки данных.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function execute_lazy_data(): void {
			foreach ( $this->lazy_data as $key => $callback ) {
				$this->data[ $key ] = $callback();
			}

			$this->lazy_data = [];
		}
	}
}
