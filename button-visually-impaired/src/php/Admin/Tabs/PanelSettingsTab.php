<?php
/**
 * Единственная вкладка страницы настроек: панель версии для слабовидящих.
 *
 * @since   2.5.0
 * @package Bvi\Plugin\Admin\Tabs
 */

declare( strict_types=1 );

namespace Bvi\Plugin\Admin\Tabs;

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( PanelSettingsTab::class ) ) {

	/**
	 * Вкладка `panel`. Панель переключения вкладок для неё не выводится.
	 *
	 * @since 2.5.0
	 */
	class PanelSettingsTab extends AbstractSettingsTab {

		/**
		 * Задаёт идентификатор, подпись и вкладку по умолчанию.
		 *
		 * @since 2.5.0
		 */
		public function __construct() {
			$this->id           = 'panel';
			$this->label        = __( 'Настройки', 'button-visually-impaired' );
			$this->default_tab  = true;
			$this->option_group = 'bvi_settings_option_group_panel';
			$this->option_name  = BVI_OPTION_NAME;

			parent::__construct();
		}

		/**
		 * Возвращает секции и поля панели.
		 *
		 * @since 2.5.0
		 *
		 * @return array<int, array<string, mixed>>
		 */
		protected function get_sections(): array {
			return [
				[
					'id'     => BVI_SETTINGS_SECTION,
					'title'  => __( 'Внешний вид версии сайта для слабовидящих', 'button-visually-impaired' ),
					'fields' => [
						$this->toggle_group(
							__( 'Плагин активен', 'button-visually-impaired' ),
							[
								$this->select(
									'theme',
									__( 'Цветовая гамма', 'button-visually-impaired' ),
									[
										'white' => __( 'Белым по черному', 'button-visually-impaired' ),
										'black' => __( 'Черным по белому', 'button-visually-impaired' ),
										'blue'  => __( 'Темно-синим по голубому', 'button-visually-impaired' ),
										'brown' => __( 'Коричневым по бежевому', 'button-visually-impaired' ),
										'green' => __( 'Зеленым по темно-коричневому', 'button-visually-impaired' ),
									]
								),
								$this->select(
									'fontSize',
									__( 'Размер шрифта', 'button-visually-impaired' ),
									$this->font_sizes(),
									__( 'Значение в пикселях.', 'button-visually-impaired' )
								),
								$this->select(
									'font',
									__( 'Шрифт', 'button-visually-impaired' ),
									[
										'arial' => __( 'Без засечек - Arial', 'button-visually-impaired' ),
										'times' => __( 'С засечками - Times New Roman', 'button-visually-impaired' ),
									]
								),
								$this->select(
									'letterSpacing',
									__( 'Межбуквенный интервал', 'button-visually-impaired' ),
									[
										'normal'  => __( 'Одинарный', 'button-visually-impaired' ),
										'average' => __( 'Полуторный', 'button-visually-impaired' ),
										'big'     => __( 'Двойной', 'button-visually-impaired' ),
									],
									__( 'Задайте расстояние между буквами, так называемую «разрядку».', 'button-visually-impaired' )
								),
								$this->select(
									'lineHeight',
									__( 'Междустрочный интервал', 'button-visually-impaired' ),
									[
										'normal'  => __( 'Одинарный', 'button-visually-impaired' ),
										'average' => __( 'Полуторный', 'button-visually-impaired' ),
										'big'     => __( 'Двойной', 'button-visually-impaired' ),
									],
									__( 'Задайте вертикальное расстояние между строками.', 'button-visually-impaired' )
								),
								$this->select(
									'images',
									__( 'Адаптация изображений', 'button-visually-impaired' ),
									[
										'true'      => __( 'Изображения включены', 'button-visually-impaired' ),
										'false'     => __( 'Изображения отключены', 'button-visually-impaired' ),
										'grayscale' => __( 'Серая гамма', 'button-visually-impaired' ),
									]
								),
								$this->toggle(
									'reload',
									__( 'Включить перезагрузку страницы', 'button-visually-impaired' ),
									__( 'При переходе на обычную версию сайта текущая страница будет презагружена.', 'button-visually-impaired' )
								),
								$this->toggle(
									'speech',
									__( 'Включить синтез речи', 'button-visually-impaired' ),
									__(
										'Синтезатор речи озвучит вслух изменения настроек отображения, которые произведёт пользователь.',
										'button-visually-impaired'
									)
								),
								$this->toggle(
									'builtElements',
									__( 'Включить встроенные элементы', 'button-visually-impaired' ),
									__(
										'Встроенные элементы — это компонент HTML-элемента, который позволяет встраивать документы, видео, карты и интерактивные медиафайлы на страницу.',
										'button-visually-impaired'
									)
								),
								$this->toggle(
									'panelHide',
									__( 'Скрыть панель настроек плагина', 'button-visually-impaired' ),
									__(
										'Панель настроек плагина для пользователя скроется, когда пользователь включит версию вашего сайта для слабовидящих, вместо неё будет выводиться иконка плагина.',
										'button-visually-impaired'
									)
								),
								$this->toggle(
									'panelFixed',
									__( 'Зафиксировать панель настроек плагина в верхней части страницы', 'button-visually-impaired' ),
									__(
										'Панель настроек плагина для пользователя будет зафиксирована в верхней части при прокрутке страницы.',
										'button-visually-impaired'
									)
								),
								$this->toggle(
									'panelMenuOpen',
									__( 'Сразу раскрывать меню настроек', 'button-visually-impaired' ),
									__(
										'Посетитель сразу видит размер шрифта, цвета и остальные кнопки, без кнопки «Меню». Если выключить, на узком экране сначала видна только кнопка «Меню».',
										'button-visually-impaired'
									)
								),
								$this->select(
									'lang',
									__( 'Язык панели', 'button-visually-impaired' ),
									$this->languages(),
									__( 'Язык интерфейса панели и голосовых сообщений.', 'button-visually-impaired' )
								),
								$this->toggle(
									'copyright',
									__( 'Показывать ссылку на bvi.isvek.ru', 'button-visually-impaired' ),
									__( 'Ссылка на сайт плагина отображается в окне настроек панели.', 'button-visually-impaired' )
								),
							],
						),
					],
				],
			];
		}

		/**
		 * Поле выбора одного варианта.
		 *
		 * @since 2.5.0
		 *
		 * @param string                $id Идентификатор.
		 * @param string                $title Заголовок.
		 * @param array<string, string> $choices Значение => подпись.
		 * @param string                $description Описание.
		 * @return array<string, mixed>
		 */
		private function select( string $id, string $title, array $choices, string $description = '' ): array {
			return $this->field( 'select', $id, $title, $choices, $description );
		}

		/**
		 * Поле «да/нет» или другой короткий список.
		 *
		 * @since 2.5.0
		 *
		 * @param string $id Идентификатор.
		 * @param string $title Заголовок.
		 * @param string $description Описание.
		 * @return array<string, mixed>
		 */
		private function toggle( string $id, string $title, string $description = '' ): array {
			return $this->field( 'checkbox', $id, $title, [], $description );
		}

		/**
		 * Переключатель, который показывает вложенные поля, пока включён.
		 *
		 * Вложенные поля хранятся плоскими ключами той же опции.
		 *
		 * @since 2.5.0
		 *
		 * @param string                           $title Подпись переключателя.
		 * @param array<int, array<string, mixed>> $fields Вложенные поля.
		 * @return array<string, mixed>
		 */
		private function toggle_group( string $title, array $fields ): array {
			return [
				'id'     => 'active',
				'type'   => 'toggle_group',
				'title'  => $title,
				'desc'   => '',
				'fields' => $fields,
			];
		}

		/**
		 * Собирает описание поля для React.
		 *
		 * @since 2.5.0
		 *
		 * @param string                    $type Тип: select или checkbox.
		 * @param string                    $id Идентификатор.
		 * @param string                    $title Заголовок.
		 * @param array<int|string, string> $choices Значение => подпись.
		 * @param string                    $description Описание.
		 * @return array<string, mixed>
		 */
		private function field( string $type, string $id, string $title, array $choices, string $description ): array {
			$options = [];

			foreach ( $choices as $value => $label ) {
				$options[] = [
					'value' => (string) $value,
					'label' => (string) $label,
				];
			}

			return [
				'id'      => $id,
				'type'    => $type,
				'title'   => $title,
				'desc'    => $description,
				'choices' => $options,
			];
		}

		/**
		 * Размеры шрифта от 1 до 39.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, string>
		 */
		private function font_sizes(): array {
			$choices = [];

			for ( $i = 1; $i <= 39; $i++ ) {
				$choices[ (string) $i ] = (string) $i;
			}

			return $choices;
		}

		/**
		 * Языки панели. Названия — на самом языке, как в библиотеке BVI.
		 *
		 * @since 2.5.0
		 *
		 * @return array<string, string>
		 */
		private function languages(): array {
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
	}
}
