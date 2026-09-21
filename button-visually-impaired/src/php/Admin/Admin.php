<?php
/**
 * Admin class.
 *
 * Страница настроек плагина в админке WordPress (Settings API).
 *
 * @since   1.0.0
 * @package Bvi\Plugin\Admin
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Admin;

use Bvi\Plugin\Utils\Fields;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( Admin::class ) ) {

	/**
	 * Класс Admin.
	 *
	 * @since 1.0.0
	 */
	class Admin {

		/**
		 * Конструктор. Регистрирует хуки страницы настроек.
		 *
		 * @since 1.0.0
		 */
		public function __construct() {
			add_action( 'admin_menu', [ $this, 'admin_menu' ] );
			add_action( 'admin_init', [ $this, 'register_settings' ] );
			add_action( 'admin_post_bvi_reset_settings', [ $this, 'reset_settings' ] );
		}

		/**
		 * Возвращает варианты размера шрифта: от 1 до $size.
		 *
		 * @since 2.4.0
		 *
		 * @param int $size Максимальный размер шрифта.
		 *
		 * @return array<int, int> Пары «значение => значение».
		 */
		protected function get_font_size( int $size ): array {
			$array = [];

			for ( $i = 1; $i <= $size; $i ++ ) {
				$array[ $i ] = $i;
			}

			return $array;
		}

		/**
		 * Языки панели (встроенные словари библиотеки BVI). Названия — на самом языке.
		 *
		 * @since 2.4.0
		 *
		 * @return array<string, string>
		 */
		protected function get_languages(): array {
			return [
				'ru-RU' => 'Русский (ru-RU)',
				'en-US' => 'English (en-US)',
				'es-ES' => 'Español (es-ES)',
				'de-DE' => 'Deutsch (de-DE)',
				'fr-FR' => 'Français (fr-FR)',
				'pt-BR' => 'Português (pt-BR)',
				'it-IT' => 'Italiano (it-IT)',
				'tr-TR' => 'Türkçe (tr-TR)',
				'pl-PL' => 'Polski (pl-PL)',
				'zh-CN' => '简体中文 (zh-CN)',
				'ja-JP' => '日本語 (ja-JP)',
			];
		}

		/**
		 * Возвращает декларативное описание полей настроек: секция => список полей.
		 *
		 * @since 2.4.0
		 *
		 * @return array[] {
		 *     Список секций.
		 *
		 *     @type array $section {
		 *         Секция настроек.
		 *
		 *         @type string $id    Идентификатор секции.
		 *         @type string $title Заголовок секции.
		 *     }
		 *     @type array[] $fields {
		 *         Поля секции. Каждое поле:
		 *
		 *         @type string   $id      Ключ опции в массиве `bvi-option`.
		 *         @type string   $title   Название поля.
		 *         @type string   $type    Тип поля: `text`, `select`, `radio` или `color`.
		 *         @type string   $desc    Необязательно. Описание под полем.
		 *         @type string[] $choices Необязательно. Варианты `select`/`radio`: значение => подпись.
		 *     }
		 * }
		 */
		public function fields(): array {
			return [
				[
					'section' => [
						'id'    => BVI_SETTINGS_SECTION,
						'title' => __( 'Внешний вид версии сайта для слабовидящих', 'button-visually-impaired' ),
					],
					'fields'  => [
						[
							'id'      => 'active',
							'title'   => __( 'Плагин активен', 'button-visually-impaired' ),
							'type'    => 'radio',
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'theme',
							'title'   => __( 'Цветовая гамма', 'button-visually-impaired' ),
							'type'    => 'select',
							'choices' => [
								'white' => __( 'Белым по черному', 'button-visually-impaired' ),
								'black' => __( 'Черным по белому', 'button-visually-impaired' ),
								'blue'  => __( 'Темно-синим по голубому', 'button-visually-impaired' ),
								'brown' => __( 'Коричневым по бежевому', 'button-visually-impaired' ),
								'green' => __( 'Зеленым по темно-коричневому', 'button-visually-impaired' ),
							],
						],
						[
							'id'      => 'fontSize',
							'title'   => __( 'Размер шрифта', 'button-visually-impaired' ),
							'type'    => 'select',
							'desc'    => __( 'Значение в пикселях.', 'button-visually-impaired' ),
							'choices' => $this->get_font_size( 39 ),
						],
						[
							'id'      => 'font',
							'title'   => __( 'Шрифт', 'button-visually-impaired' ),
							'type'    => 'select',
							'choices' => [
								'arial' => __( 'Без засечек - Arial', 'button-visually-impaired' ),
								'times' => __( 'С засечками - Times New Roman', 'button-visually-impaired' ),
							],
						],
						[
							'id'      => 'letterSpacing',
							'title'   => __( 'Межбуквенный интервал', 'button-visually-impaired' ),
							'type'    => 'select',
							'desc'    => __( 'Задайте расстояние между буквами, так называемую «разрядку».', 'button-visually-impaired' ),
							'choices' => [ 'normal' => __( 'Одинарный', 'button-visually-impaired' ), 'average' => __( 'Полуторный', 'button-visually-impaired' ), 'big' => __( 'Двойной', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'lineHeight',
							'title'   => __( 'Междустрочный интервал', 'button-visually-impaired' ),
							'type'    => 'select',
							'desc'    => __( 'Задайте вертикальное расстояние между строками.', 'button-visually-impaired' ),
							'choices' => [ 'normal' => __( 'Одинарный', 'button-visually-impaired' ), 'average' => __( 'Полуторный', 'button-visually-impaired' ), 'big' => __( 'Двойной', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'images',
							'title'   => __( 'Адаптация изображений', 'button-visually-impaired' ),
							'type'    => 'select',
							'choices' => [
								'true'      => __( 'Изображения включены', 'button-visually-impaired' ),
								'false'     => __( 'Изображения отключены', 'button-visually-impaired' ),
								'grayscale' => __( 'Серая гамма', 'button-visually-impaired' ),
							],
						],
						[
							'id'      => 'reload',
							'title'   => __( 'Включить перезагрузку страницы', 'button-visually-impaired' ),
							'type'    => 'radio',
							'desc'    => __( 'При переходе на обычную версию сайта текущая страница будет презагружена.', 'button-visually-impaired' ),
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'speech',
							'title'   => __( 'Включить синтез речи', 'button-visually-impaired' ),
							'type'    => 'radio',
							'desc'    => __( 'Синтезатор речи озвучит вслух изменения настроек отображения, которые произведёт пользователь.', 'button-visually-impaired' ),
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
						[
							'id'    => 'speechVoice',
							'title' => __( 'Голос синтезатора речи', 'button-visually-impaired' ),
							'type'  => 'text',
							'desc'  => __( 'Идентификатор (voiceURI) или имя голоса браузера. Оставьте пустым, чтобы голос выбирался автоматически по языку панели.', 'button-visually-impaired' ),
						],
						[
							'id'      => 'builtElements',
							'title'   => __( 'Включить встроенные элементы', 'button-visually-impaired' ),
							'type'    => 'radio',
							'desc'    => __( 'Встроенные элементы — это компонент HTML-элемента, который позволяет встраивать документы, видео, карты и интерактивные медиафайлы на страницу.', 'button-visually-impaired' ),
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'panelHide',
							'title'   => __( 'Скрыть панель настроек плагина', 'button-visually-impaired' ),
							'type'    => 'radio',
							'desc'    => __( 'Панель настроек плагина для пользователя скроется, когда пользователь включит версию вашего сайта для слабовидящих, вместо неё будет выводиться иконка плагина.', 'button-visually-impaired' ),
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'panelFixed',
							'title'   => __( 'Зафиксировать панель настроек плагина в верхней части страницы', 'button-visually-impaired' ),
							'type'    => 'radio',
							'desc'    => __( 'Панель настроек плагина для пользователя будет зафиксирована в верхней части при прокрутке страницы.', 'button-visually-impaired' ),
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
						[
							'id'      => 'lang',
							'title'   => __( 'Язык панели', 'button-visually-impaired' ),
							'type'    => 'select',
							'desc'    => __( 'Язык интерфейса панели и голосовых сообщений.', 'button-visually-impaired' ),
							'choices' => $this->get_languages(),
						],
						[
							'id'      => 'copyright',
							'title'   => __( 'Показывать ссылку на bvi.isvek.ru', 'button-visually-impaired' ),
							'type'    => 'radio',
							'desc'    => __( 'Ссылка на сайт плагина отображается в окне настроек панели.', 'button-visually-impaired' ),
							'choices' => [ 'false' => __( 'Нет', 'button-visually-impaired' ), 'true' => __( 'Да', 'button-visually-impaired' ) ],
						],
					],
				],
			];
		}

		/**
		 * Добавляет страницу настроек в меню админки.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function admin_menu(): void {
			$menu = add_menu_page(
				BVI_NAME,
				BVI_NAME_SHORT,
				'administrator',
				BVI_MENU_SLUG,
				[ $this, 'display_settings_page' ],
				'dashicons-universal-access-alt',
				80
			);

			add_action( 'admin_print_styles-' . $menu, [ $this, 'enqueue_styles' ], 99 );

			// Первый пункт подменю дублирует родительский — называем его «Настройки».
			add_submenu_page(
				BVI_MENU_SLUG,
				BVI_NAME,
				__( 'Настройки', 'button-visually-impaired' ),
				'administrator',
				BVI_MENU_SLUG,
				[ $this, 'display_settings_page' ]
			);

			$help = add_submenu_page(
				BVI_MENU_SLUG,
				__( 'Инструкция и FAQ', 'button-visually-impaired' ),
				__( 'Инструкция', 'button-visually-impaired' ),
				'administrator',
				BVI_HELP_SLUG,
				[ $this, 'display_help_page' ]
			);

			if ( $help ) {
				add_action( 'admin_print_styles-' . $help, [ $this, 'enqueue_styles' ], 99 );
			}
		}

		/**
		 * Подключает стили страницы настроек.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function enqueue_styles(): void {
			$css_path = BVI_DIR_PATH . 'assets/css/admin-settings.min.css';
			$css_url  = BVI_URL_CSS . 'admin-settings.min.css';

			if ( is_readable( $css_path ) ) {
				wp_enqueue_style( 'bvi-admin-settings', $css_url, [], filemtime( $css_path ) );
			}
		}

		/**
		 * Пустой колбэк описания секции (Settings API требует callable, не null).
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function section_callback(): void {
		}

		/**
		 * Регистрирует опцию, секции и поля настроек.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function register_settings(): void {
			register_setting(
				BVI_OPTION_GROUP,
				BVI_OPTION_NAME,
				[
					'sanitize_callback' => [ $this, 'sanitize_callback' ],
					'default'           => '',
				]
			);

			foreach ( $this->fields() as $setting ) {
				add_settings_section(
					$setting['section']['id'],
					$setting['section']['title'],
					[ $this, 'section_callback' ],
					BVI_MENU_SLUG
				);

				foreach ( $setting['fields'] as $field ) {
					add_settings_field(
						$field['id'],
						$field['title'],
						[ $this, 'display_field' ],
						BVI_MENU_SLUG,
						$setting['section']['id'],
						[
							'field'     => $field,
							'label_for' => 'bvi-' . $field['id'],
						]
					);
				}
			}
		}

		/**
		 * Рендерит одно поле через Utils\Fields.
		 *
		 * @since 2.4.0
		 *
		 * @param array $args {
		 *     Аргументы поля из add_settings_field().
		 *
		 *     @type array  $field     Описание поля (см. Admin::fields()).
		 *     @type string $label_for Идентификатор элемента формы.
		 * }
		 *
		 * @return void
		 */
		public function display_field( array $args ): void {
			new Fields( $args );
		}

		/**
		 * Выводит страницу настроек.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function display_settings_page(): void {
			if ( ! current_user_can( 'administrator' ) ) {
				return;
			}

			include BVI_DIR_PATH . 'templates/admin/html-admin-page-settings.php';
		}

		/**
		 * Сбрасывает настройки плагина к значениям по умолчанию (admin-post: bvi_reset_settings).
		 *
		 * Состояние «Плагин активен» не меняется: иначе сброс молча отключил бы кнопку на сайте.
		 * Настройки виджетов и блоков относятся к их экземплярам и не затрагиваются.
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function reset_settings(): void {
			if ( ! current_user_can( 'administrator' ) ) {
				wp_die( esc_html__( 'Недостаточно прав для выполнения этого действия.', 'button-visually-impaired' ), '', [ 'response' => 403 ] );
			}

			check_admin_referer( 'bvi_reset_settings' );

			$defaults           = bvi_default_options();
			$defaults['active'] = (string) bvi_get_option( 'active' );

			bvi_update_option( $defaults );

			wp_safe_redirect( add_query_arg( 'bvi-reset', '1', admin_url( 'admin.php?page=' . BVI_MENU_SLUG ) ) );
			exit;
		}

		/**
		 * Выводит страницу «Инструкция и FAQ».
		 *
		 * @since 2.4.0
		 *
		 * @return void
		 */
		public function display_help_page(): void {
			if ( ! current_user_can( 'administrator' ) ) {
				return;
			}

			include BVI_DIR_PATH . 'templates/admin/html-admin-page-help.php';
		}

		/**
		 * Очищает данные формы настроек перед сохранением.
		 *
		 * Значения `select` и `radio` принимаются только из списка `choices`, остальные
		 * поля проходят через sanitize_text_field(). Пропущенные и недопустимые значения
		 * сохраняют прежнее состояние.
		 *
		 * @since 2.4.0
		 *
		 * @param mixed $input Входные данные формы настроек.
		 *
		 * @return array<string, string> Полный массив опции для сохранения.
		 */
		public function sanitize_callback( mixed $input ): array {
			$input  = (array) $input;
			$option = bvi_get_option();
			$fields = array_merge( ...array_column( $this->fields(), 'fields' ) );
			$by_id  = array_column( $fields, null, 'id' );

			foreach ( $by_id as $id => $field ) {
				if ( ! array_key_exists( $id, $input ) ) {
					continue;
				}

				$value = sanitize_text_field( (string) $input[ $id ] );

				// JS-библиотека бросает TypeError на недопустимом значении, поэтому select/radio принимают только известные варианты.
				if ( ! empty( $field['choices'] ) && ! array_key_exists( $value, (array) $field['choices'] ) ) {
					continue;
				}

				$option[ $id ] = $value;
			}

			// Ключи, которых больше нет в настройках (например, удалённых в новой версии), в опции не сохраняем.
			return array_intersect_key( $option, bvi_default_options() );
		}
	}
}
