<?php
/**
 * Класс Fields для рендера полей настроек в админке
 *
 * Урезанная версия по мотивам Strt\Plugin\Utils\Fields — поддерживает только
 * типы, которые реально использует BVI: text, select, radio, color.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Utils
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Utils;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Fields::class ) ) {

	/**
	 * Класс Fields.
	 *
	 * @since 2.4.0
	 */
	class Fields {

		/**
		 * ID для label_for (используется как id поля).
		 *
		 * @since 2.4.0
		 * @var string
		 */
		protected string $label_for;

		/**
		 * Конфиг поля (нормализованный объект).
		 *
		 * @since 2.4.0
		 * @var object
		 */
		protected object $field;

		/**
		 * Текущее значение поля.
		 *
		 * @since 2.4.0
		 * @var mixed
		 */
		protected mixed $value = '';

		/**
		 * Значения по умолчанию для конфига поля.
		 *
		 * @since 2.4.0
		 * @var array<string, mixed>
		 */
		private array $field_defaults = [
			'id'          => '',
			'title'       => '',
			'desc'        => '',
			'default'     => null,
			'type'        => 'text',
			'placeholder' => '',
			'choices'     => [],
			'class'       => 'regular-text',
		];

		/**
		 * Конструктор. Если переданы field и label_for — сразу рендерит поле.
		 *
		 * @since 2.4.0
		 *
		 * @param array $args Аргументы: field (array), label_for (string).
		 */
		public function __construct( array $args = [] ) {
			if ( ! empty( $args['field'] ) && is_array( $args['field'] ) ) {
				$this->field = (object) wp_parse_args( $args['field'], $this->field_defaults );
			}

			if ( ! empty( $args['label_for'] ) && is_string( $args['label_for'] ) ) {
				$this->label_for = $args['label_for'];
			}

			if ( isset( $this->field ) && ! empty( $this->field->id ) ) {
				$this->value = bvi_get_option( (string) $this->field->id, $this->field->default );
			}

			if ( isset( $this->field, $this->label_for ) ) {
				$this->display_field();
			}
		}

		/**
		 * Рендерит поле согласно типу и выводит описание.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function display_field(): void {
			switch ( (string) $this->field->type ) {
				case 'select':
					$this->field_select();
					break;

				case 'radio':
					$this->field_radio();
					break;

				case 'color':
					$this->field_color();
					break;

				case 'text':
				default:
					$this->field_default();
					break;
			}

			$this->description();
		}

		/**
		 * Рендер select.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function field_select(): void {
			printf(
				'<select name="%1$s" id="%2$s" class="%3$s">',
				esc_attr( $this->generate_field_name() ),
				esc_attr( $this->generate_field_id() ),
				esc_attr( (string) $this->field->class )
			);

			foreach ( (array) $this->field->choices as $key => $label ) {
				printf(
					'<option value="%1$s" %2$s>%3$s</option>',
					esc_attr( (string) $key ),
					selected( (string) $this->value, (string) $key, false ),
					esc_html( (string) $label )
				);
			}

			echo '</select>';
		}

		/**
		 * Рендер radio.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function field_radio(): void {
			if ( empty( $this->field->choices ) ) {
				return;
			}

			echo '<fieldset><ul>';

			foreach ( (array) $this->field->choices as $key => $label ) {
				printf(
					'<li><label><input type="radio" name="%1$s" value="%2$s" id="%3$s" %4$s />%5$s</label></li>',
					esc_attr( $this->generate_field_name() ),
					esc_attr( (string) $key ),
					esc_attr( $this->generate_field_id() . '-' . $key ),
					checked( (string) $key, (string) $this->value, false ),
					esc_html( (string) $label )
				);
			}

			echo '</ul></fieldset>';
		}

		/**
		 * Рендер color.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function field_color(): void {
			printf(
				'<input type="color" name="%1$s" value="%2$s" id="%3$s" class="%4$s" />',
				esc_attr( $this->generate_field_name() ),
				esc_attr( (string) $this->value ),
				esc_attr( $this->generate_field_id() ),
				esc_attr( (string) $this->field->class )
			);
		}

		/**
		 * Рендер text (и по умолчанию для прочих простых типов).
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function field_default(): void {
			printf(
				'<input type="%1$s" name="%2$s" id="%3$s" value="%4$s" class="%5$s" placeholder="%6$s" />',
				esc_attr( (string) $this->field->type ),
				esc_attr( $this->generate_field_name() ),
				esc_attr( $this->generate_field_id() ),
				esc_attr( (string) $this->value ),
				esc_attr( (string) $this->field->class ),
				esc_attr( (string) $this->field->placeholder )
			);
		}

		/**
		 * Выводит описание под полем (если задано).
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		protected function description(): void {
			if ( empty( $this->field->desc ) ) {
				return;
			}

			echo '<p class="description">' . wp_kses(
					(string) $this->field->desc,
					[
						'a'      => [ 'href' => [], 'target' => [], 'rel' => [] ],
						'b'      => [],
						'strong' => [],
						'em'     => [],
						'br'     => [],
						'code'   => [],
					]
				) . '</p>';
		}

		/**
		 * Формирует имя поля вида bvi-option[id].
		 *
		 * @since 2.4.0
		 *
		 * @return string
		 */
		protected function generate_field_name(): string {
			return sprintf( '%s[%s]', BVI_OPTION_NAME, (string) $this->field->id );
		}

		/**
		 * Возвращает HTML id поля (берётся из label_for).
		 *
		 * @since 2.4.0
		 *
		 * @return string
		 */
		protected function generate_field_id(): string {
			return $this->label_for;
		}
	}
}
