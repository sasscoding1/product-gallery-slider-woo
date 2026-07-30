<?php
/**
 * Per-product layout override (Product Data panel field).
 *
 * @package Product_Gallery_Slider_Woo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PGS_Product_Meta {

	const META_KEY = '_pgs_woo_layout';

	public function __construct() {
		add_action( 'woocommerce_product_options_general_product_data', array( $this, 'render_field' ) );
		add_action( 'woocommerce_process_product_meta', array( $this, 'save_field' ) );
	}

	/**
	 * Render the "override layout" dropdown inside Product Data > General tab.
	 */
	public function render_field() {
		global $post;

		$layouts = array( '' => __( '— Use Global Default —', 'pgs-woo' ) ) + pgs_woo_get_layouts();
		$current = get_post_meta( $post->ID, self::META_KEY, true );

		echo '<div class="options_group">';

		woocommerce_wp_select(
			array(
				'id'          => self::META_KEY,
				'label'       => __( 'Gallery Slider Layout', 'pgs-woo' ),
				'description' => __( 'Override the global gallery slider layout for this product only.', 'pgs-woo' ),
				'desc_tip'    => true,
				'options'     => $layouts,
				'value'       => $current,
			)
		);

		echo '</div>';
	}

	/**
	 * Save the override value.
	 *
	 * @param int $post_id Product ID.
	 */
	public function save_field( $post_id ) {
		if ( ! isset( $_POST[ self::META_KEY ] ) ) {
			return;
		}

		check_admin_referer( 'woocommerce_save_data', 'woocommerce_meta_nonce' );

		$value   = sanitize_text_field( wp_unslash( $_POST[ self::META_KEY ] ) );
		$layouts = array_keys( pgs_woo_get_layouts() );

		if ( '' === $value || in_array( $value, $layouts, true ) ) {
			update_post_meta( $post_id, self::META_KEY, $value );
		}
	}

	/**
	 * Get the effective layout for a product (override or global default).
	 *
	 * @param int    $product_id Product ID.
	 * @param string $global_default Global default layout key.
	 * @return string
	 */
	public static function get_layout_for_product( $product_id, $global_default ) {
		$override = get_post_meta( $product_id, self::META_KEY, true );
		return $override ? $override : $global_default;
	}
}
