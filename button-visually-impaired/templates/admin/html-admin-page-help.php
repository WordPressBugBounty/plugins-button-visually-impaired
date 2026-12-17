<?php
/**
 * Страница «Инструкция и FAQ»: как добавить кнопку и как пользоваться плагином.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Admin
 */

defined( 'ABSPATH' ) || exit;

$settings_url = admin_url( 'admin.php?page=' . BVI_MENU_SLUG );

/**
 * Ответы на частые вопросы: вопрос => ответ.
 *
 * @var array<int, array{q: string, a: string}> $faq
 */
$faq = [
	[
		'q' => __( 'Кнопка не отображается на сайте. Что проверить?', 'button-visually-impaired' ),
		'a' => __( 'Убедитесь, что в настройках выбрано «Плагин активен: Да» — пока плагин выключен, кнопка, шорткод и виджет ничего не выводят. Затем проверьте, что кнопка размещена (блок, шорткод или виджет в области темы) и очистите кеш сайта: плагины кеширования и CDN могут отдавать старую страницу.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Где изменить текст и цвет кнопки?', 'button-visually-impaired' ),
		'a' => __( 'У блока — в правой панели редактора (текст, иконка, цвет, шрифт, отступы, границы). У виджета — в его форме (заголовок, текст, цвета, показ иконки и текста). У шорткода — атрибуты text, icon, color и background, например [bvi text="Версия" background="#1a237e"].', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Настройки на этой странице действуют для всех посетителей?', 'button-visually-impaired' ),
		'a' => __( 'Это значения по умолчанию, с которыми панель открывается в первый раз. Посетитель может изменить их в панели (размер шрифта, цвета, изображения и т.д.), его выбор запоминается в его браузере и применяется при следующих посещениях.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Как вернуться к обычной версии сайта?', 'button-visually-impaired' ),
		'a' => __( 'Нажмите кнопку «Обычная версия сайта» в панели. Если включена настройка «Включить перезагрузку страницы», страница при этом перезагрузится.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Не работает синтезатор речи.', 'button-visually-impaired' ),
		'a' => __( 'Озвучка зависит от браузера и операционной системы: в них должны быть установлены голоса для выбранного языка панели. В настройке «Голос синтезатора речи» можно указать имя или идентификатор голоса, пустое значение — автоматический выбор по языку. Если браузер не поддерживает синтез речи, кнопки озвучки будут недоступны.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Почему после включения версии видна только кнопка «Меню»?', 'button-visually-impaired' ),
		'a' => __( 'На узком экране настройки спрятаны за кнопкой «Меню». В настройках плагина выберите «Сразу раскрывать меню настроек: Да»: размер шрифта, цвета и остальные кнопки появятся сразу, без кнопки «Меню».', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Как скрыть панель настроек после включения версии?', 'button-visually-impaired' ),
		'a' => __( 'Включите настройку «Скрыть панель настроек плагина»: вместо панели будет выводиться значок плагина.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Можно ли разместить несколько кнопок?', 'button-visually-impaired' ),
		'a' => __( 'Да. Любой элемент с классом bvi-open включает версию для слабовидящих, поэтому можно использовать несколько блоков, шорткодов, виджетов и собственных кнопок одновременно.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Как убрать ссылку на bvi.isvek.ru из окна настроек панели?', 'button-visually-impaired' ),
		'a' => __( 'В настройках выберите «Показывать ссылку на bvi.isvek.ru: Нет».', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Как сбросить настройки плагина?', 'button-visually-impaired' ),
		'a' => __( 'На странице настроек внизу нажмите «Сбросить настройки» и подтвердите действие. Настройки вернутся к значениям по умолчанию; «Плагин активен», а также настройки блоков и виджетов не изменятся.', 'button-visually-impaired' ),
	],
	[
		'q' => __( 'Какие языки и браузеры поддерживаются?', 'button-visually-impaired' ),
		'a' => __( 'Интерфейс и озвучка панели доступны на 11 языках, язык выбирается в настройках. Поддерживаются современные браузеры: Chrome, Firefox, Safari, Microsoft Edge и Opera. Internet Explorer не поддерживается.', 'button-visually-impaired' ),
	],
];

?>
<div class="wrap">
	<?php
	if ( is_readable( BVI_DIR_PATH . 'templates/admin/html-admin-header.php' ) ) {
		require BVI_DIR_PATH . 'templates/admin/html-admin-header.php';
	}
	?>
	<hr class="wp-header-end">

	<div class="bvi-settings-layout">
		<div class="bvi-settings-content">
			<div class="bvi-settings-card bvi-help">
							<h2><?php esc_html_e( 'Быстрый старт', 'button-visually-impaired' ); ?></h2>
							<ol>
								<li>
									<?php esc_html_e( 'Откройте страницу настроек, выберите «Плагин активен: Да» и сохраните изменения.', 'button-visually-impaired' ); ?>
									<a href="<?php echo esc_url( $settings_url ); ?>"><?php esc_html_e( 'Перейти к настройкам', 'button-visually-impaired' ); ?></a>
								</li>
								<li><?php esc_html_e( 'Добавьте кнопку на сайт одним из способов ниже: блок, шорткод, виджет или собственная кнопка.', 'button-visually-impaired' ); ?></li>
								<li><?php esc_html_e( 'Откройте сайт и нажмите кнопку — появится панель версии для слабовидящих.', 'button-visually-impaired' ); ?></li>
							</ol>

							<h2><?php esc_html_e( 'Блоки Gutenberg', 'button-visually-impaired' ); ?></h2>
							<p><?php esc_html_e( 'Плагин добавляет в редактор два блока. Чтобы вставить блок, нажмите «+» и выберите категорию «Button visually impaired» или найдите блок по названию.', 'button-visually-impaired' ); ?></p>
							<table class="widefat striped bvi-help-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Блок', 'button-visually-impaired' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Для чего', 'button-visually-impaired' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Что настраивается', 'button-visually-impaired' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><strong><?php esc_html_e( 'Кнопка для слабовидящих', 'button-visually-impaired' ); ?></strong></td>
										<td><?php esc_html_e( 'Кнопка, которая включает версию сайта для слабовидящих. Работает так же, как шорткод и виджет.', 'button-visually-impaired' ); ?></td>
										<td><?php esc_html_e( 'Иконка (показ и размер), текст, цвет текста и фона (в том числе при наведении, градиент), шрифт, отступы, границы и скругление, тень, ширина и высота, выравнивание.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><strong><?php esc_html_e( 'Озвучиваемый текст', 'button-visually-impaired' ); ?></strong></td>
										<td><?php esc_html_e( 'Контейнер для абзацев, заголовков и других блоков: их содержимое посетитель может прослушать с помощью кнопок озвучки.', 'button-visually-impaired' ); ?></td>
										<td><?php esc_html_e( 'Цвет текста и фона, шрифт, отступы, границы и скругление, тень, широкое и полное выравнивание.', 'button-visually-impaired' ); ?></td>
									</tr>
								</tbody>
							</table>
							<p><?php esc_html_e( 'Кнопка на сайте выводится, только когда плагин включён в настройках («Плагин активен: Да»). Дополнительные настройки блоков открываются в правой панели: вкладки «Настройки» и «Стили».', 'button-visually-impaired' ); ?></p>

							<h2><?php esc_html_e( 'Как добавить кнопку', 'button-visually-impaired' ); ?></h2>

							<h3><?php esc_html_e( 'Блок «Кнопка для слабовидящих»', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'В редакторе блоков нажмите «+», найдите категорию «Button visually impaired» и выберите блок «Кнопка для слабовидящих». В правой панели настраиваются иконка и её размер, текст, цвета (в том числе при наведении), шрифт, отступы, границы и скругление.', 'button-visually-impaired' ); ?></p>

							<h3><?php esc_html_e( 'Шорткод', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Вставьте шорткод в текст записи, в блок «Шорткод» или в классический редактор.', 'button-visually-impaired' ); ?></p>
							<table class="widefat striped bvi-help-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Шорткод', 'button-visually-impaired' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Результат', 'button-visually-impaired' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><code>[bvi]</code></td>
										<td><?php esc_html_e( 'Только иконка.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>[bvi text="Версия для слабовидящих"]</code></td>
										<td><?php esc_html_e( 'Иконка и текст.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>[bvi text="Версия для слабовидящих" icon="false"]</code></td>
										<td><?php esc_html_e( 'Только текст, без иконки.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>[bvi text="Версия для слабовидящих" background="#1a237e" color="#ffffff"]</code></td>
										<td><?php esc_html_e( 'Белый текст на тёмно-синем фоне.', 'button-visually-impaired' ); ?></td>
									</tr>
								</tbody>
							</table>
							<p><?php esc_html_e( 'Атрибуты шорткода:', 'button-visually-impaired' ); ?></p>
							<table class="widefat striped bvi-help-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Атрибут', 'button-visually-impaired' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Описание', 'button-visually-impaired' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><code>text</code></td>
										<td><?php esc_html_e( 'Текст кнопки. Без него выводится только иконка.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>icon</code></td>
										<td><?php esc_html_e( 'Показывать ли иконку: true или false. По умолчанию true.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>color</code></td>
										<td><?php esc_html_e( 'Цвет текста в формате #rgb или #rrggbb. По умолчанию белый.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>background</code></td>
										<td><?php esc_html_e( 'Цвет фона в формате #rgb или #rrggbb. По умолчанию красный.', 'button-visually-impaired' ); ?></td>
									</tr>
								</tbody>
							</table>
							<p><?php esc_html_e( 'В шаблоне темы шорткод выводится так:', 'button-visually-impaired' ); ?></p>
							<pre class="bvi-help-code"><code>&lt;?php echo do_shortcode( '[bvi text="Версия для слабовидящих"]' ); ?&gt;</code></pre>

							<h3><?php esc_html_e( 'Виджет', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Откройте «Внешний вид» → «Виджеты» и добавьте виджет «Button visually impaired» в нужную область. В блочных темах используйте блок «Устаревший виджет» и выберите в нём «Button visually impaired». В форме виджета задаются заголовок, текст кнопки, цвета, показ иконки и текста.', 'button-visually-impaired' ); ?></p>

							<h3><?php esc_html_e( 'Собственная кнопка или ссылка', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Версию для слабовидящих включает любой элемент с классом bvi-open, поэтому подойдёт кнопка или ссылка в шаблоне или в контенте:', 'button-visually-impaired' ); ?></p>
							<pre class="bvi-help-code"><code>&lt;button type="button" class="bvi-open"&gt;Версия для слабовидящих&lt;/button&gt;</code></pre>
							<pre class="bvi-help-code"><code>&lt;a href="#" class="bvi-open"&gt;Версия для слабовидящих&lt;/a&gt;</code></pre>

							<h2><?php esc_html_e( 'Классы для разметки страницы', 'button-visually-impaired' ); ?></h2>
							<p><?php esc_html_e( 'Эти классы можно добавить к любым элементам страницы, чтобы управлять их поведением в версии для слабовидящих.', 'button-visually-impaired' ); ?></p>
							<table class="widefat striped bvi-help-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Класс', 'button-visually-impaired' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Что делает', 'button-visually-impaired' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><code>bvi-speech</code></td>
										<td><?php esc_html_e( 'Добавляет к блоку кнопки озвучивания текста.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>bvi-hide</code></td>
										<td><?php esc_html_e( 'Скрывает элемент, когда включена версия для слабовидящих.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>bvi-show</code></td>
										<td><?php esc_html_e( 'Показывает элемент только в версии для слабовидящих.', 'button-visually-impaired' ); ?></td>
									</tr>
									<tr>
										<td><code>bvi-no-styles</code></td>
										<td><?php esc_html_e( 'Отключает стили плагина внутри блока.', 'button-visually-impaired' ); ?></td>
									</tr>
								</tbody>
							</table>

							<h2><?php esc_html_e( 'Озвучивание текста (bvi-speech)', 'button-visually-impaired' ); ?></h2>
							<p><?php esc_html_e( 'Чтобы посетитель мог прослушать фрагмент текста, добавьте к его контейнеру класс bvi-speech. Когда включена версия для слабовидящих и включён синтез речи (кнопка «Синтез речи» в панели), над таким блоком появляются кнопки управления озвучкой: воспроизвести, пауза, продолжить и стоп.', 'button-visually-impaired' ); ?></p>

							<h3><?php esc_html_e( 'Блок «Озвучиваемый текст»', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Самый простой способ: в редакторе блоков нажмите «+», в категории «Button visually impaired» выберите блок «Озвучиваемый текст» и добавьте внутрь абзацы, заголовки и другие блоки. Всё содержимое блока можно будет прослушать. Цвет, шрифт, отступы и границы настраиваются в правой панели.', 'button-visually-impaired' ); ?></p>

							<h3><?php esc_html_e( 'В HTML-коде', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Подходит для блока «HTML», классического редактора и шаблонов:', 'button-visually-impaired' ); ?></p>
							<pre class="bvi-help-code"><code>&lt;div class="bvi-speech"&gt;
	&lt;p&gt;Этот текст можно прослушать.&lt;/p&gt;
	&lt;p&gt;Озвучивается всё содержимое блока целиком.&lt;/p&gt;
&lt;/div&gt;</code></pre>

							<h3><?php esc_html_e( 'В редакторе блоков', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Если блока «Озвучиваемый текст» недостаточно, выберите любой блок-контейнер, например «Группа» (озвучивается всё его содержимое), откройте в правой панели раздел «Дополнительно» и в поле «Дополнительные CSS-классы» введите:', 'button-visually-impaired' ); ?></p>
							<pre class="bvi-help-code"><code>bvi-speech</code></pre>
							<p><?php esc_html_e( 'Класс можно добавить и к другим блокам, но для нескольких абзацев удобнее контейнер.', 'button-visually-impaired' ); ?></p>

							<h3><?php esc_html_e( 'В шаблоне темы', 'button-visually-impaired' ); ?></h3>
							<p><?php esc_html_e( 'Так можно сделать озвучиваемым всё содержимое записи или страницы:', 'button-visually-impaired' ); ?></p>
							<pre class="bvi-help-code"><code>&lt;div class="bvi-speech"&gt;
	&lt;?php the_content(); ?&gt;
&lt;/div&gt;</code></pre>

							<h2><?php esc_html_e( 'Управление с клавиатуры', 'button-visually-impaired' ); ?></h2>
							<ul>
								<li><?php esc_html_e( 'Tab и Shift+Tab — переход между элементами панели.', 'button-visually-impaired' ); ?></li>
								<li><?php esc_html_e( 'Стрелки — переход между кнопками панели, окна настроек и озвучки; Home и End — к первой и последней кнопке.', 'button-visually-impaired' ); ?></li>
								<li><?php esc_html_e( 'Пробел или Enter — нажатие кнопки; Esc — закрыть окно настроек.', 'button-visually-impaired' ); ?></li>
							</ul>

							<h2><?php esc_html_e( 'Частые вопросы (FAQ)', 'button-visually-impaired' ); ?></h2>
							<div class="bvi-faq">
								<?php foreach ( $faq as $item ) : ?>
									<details class="bvi-faq-item">
										<summary><?php echo esc_html( $item['q'] ); ?></summary>
										<p><?php echo esc_html( $item['a'] ); ?></p>
									</details>
								<?php endforeach; ?>
							</div>
			</div>
		</div>
		<div class="bvi-settings-side">
			<?php
			if ( is_readable( BVI_DIR_PATH . 'templates/admin/html-admin-sidebar.php' ) ) {
				require BVI_DIR_PATH . 'templates/admin/html-admin-sidebar.php';
			}
			?>
		</div>
	</div>
</div>
