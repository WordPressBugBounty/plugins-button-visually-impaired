<?php
/**
 * Базовая вкладка страницы настроек.
 *
 * Регистрирует себя в списке вкладок. Панель вкладок на странице не выводится, пока вкладка одна.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Admin\Tabs
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Admin\Tabs;

use Bvi\Plugin\Utils\Helper;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( AbstractSettingsTab::class ) ) {

	/**
	 * Добавляет вкладку в фильтры `bvi_settings_tabs_array` и `bvi_settings_tab_default`.
	 *
	 * @since 2.5.0
	 */
	abstract class AbstractSettingsTab {

		/**
		 * Идентификатор вкладки.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		protected string $id = '';

		/**
		 * Подпись вкладки.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		protected string $label = '';

		/**
		 * Эта вкладка открывается, если в адресе нет `tab`.
		 *
		 * @since 2.5.0
		 * @var bool
		 */
		protected bool $default_tab = false;

		/**
		 * Имя опции WordPress, в которой хранятся поля вкладки.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		protected string $option_name = '';

		/**
		 * Группа опции для страницы настроек.
		 *
		 * @since 2.5.0
		 * @var string
		 */
		protected string $option_group = '';

		/**
		 * Подписывает вкладку на фильтры в админке и в REST настроек.
		 *
		 * @since 2.5.0
		 */
		public function __construct() {
			if ( ! is_admin() && ! Helper::is_settings_rest_request() ) {
				return;
			}

			add_filter( 'bvi_settings_tabs_array', [ $this, 'add_settings_page' ] );
			add_filter( 'bvi_settings_tab_default', [ $this, 'default_tab' ] );
			add_filter( 'bvi_settings', [ $this, 'add_setting' ] );

			if ( '' !== $this->option_name ) {
				add_filter( 'bvi_settings_validate_' . $this->option_name, [ $this, 'validate_input' ] );
			}
		}

		/**
		 * Добавляет вкладку в список `slug => подпись`.
		 *
		 * @since 2.5.0
		 *
		 * @param array<string, string> $pages Уже зарегистрированные вкладки.
		 * @return array<string, string>
		 */
		public function add_settings_page( array $pages ): array {
			if ( '' !== $this->id && '' !== $this->label && '' !== $this->option_name ) {
				$pages[ $this->id ] = $this->label;
			}

			return $pages;
		}

		/**
		 * Возвращает вкладку по умолчанию, если её ещё не задали.
		 *
		 * @since 2.5.0
		 *
		 * @param string $current_default Текущий идентификатор.
		 * @return string Ранее выбранная вкладка или идентификатор вкладки по умолчанию.
		 */
		public function default_tab( string $current_default = '' ): string {
			if ( '' === $current_default && $this->default_tab && '' !== $this->id ) {
				return $this->id;
			}

			return $current_default;
		}

		/**
		 * Добавляет секции вкладки в общий список настроек.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, array<string, mixed>> $settings Уже собранные секции.
		 * @return array<int, array<string, mixed>>
		 */
		public function add_setting( array $settings ): array {
			if ( '' === $this->option_name ) {
				return $settings;
			}

			foreach ( $this->get_sections() as $index => $section ) {
				$section_id = isset( $section['id'] ) ? (string) $section['id'] : '';

				if ( '' === $section_id ) {
					continue;
				}

				$settings[] = [
					'tab_id'       => $this->id,
					'option_group' => $this->option_group,
					'option_name'  => $this->option_name,
					'option_label' => $this->label,
					'order'        => isset( $section['order'] ) ? (int) $section['order'] : $index,
					'section'      => [
						'id'          => $section_id,
						'title'       => (string) ( $section['title'] ?? '' ),
						'description' => (string) ( $section['description'] ?? '' ),
					],
					'fields'       => isset( $section['fields'] ) && is_array( $section['fields'] ) ? $section['fields'] : [],
				];
			}

			return $settings;
		}

		/**
		 * Возвращает секции и поля вкладки.
		 *
		 * @since 2.5.0
		 *
		 * @return array<int, array<string, mixed>>
		 */
		abstract protected function get_sections(): array;

		/**
		 * Дополнительно проверяет очищенные значения опции.
		 *
		 * Переопределяйте во вкладке и вызывайте `add_settings_error()`, если значение нужно отклонить.
		 *
		 * @since 2.5.0
		 *
		 * @param array<string, mixed> $input Очищенные значения.
		 * @return array<string, mixed>
		 */
		public function validate_input( array $input ): array {
			return $input;
		}
	}
}
