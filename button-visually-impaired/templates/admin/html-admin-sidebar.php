<?php
/**
 * Боковая панель страниц плагина в админке: о плагине, полезные ссылки, обратная связь.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Admin
 */

defined( 'ABSPATH' ) || exit;

?>
<div id="postbox-container-1" class="postbox-container">
	<div id="side-sortables" class="meta-box-sortables ui-sortable">
		<div class="postbox">
			<h2><?php echo esc_html( BVI_NAME . ' ' . BVI_VERSION ); ?>
				- <?php esc_html_e( 'плагин доступности сайта для слабовидящих', 'button-visually-impaired' ); ?></h2>
			<div class="inside">
				<div id="submitpost" class="submitbox">
					<?php esc_html_e( 'Мы распространяем этот плагин на бесплатной основе, но его написание, поддержка и распространение требуют от нас вложения времени, сил и средств. Пожертвования пользователей позволяют нам развивать и поддерживать плагин бесплатно.', 'button-visually-impaired' ); ?>
					<br><br>
					<?php esc_html_e( 'Если плагин полезен для вас — пожалуйста, рассмотрите возможность сделать', 'button-visually-impaired' ); ?>
					<a href="https://bvi.isvek.ru/donate/" rel="noopener noreferrer" style="color: red !important;" target="_blank">
						<?php esc_html_e( 'пожертвование', 'button-visually-impaired' ); ?></a>.
					<br><br>
					<?php esc_html_e( 'Спасибо за использование Button visually impaired!', 'button-visually-impaired' ); ?>
				</div>
			</div>
		</div>
		<div class="postbox">
			<h2><?php esc_html_e( 'Полезные ссылки', 'button-visually-impaired' ); ?></h2>
			<div class="inside">
				<ul>
					<li>
						<i aria-hidden="true" class="dashicons dashicons-external"></i>
						<a href="https://bvi.isvek.ru/ustanovka-plagina/wordpress/" rel="noopener noreferrer" target="_blank"><?php esc_html_e( 'Документация', 'button-visually-impaired' ); ?></a>
					</li>
					<li>
						<i aria-hidden="true" class="dashicons dashicons-external"></i>
						<a href="https://wordpress.org/support/plugin/button-visually-impaired/" rel="noopener noreferrer" target="_blank"><?php esc_html_e( 'Wordpress Форум', 'button-visually-impaired' ); ?></a>
					</li>
					<li>
						<i aria-hidden="true" class="dashicons dashicons-external"></i>
						<a href="https://github.com/veks/button-visually-impaired-javascript/issues" rel="noopener noreferrer" target="_blank"><?php esc_html_e( 'Github Форум', 'button-visually-impaired' ); ?></a>
					</li>
					<li>
						<i aria-hidden="true" class="dashicons dashicons-external"></i>
						<a href="https://bvi.isvek.ru/donate/" rel="noopener noreferrer" target="_blank"><?php esc_html_e( 'Сделать пожертвование', 'button-visually-impaired' ); ?></a>
					</li>
				</ul>
			</div>
		</div>
		<div class="postbox">
			<h2><?php esc_html_e( 'Обратная связь', 'button-visually-impaired' ); ?></h2>
			<div class="inside">
				<ul>
					<li>
						<?php esc_html_e( 'Электронная почта', 'button-visually-impaired' ); ?>: bvi@isvek.ru
						<a href="mailto:bvi@isvek.ru"><?php esc_html_e( 'Написать письмо', 'button-visually-impaired' ); ?></a>
					</li>
					<li>
						<?php esc_html_e( 'Форма обратной связи', 'button-visually-impaired' ); ?> -
						<a href="https://bvi.isvek.ru/feedback/" rel="noopener noreferrer" target="_blank"><?php esc_html_e( 'Перейти', 'button-visually-impaired' ); ?></a>
					</li>
				</ul>
			</div>
		</div>
	</div>
</div>
