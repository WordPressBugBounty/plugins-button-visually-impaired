<?php
/**
 * Страница настроек BVI.
 *
 * Содержимое выводит React-приложение. Боковая колонка — о плагине и ссылки.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Admin
 */

defined( 'ABSPATH' ) || exit;

$tab_current = isset( $tab_current ) ? sanitize_key( $tab_current ) : 'panel';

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
			<div class="bvi-settings-card">
				<div class="bvi-settings-app" data-tab="<?php echo esc_attr( $tab_current ); ?>">
					<p class="bvi-settings-app-loading" role="status">
						<span class="spinner is-active" aria-hidden="true"></span>
						<?php esc_html_e( 'Загрузка настроек…', 'button-visually-impaired' ); ?>
					</p>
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
