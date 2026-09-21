<?php
/**
 * Шапка страниц плагина в админке: логотип, заголовок страницы и версия.
 *
 * @since   2.4.0
 * @package Bvi\Plugin\Admin
 */

defined( 'ABSPATH' ) || exit;

?>
<div class="bvi-page-header-bar">
	<div class="bvi-page-header">
		<img src="<?php echo esc_url( BVI_URL . 'assets/img/eye.svg' ); ?>" alt="<?php echo esc_attr( BVI_NAME ); ?>" class="bvi-page-header-logo">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
	</div>
	<span class="bvi-page-header-version">v<?php echo esc_html( BVI_VERSION ); ?></span>
</div>
