<?php
/**
 * Схема и сохранение настроек BVI для React-страницы.
 *
 * Поля задаёт вкладка `PanelSettingsTab`. Здесь схема только читается и сохраняется.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Services\Settings
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Services\Settings;

use WP_Error;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( SettingsSchema::class ) ) {

	/**
	 * Собирает вкладку из фильтра `bvi_settings` и сохраняет её значения.
	 *
	 * Сохраняются только ключи полей схемы. Сообщения валидатора (`add_settings_error()`
	 * в фильтре `bvi_settings_validate_{option_name}`) возвращаются как уведомления.
	 *
	 * @since 2.4.0
	 */
	class SettingsSchema {

		/**
		 * Идентификатор вкладки в REST и в разметке страницы.
		 *
		 * @since 2.4.0
		 * @var string
		 */
		public const string TAB_ID = 'panel';

		/**
		 * Теги, допустимые в описаниях полей и секций.
		 *
		 * @since 2.5.0
		 * @var array<string, array<string, array<string, true>>>
		 */
		private const array DESCRIPTION_TAGS = [
			'a'      => [
				'href'   => [],
				'target' => [],
				'rel'    => [],
			],
			'b'      => [],
			'strong' => [],
			'em'     => [],
			'br'     => [],
			'code'   => [],
		];

		/**
		 * Возвращает список вкладок настроек.
		 *
		 * @since 2.5.0
		 *
		 * @return array<int, array{id: string, label: string}>
		 */
		public function get_tabs(): array {
			$tabs = [];

			foreach ( $this->get_registered_tabs() as $id => $label ) {
				$tabs[] = [
					'id'    => $id,
					'label' => $label,
				];
			}

			return $tabs;
		}

		/**
		 * Возвращает схему вкладки и текущие значения опции.
		 *
		 * @since 2.4.0
		 *
		 * @param string $tab_id Идентификатор вкладки. Пустая строка — вкладка по умолчанию.
		 * @return array{id: string, label: string, sections: array<int, array<string, mixed>>, values: array<string, string>}|WP_Error
		 *
		 * @example
		 * $tab = $schema->get_tab( 'panel' );
		 */
		public function get_tab( string $tab_id = '' ): array|WP_Error {
			$tab_id   = $this->resolve_tab_id( $tab_id );
			$sections = $this->get_tab_sections( $tab_id );

			if ( [] === $sections ) {
				return $this->tab_not_found();
			}

			$values = [];

			foreach ( $this->group_sections_by_option( $sections ) as $option_sections ) {
				$values = array_merge( $values, $this->get_values( $option_sections ) );
			}

			return [
				'id'       => $tab_id,
				'label'    => (string) ( $sections[0]['option_label'] ?? '' ),
				'sections' => array_map( [ $this, 'normalize_section' ], $sections ),
				'values'   => $values,
			];
		}

		/**
		 * Возвращает вкладки, зарегистрированные классами из `Admin/Tabs`.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, string> Идентификатор => подпись.
		 */
		public function get_registered_tabs(): array {
			$tabs = [];

			foreach ( (array) apply_filters( 'bvi_settings_tabs_array', [] ) as $id => $label ) {
				$id = sanitize_key( (string) $id );

				if ( '' === $id ) {
					continue;
				}

				$tabs[ $id ] = (string) $label;
			}

			if ( ! isset( $tabs[ self::TAB_ID ] ) ) {
				$tabs[ self::TAB_ID ] = __( 'Настройки', 'button-visually-impaired' );
			}

			return $tabs;
		}

		/**
		 * Возвращает идентификатор вкладки: запрошенный, иначе вкладка по умолчанию.
		 *
		 * @since 2.5.0
		 *
		 * @param string $tab_id Идентификатор из адреса или REST.
		 * @return string Очищенный идентификатор вкладки или вкладка по умолчанию.
		 */
		public function resolve_tab_id( string $tab_id ): string {
			$tab_id = sanitize_key( $tab_id );

			if ( '' !== $tab_id ) {
				return $tab_id;
			}

			$default = sanitize_key( (string) apply_filters( 'bvi_settings_tab_default', self::TAB_ID ) );

			return '' !== $default ? $default : self::TAB_ID;
		}

		/**
		 * Сохраняет значения вкладки через её валидатор.
		 *
		 * Принимаются только ключи полей из схемы вкладки. Сообщения валидатора (`add_settings_error()`)
		 * возвращаются как уведомления.
		 *
		 * @since 2.4.0
		 *
		 * @param string               $tab_id Идентификатор вкладки.
		 * @param array<string, mixed> $values Значения полей.
		 * @return array{values: array<string, string>, notices: array<int, array{type: string, message: string}>}|WP_Error
		 */
		public function save( string $tab_id, array $values ): array|WP_Error {
			$sections = $this->get_tab_sections( $this->resolve_tab_id( $tab_id ) );

			if ( [] === $sections ) {
				return $this->tab_not_found();
			}

			require_once ABSPATH . 'wp-admin/includes/template.php';

			$saved_values = [];
			$notices      = [];

			foreach ( $this->group_sections_by_option( $sections ) as $option_name => $option_sections ) {
				$result = $this->save_option( $option_name, $option_sections, $values );

				if ( is_wp_error( $result ) ) {
					return $result;
				}

				$saved_values = array_merge( $saved_values, $result['values'] );
				$notices      = array_merge( $notices, $result['notices'] );
			}

			$has_success = false;

			foreach ( $notices as $notice ) {
				if ( 'success' === $notice['type'] ) {
					$has_success = true;
					break;
				}
			}

			if ( ! $has_success ) {
				array_unshift(
					$notices,
					[
						'type'    => 'success',
						'message' => __( 'Настройки сохранены.', 'button-visually-impaired' ),
					]
				);
			}

			return [
				'values'  => $saved_values,
				'notices' => $notices,
			];
		}

		/**
		 * Сохраняет одну опцию вкладки.
		 *
		 * @since 2.5.0
		 *
		 * @param string                           $option_name Имя опции.
		 * @param array<int, array<string, mixed>> $sections Секции этой опции.
		 * @param array<string, mixed>             $values Значения из запроса.
		 * @return array{values: array<string, string>, notices: array<int, array{type: string, message: string}>}|WP_Error
		 */
		private function save_option( string $option_name, array $sections, array $values ): array|WP_Error {
			$field_ids    = $this->get_field_ids( $sections );
			$input        = array_intersect_key( $values, array_flip( $field_ids ) );
			$stored       = bvi_get_option();
			$stored_array = is_array( $stored ) ? $stored : [];
			$input        = array_merge( array_intersect_key( $stored_array, array_flip( $field_ids ) ), $input );

			$notice_offset = count( $GLOBALS['wp_settings_errors'] ?? [] );

			$clean = $this->sanitize( $input, $sections );

			/**
			 * Фильтрует очищенные значения опции перед записью.
			 *
			 * Колбэк может вызвать `add_settings_error()`. Ошибки отменяют запись и возвращаются с кодом 422.
			 *
			 * @since 2.5.0
			 *
			 * @param array<string, string> $clean Очищенные значения.
			 */
			$clean = apply_filters( 'bvi_settings_validate_' . $option_name, $clean );

			if ( ! is_array( $clean ) ) {
				return new WP_Error( 'bvi_settings_invalid_value', __( 'Не удалось обработать настройки.', 'button-visually-impaired' ), [ 'status' => 500 ] );
			}

			$notices = $this->collect_notices( array_slice( $GLOBALS['wp_settings_errors'] ?? [], $notice_offset ) );
			$errors  = array_values(
				array_filter(
					$notices,
					static fn( array $notice ): bool => 'error' === $notice['type']
				)
			);

			if ( [] !== $errors ) {
				return new WP_Error(
					'bvi_settings_validation_failed',
					implode( ' ', array_column( $errors, 'message' ) ),
					[
						'status'  => 422,
						'notices' => $errors,
					]
				);
			}

			$clean = $this->merge_with_stored( $clean, $stored_array, $field_ids );
			$clean = array_intersect_key( $clean, bvi_default_options() );

			if ( ! $this->persist( $clean ) ) {
				return new WP_Error( 'bvi_settings_save_failed', __( 'Не удалось сохранить настройки.', 'button-visually-impaired' ), [ 'status' => 500 ] );
			}

			return [
				'values'  => $this->get_values( $sections ),
				'notices' => $notices,
			];
		}

		/**
		 * Возвращает настройки к значениям по умолчанию, не меняя «Плагин активен».
		 *
		 * @since 2.4.0
		 *
		 * @return array{values: array<string, string>, notices: array<int, array{type: string, message: string}>}|WP_Error
		 */
		public function reset(): array|WP_Error {
			$defaults           = bvi_default_options();
			$defaults['active'] = (string) bvi_get_option( 'active' );

			if ( ! $this->persist( $defaults ) ) {
				return new WP_Error( 'bvi_settings_reset_failed', __( 'Не удалось сбросить настройки.', 'button-visually-impaired' ), [ 'status' => 500 ] );
			}

			return [
				'values'  => $this->get_values( $this->get_tab_sections( self::TAB_ID ) ),
				'notices' => [
					[
						'type'    => 'success',
						'message' => __( 'Настройки сброшены к значениям по умолчанию.', 'button-visually-impaired' ),
					],
				],
			];
		}

		/**
		 * Очищает значения полей. Неизвестные ключи и чужие варианты select/radio не записываются.
		 *
		 * @since 2.4.0
		 *
		 * @param array<string, mixed>             $input Присланные значения.
		 * @param array<int, array<string, mixed>> $sections Секции опции. Пустой список — секции вкладки `panel`.
		 * @return array<string, string>
		 */
		public function sanitize( array $input, array $sections = [] ): array {
			if ( [] === $sections ) {
				$sections = $this->get_tab_sections( self::TAB_ID );
			}

			$option = bvi_get_option();
			$fields = [];

			foreach ( $this->collect_fields( $sections ) as $field ) {
				$field_id = $this->field_storage_key( $field );

				if ( '' === $field_id ) {
					continue;
				}

				$fields[ $field_id ] = $field;
			}

			foreach ( $fields as $id => $field ) {
				if ( ! array_key_exists( $id, $input ) ) {
					continue;
				}

				$value = sanitize_text_field( (string) $input[ $id ] );

				if ( isset( $field['choices'] ) && is_array( $field['choices'] ) ) {
					$allowed = array_column( $this->normalize_choices( $field['choices'] ), 'value' );

					if ( [] !== $allowed && ! in_array( $value, $allowed, true ) ) {
						continue;
					}
				}

				if ( in_array( (string) ( $field['type'] ?? '' ), [ 'checkbox', 'toggle_group' ], true ) && ! in_array( $value, [ 'true', 'false' ], true ) ) {
					continue;
				}

				$option[ $id ] = $value;
			}

			return array_intersect_key( $option, bvi_default_options() );
		}

		/**
		 * Оставляет в записи ключи полей и ключи опции, которые полями не являются.
		 *
		 * @since 2.5.0
		 *
		 * @param array<string, mixed> $clean Результат валидатора.
		 * @param array<string, mixed> $stored Текущая опция.
		 * @param array<int, string>   $field_ids Ключи полей.
		 * @return array<string, mixed>
		 */
		private function merge_with_stored( array $clean, array $stored, array $field_ids ): array {
			foreach ( $field_ids as $field_id ) {
				if ( ! array_key_exists( $field_id, $clean ) && array_key_exists( $field_id, $stored ) ) {
					$clean[ $field_id ] = $stored[ $field_id ];
				}
			}

			$kept = array_diff_key( $stored, array_flip( $field_ids ) );

			return array_merge( $kept, $clean );
		}

		/**
		 * Записывает опцию. Повторная запись того же массива считается успехом.
		 *
		 * @since 2.4.0
		 *
		 * @param array<string, string> $option Полный массив опции.
		 * @return bool Значение сохранено или уже совпадает с записанным.
		 */
		private function persist( array $option ): bool {
			$stored = get_option( BVI_OPTION_NAME );

			if ( is_array( $stored ) && $stored === $option ) {
				return true;
			}

			return bvi_update_option( $option );
		}

		/**
		 * Возвращает текущие значения полей строками.
		 *
		 * @since 2.4.0
		 *
		 * @param array<int, array<string, mixed>> $sections Секции схемы.
		 * @return array<string, string>
		 */
		private function get_values( array $sections ): array {
			$defaults = bvi_default_options();
			$stored   = bvi_get_option();
			$stored   = is_array( $stored ) ? $stored : [];
			$merged   = array_merge( $defaults, $this->get_field_defaults( $sections ), $stored );
			$values   = [];

			foreach ( $this->get_field_ids( $sections ) as $field_id ) {
				$values[ $field_id ] = isset( $merged[ $field_id ] ) ? (string) $merged[ $field_id ] : '';
			}

			return $values;
		}

		/**
		 * Возвращает сырые секции вкладки из фильтра `bvi_settings`.
		 *
		 * @since 2.5.0
		 *
		 * @param string $tab_id Идентификатор вкладки.
		 * @return array<int, array<string, mixed>>
		 */
		private function get_tab_sections( string $tab_id ): array {
			$tab_id   = sanitize_key( $tab_id );
			$settings = (array) apply_filters( 'bvi_settings', [] );
			$sections = [];

			foreach ( $settings as $setting ) {
				if ( ! is_array( $setting ) ) {
					continue;
				}

				$setting_tab_id = sanitize_key( (string) ( $setting['tab_id'] ?? '' ) );
				$option_name    = (string) ( $setting['option_name'] ?? '' );

				if ( $tab_id !== $setting_tab_id || '' === $option_name ) {
					continue;
				}

				$sections[] = $setting;
			}

			usort(
				$sections,
				static function ( array $left, array $right ): int {
					return ( (int) ( $left['order'] ?? 0 ) ) <=> ( (int) ( $right['order'] ?? 0 ) );
				}
			);

			return $sections;
		}

		/**
		 * Группирует секции вкладки по имени опции.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, array<string, mixed>> $sections Секции вкладки.
		 * @return array<string, array<int, array<string, mixed>>>
		 */
		private function group_sections_by_option( array $sections ): array {
			$grouped = [];

			foreach ( $sections as $section ) {
				$option_name = (string) ( $section['option_name'] ?? '' );

				if ( '' === $option_name ) {
					continue;
				}

				$grouped[ $option_name ][] = $section;
			}

			return $grouped;
		}

		/**
		 * Собирает поля секций, включая вложенные поля.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, array<string, mixed>> $sections Секции вкладки.
		 * @return array<int, array<string, mixed>>
		 */
		private function collect_fields( array $sections ): array {
			$fields  = [];
			$collect = static function ( array $items ) use ( &$collect, &$fields ): void {
				foreach ( $items as $field ) {
					if ( ! is_array( $field ) || empty( $field['id'] ) ) {
						continue;
					}

					$fields[] = $field;

					if ( isset( $field['fields'] ) && is_array( $field['fields'] ) ) {
						$collect( $field['fields'] );
					}
				}
			};

			foreach ( $sections as $section ) {
				$collect( (array) ( $section['fields'] ?? [] ) );
			}

			return $fields;
		}

		/**
		 * Возвращает ключ опции, под которым хранится поле.
		 *
		 * @since 2.5.0
		 *
		 * @param array<string, mixed> $field Поле схемы.
		 * @return string Ключ value_key, идентификатор поля или пустая строка.
		 */
		private function field_storage_key( array $field ): string {
			if ( ! empty( $field['value_key'] ) ) {
				return (string) $field['value_key'];
			}

			return (string) ( $field['id'] ?? '' );
		}

		/**
		 * Возвращает ключи полей, которые можно сохранить.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, array<string, mixed>> $sections Секции вкладки.
		 * @return array<int, string>
		 */
		private function get_field_ids( array $sections ): array {
			$ids = [];

			foreach ( $this->collect_fields( $sections ) as $field ) {
				if ( ! empty( $field['readonly'] ) || 'readonly_text' === (string) ( $field['type'] ?? '' ) ) {
					continue;
				}

				$field_id = $this->field_storage_key( $field );

				if ( '' === $field_id || in_array( $field_id, $ids, true ) ) {
					continue;
				}

				$ids[] = $field_id;
			}

			return $ids;
		}

		/**
		 * Возвращает значения по умолчанию, заданные прямо в полях.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, array<string, mixed>> $sections Секции вкладки.
		 * @return array<string, mixed>
		 */
		private function get_field_defaults( array $sections ): array {
			$defaults = [];

			foreach ( $this->collect_fields( $sections ) as $field ) {
				if ( ! array_key_exists( 'default', $field ) ) {
					continue;
				}

				$field_id = $this->field_storage_key( $field );

				if ( '' === $field_id ) {
					continue;
				}

				$defaults[ $field_id ] = $field['default'];
			}

			return $defaults;
		}

		/**
		 * Приводит секцию к виду схемы для React.
		 *
		 * @since 2.5.0
		 *
		 * @param array<string, mixed> $setting Секция из фильтра `bvi_settings`.
		 * @return array<string, mixed>
		 */
		private function normalize_section( array $setting ): array {
			$section = isset( $setting['section'] ) && is_array( $setting['section'] ) ? $setting['section'] : [];

			return [
				'id'          => (string) ( $section['id'] ?? '' ),
				'title'       => (string) ( $section['title'] ?? '' ),
				'description' => wp_kses( (string) ( $section['description'] ?? '' ), self::DESCRIPTION_TAGS ),
				'fields'      => $this->normalize_fields( (array) ( $setting['fields'] ?? [] ) ),
			];
		}

		/**
		 * Приводит поля к виду схемы для React.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int, mixed> $fields Поля из конфига вкладки.
		 * @return array<int, array<string, mixed>>
		 */
		private function normalize_fields( array $fields ): array {
			$normalized = [];

			foreach ( $fields as $field ) {
				if ( ! is_array( $field ) || empty( $field['id'] ) ) {
					continue;
				}

				$item = [
					'id'      => (string) $field['id'],
					'type'    => (string) ( $field['type'] ?? 'text' ),
					'title'   => (string) ( $field['title'] ?? '' ),
					'label'   => (string) ( $field['label'] ?? '' ),
					'desc'    => wp_kses( (string) ( $field['desc'] ?? '' ), self::DESCRIPTION_TAGS ),
					'default' => $field['default'] ?? null,
				];

				if ( isset( $field['choices'] ) && is_array( $field['choices'] ) ) {
					$item['choices'] = $this->normalize_choices( $field['choices'] );
				}

				if ( isset( $field['fields'] ) && is_array( $field['fields'] ) ) {
					$item['fields'] = $this->normalize_fields( $field['fields'] );
				}

				if ( ! empty( $field['readonly'] ) ) {
					$item['readonly'] = true;
				}

				if ( ! empty( $field['value_key'] ) ) {
					$item['value_key'] = (string) $field['value_key'];
				}

				if ( isset( $field['link']['url'] ) ) {
					$item['link'] = [
						'text'        => (string) ( $field['link']['text'] ?? $field['link']['url'] ),
						'url'         => esc_url_raw( (string) $field['link']['url'] ),
						'is_external' => ! empty( $field['link']['target'] ),
					];
				}

				$normalized[] = $item;
			}

			return $normalized;
		}

		/**
		 * Приводит варианты выбора к списку `{value, label}`.
		 *
		 * @since 2.5.0
		 *
		 * @param array<int|string, mixed> $choices Варианты выбора.
		 * @return array<int, array{value: string, label: string}>
		 */
		private function normalize_choices( array $choices ): array {
			$list    = [];
			$is_list = array_is_list( $choices );

			foreach ( $choices as $value => $label ) {
				if ( $is_list && is_array( $label ) && isset( $label['value'] ) ) {
					$list[] = [
						'value' => (string) $label['value'],
						'label' => (string) ( $label['label'] ?? $label['value'] ),
					];
					continue;
				}

				if ( is_array( $label ) ) {
					$label = (string) ( $label['label'] ?? $label['title'] ?? $label['name'] ?? '' );
				}

				if ( ! is_scalar( $label ) || '' === (string) $label ) {
					continue;
				}

				$list[] = [
					'value' => (string) $value,
					'label' => (string) $label,
				];
			}

			return $list;
		}

		/**
		 * Собирает сообщения текущей проверки, сохраняя уведомления других плагинов.
		 *
		 * @since 2.5.0
		 *
		 * @param array $settings_errors Сообщения текущего запуска валидатора.
		 * @return array<int, array{type: string, message: string, setting: string, code: string}>
		 */
		private function collect_notices( array $settings_errors ): array {
			$notices = [];

			foreach ( $settings_errors as $error ) {
				$type = (string) ( $error['type'] ?? 'error' );

				if ( 'updated' === $type || 'saved' === $type || 'success' === $type ) {
					$type = 'success';
				} elseif ( ! in_array( $type, [ 'error', 'warning', 'info' ], true ) ) {
					$type = 'info';
				}

				$notices[] = [
					'type'    => $type,
					'message' => wp_strip_all_tags( (string) ( $error['message'] ?? '' ) ),
					'setting' => sanitize_key( (string) ( $error['setting'] ?? '' ) ),
					'code'    => sanitize_key( (string) ( $error['code'] ?? '' ) ),
				];
			}

			return $notices;
		}

		/**
		 * Возвращает ошибку «вкладка не найдена».
		 *
		 * @since 2.5.0
		 *
		 * @return WP_Error
		 */
		private function tab_not_found(): WP_Error {
			return new WP_Error( 'bvi_settings_tab_not_found', __( 'Вкладка настроек не найдена.', 'button-visually-impaired' ), [ 'status' => 404 ] );
		}
	}
}
