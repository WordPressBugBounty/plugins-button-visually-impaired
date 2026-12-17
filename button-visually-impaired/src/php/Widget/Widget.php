<?php
/**
 * Виджет кнопки включения версии сайта для слабовидящих.
 *
 * @since   1.0.0
 * @package Bvi\Plugin\Widget
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Widget;

use Bvi\Plugin\Blocks\BlockTypes\ButtonBlock;
use Bvi\Plugin\Utils\Helper;
use WP_Widget;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Widget::class ) ) {

	/**
	 * Выводит кнопку включения версии для слабовидящих и форму настройки виджета.
	 *
	 * @since 1.0.0
	 */
	class Widget extends WP_Widget {

		/**
		 * Конструктор.
		 *
		 * @since 1.0.0
		 */
		public function __construct() {
			parent::__construct( 'Bvi_Widget', 'Button visually impaired' );
		}

		/**
		 * Выводит содержимое виджета.
		 *
		 * @since 1.0.0
		 *
		 * @param array $args {
		 *     Аргументы отображения виджета.
		 *
		 *     @type string $before_widget HTML перед виджетом.
		 *     @type string $after_widget  HTML после виджета.
		 *     @type string $before_title  HTML перед заголовком.
		 *     @type string $after_title   HTML после заголовка.
		 * }
		 * @param array $instance {
		 *     Настройки текущего экземпляра виджета.
		 *
		 *     @type string $title        Заголовок виджета.
		 *     @type string $bviLinkText  Текст кнопки. Пустой — текст по умолчанию.
		 *     @type string $bviLinkColor Цвет текста кнопки (hex).
		 *     @type string $bviLinkBg    Цвет фона кнопки (hex).
		 *     @type bool   $bviShowIcon  Показывать ли иконку. По умолчанию true.
		 *     @type bool   $bviShowText  Показывать ли текст. По умолчанию true.
		 * }
		 */
		public function widget( $args, $instance ): void {
			/** Этот фильтр описан в wp-includes/widgets/class-wp-widget-pages.php */
			$title = apply_filters( 'widget_title', $instance['title'] ?? '' );
			$text  = wp_strip_all_tags( (string) ( $instance['bviLinkText'] ?? '' ) );
			$text  = '' !== $text ? $text : Helper::get_default_link_text();

			$show_icon = (bool) ( $instance['bviShowIcon'] ?? true );
			$show_text = ( $instance['bviShowText'] ?? true ) || ! $show_icon;
			$color     = Helper::sanitize_color( $instance['bviLinkColor'] ?? '', Helper::LINK_COLOR );
			$bg        = Helper::sanitize_color( $instance['bviLinkBg'] ?? '', Helper::LINK_BG );

			echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Разметка задана темой.

			if ( ! empty( $title ) ) {
				echo $args['before_title'] . $title . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Разметка задана темой.
			}

			$style = 'color:' . $color . ';background-color:' . $bg . ';';

			echo '<div class="bvi-widget" style="' . esc_attr( $style ) . '">' . ButtonBlock::get_button( $show_text ? $text : '', $text, $show_icon ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Цвета экранируются здесь, кнопка — в ButtonBlock::get_button().

			echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Разметка задана темой.
		}

		/**
		 * Сохраняет настройки экземпляра виджета.
		 *
		 * @since 1.0.0
		 *
		 * @param array $new_instance {
		 *     Новые настройки экземпляра из формы виджета.
		 *
		 *     @type string $title        Заголовок виджета.
		 *     @type string $bviLinkText  Текст кнопки.
		 *     @type string $bviLinkColor Цвет текста кнопки (hex).
		 *     @type string $bviLinkBg    Цвет фона кнопки (hex).
		 *     @type bool   $bviShowIcon  Показывать ли иконку.
		 *     @type bool   $bviShowText  Показывать ли текст.
		 * }
		 * @param array $old_instance Предыдущие настройки экземпляра.
		 * @return array Настройки экземпляра для сохранения.
		 */
		public function update( $new_instance, $old_instance ): array {
			$show_icon = ! empty( $new_instance['bviShowIcon'] );
			$show_text = ! empty( $new_instance['bviShowText'] ) || ! $show_icon;

			return [
				'title'        => sanitize_text_field( (string) ( $new_instance['title'] ?? '' ) ),
				'bviLinkText'  => sanitize_text_field( (string) ( $new_instance['bviLinkText'] ?? '' ) ),
				'bviLinkColor' => Helper::sanitize_color( $new_instance['bviLinkColor'] ?? '', Helper::LINK_COLOR ),
				'bviLinkBg'    => Helper::sanitize_color( $new_instance['bviLinkBg'] ?? '', Helper::LINK_BG ),
				'bviShowIcon'  => $show_icon,
				'bviShowText'  => $show_text,
			];
		}

		/**
		 * Выводит форму настроек виджета.
		 *
		 * @since 1.0.0
		 *
		 * @param array $instance {
		 *     Текущие настройки экземпляра виджета.
		 *
		 *     @type string $title        Заголовок виджета.
		 *     @type string $bviLinkText  Текст кнопки.
		 *     @type string $bviLinkColor Цвет текста кнопки (hex).
		 *     @type string $bviLinkBg    Цвет фона кнопки (hex).
		 *     @type bool   $bviShowIcon  Показывать ли иконку. По умолчанию true.
		 *     @type bool   $bviShowText  Показывать ли текст. По умолчанию true.
		 * }
		 */
		public function form( $instance ): void {
			$title = (string) ( $instance['title'] ?? '' );
			$text  = (string) ( $instance['bviLinkText'] ?? '' );
			$color = Helper::sanitize_color( $instance['bviLinkColor'] ?? '', Helper::LINK_COLOR );
			$bg    = Helper::sanitize_color( $instance['bviLinkBg'] ?? '', Helper::LINK_BG );

			$show_icon = (bool) ( $instance['bviShowIcon'] ?? true );
			$show_text = $instance['bviShowText'] ?? true;

			?>
			<p>
				<input class="checkbox" type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'bviShowIcon' ) ); ?>"
					name="<?php echo esc_attr( $this->get_field_name( 'bviShowIcon' ) ); ?>" value="1" <?php checked( $show_icon ); ?>>
				<label for="<?php echo esc_attr( $this->get_field_id( 'bviShowIcon' ) ); ?>"><?php esc_html_e( 'Показывать иконку', 'button-visually-impaired' ); ?></label>
				<br>
				<input class="checkbox" type="checkbox" id="<?php echo esc_attr( $this->get_field_id( 'bviShowText' ) ); ?>"
					name="<?php echo esc_attr( $this->get_field_name( 'bviShowText' ) ); ?>" value="1" <?php checked( $show_text ); ?>>
				<label for="<?php echo esc_attr( $this->get_field_id( 'bviShowText' ) ); ?>"><?php esc_html_e( 'Показывать текст', 'button-visually-impaired' ); ?></label>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Заголовок:', 'button-visually-impaired' ); ?></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
					name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
					value="<?php echo esc_attr( $title ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'bviLinkText' ) ); ?>"><?php esc_html_e( 'Текст кнопки:', 'button-visually-impaired' ); ?></label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'bviLinkText' ) ); ?>"
					name="<?php echo esc_attr( $this->get_field_name( 'bviLinkText' ) ); ?>" type="text"
					value="<?php echo esc_attr( $text ); ?>"
					placeholder="<?php echo esc_attr( Helper::get_default_link_text() ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'bviLinkColor' ) ); ?>"><?php esc_html_e( 'Цвет текста:', 'button-visually-impaired' ); ?></label>
				<input id="<?php echo esc_attr( $this->get_field_id( 'bviLinkColor' ) ); ?>"
					name="<?php echo esc_attr( $this->get_field_name( 'bviLinkColor' ) ); ?>" type="color"
					value="<?php echo esc_attr( $color ); ?>">
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'bviLinkBg' ) ); ?>"><?php esc_html_e( 'Цвет фона:', 'button-visually-impaired' ); ?></label>
				<input id="<?php echo esc_attr( $this->get_field_id( 'bviLinkBg' ) ); ?>"
					name="<?php echo esc_attr( $this->get_field_name( 'bviLinkBg' ) ); ?>" type="color"
					value="<?php echo esc_attr( $bg ); ?>">
			</p>
			<?php
		}
	}
}
