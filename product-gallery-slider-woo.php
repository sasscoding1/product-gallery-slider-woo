<?php
/**
 * Plugin Name: Product Gallery Slider for WooCommerce
 * Plugin URI:  https://thecodude.com/
 * Description: Replaces the default WooCommerce single product gallery with a responsive Swiper-powered slider. Choose between Normal Slider, Thumbnail Slider (Left / Right / Top / Bottom) globally or per-product.
 * Version:     1.0.0
 * Author:      Sheikh abu sufian shoron.
 * Text Domain: pgs-woo
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 *
 * @package Product_Gallery_Slider_Woo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'PGS_WOO_VERSION', '1.0.0' );
define( 'PGS_WOO_FILE', __FILE__ );
define( 'PGS_WOO_PATH', plugin_dir_path( __FILE__ ) );
define( 'PGS_WOO_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin class.
 */
final class PGS_Woo_Gallery_Slider {

	/**
	 * Singleton instance.
	 *
	 * @var PGS_Woo_Gallery_Slider|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Init plugin after WooCommerce is confirmed active.
	 */
	public function init() {

		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'wc_missing_notice' ) );
			return;
		}

		$this->includes();

		// Load admin settings page.
		if ( is_admin() ) {
			new PGS_Admin_Settings();
			new PGS_Product_Meta();
		}

		// Frontend gallery renderer / hooks.
		$GLOBALS['pgs_woo_gallery_render'] = new PGS_Gallery_Render();

		// Shortcode for manual placement in any builder / theme.
		new PGS_Shortcode();

		load_plugin_textdomain( 'pgs-woo', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}

	/**
	 * Load required files.
	 */
	private function includes() {
		require_once PGS_WOO_PATH . 'includes/class-pgs-admin-settings.php';
		require_once PGS_WOO_PATH . 'includes/class-pgs-product-meta.php';
		require_once PGS_WOO_PATH . 'includes/class-pgs-gallery-render.php';
		require_once PGS_WOO_PATH . 'includes/class-pgs-shortcode.php';
	}

	/**
	 * Notice if WooCommerce is not active.
	 */
	public function wc_missing_notice() {
		echo '<div class="notice notice-error"><p>';
		esc_html_e( 'Product Gallery Slider for WooCommerce requires WooCommerce to be installed and active.', 'pgs-woo' );
		echo '</p></div>';
	}
}

PGS_Woo_Gallery_Slider::instance();

/**
 * Helper: return the list of available layouts (shared by admin + meta box + renderer).
 *
 * @return array
 */
function pgs_woo_get_layouts() {
	return array(
		'normal'       => __( 'Normal Slider (no thumbnails)', 'pgs-woo' ),
		'thumb-left'   => __( 'Thumbnail Slider - Left', 'pgs-woo' ),
		'thumb-right'  => __( 'Thumbnail Slider - Right', 'pgs-woo' ),
		'thumb-top'    => __( 'Thumbnail Slider - Top', 'pgs-woo' ),
		'thumb-bottom' => __( 'Thumbnail Slider - Bottom', 'pgs-woo' ),
	);
}
