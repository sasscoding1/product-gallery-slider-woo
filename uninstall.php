<?php
/**
 * Fired when the plugin is uninstalled (deleted) from wp-admin.
 *
 * @package Product_Gallery_Slider_Woo
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'pgs_woo_settings' );

// Remove per-product overrides.
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = '_pgs_woo_layout'" ); // phpcs:ignore
