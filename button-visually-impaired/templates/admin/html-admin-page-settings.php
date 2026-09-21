<?php
/**
 * Страница настроек BVI.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Admin
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="wrap">
	<?php include BVI_DIR_PATH . 'templates/admin/html-admin-header.php'; ?>
	<hr class="wp-header-end">

	<?php settings_errors(); ?>

	<?php if ( isset( $_GET['bvi-reset'] ) && '1' === $_GET['bvi-reset'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Только показ уведомления после редиректа, данные не обрабатываются. ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Настройки сброшены к значениям по умолчанию.', 'button-visually-impaired' ); ?></p>
		</div>
	<?php endif; ?>

	<div id="poststuff">
		<div id="post-body" class="metabox-holder columns-2">
			<?php include BVI_DIR_PATH . 'templates/admin/html-admin-sidebar.php'; ?>
			<div id="postbox-container-2" class="postbox-container">
				<div id="normal-sortables" class="meta-box-sortables ui-sortable">
					<div class="postbox">
						<div class="inside">
							<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
								<?php
								settings_fields( BVI_OPTION_GROUP );
								do_settings_sections( BVI_MENU_SLUG );
								submit_button();
								?>
								<br class="clear">
							</form>

							<h2><?php esc_html_e( 'Сброс настроек', 'button-visually-impaired' ); ?></h2>
							<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post"
								onsubmit="return window.confirm( '<?php echo esc_js( __( 'Сбросить настройки плагина к значениям по умолчанию?', 'button-visually-impaired' ) ); ?>' );">
								<input type="hidden" name="action" value="bvi_reset_settings">
								<?php wp_nonce_field( 'bvi_reset_settings' ); ?>
								<p class="description"><?php esc_html_e( 'Вернёт настройки внешнего вида, озвучки и панели к значениям по умолчанию. Значение «Плагин активен», а также настройки блоков и виджетов не изменятся.', 'button-visually-impaired' ); ?></p>
								<p>
									<button type="submit" class="button button-link-delete"><?php esc_html_e( 'Сбросить настройки', 'button-visually-impaired' ); ?></button>
								</p>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<br class="clear">
	</div>
</div>
