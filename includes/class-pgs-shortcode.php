<?php
/**
 * [pgs_product_gallery] shortcode - lets the gallery be placed manually
 * anywhere (any theme, any page builder) instead of relying on the
 * automatic WooCommerce hook.
 *
 * @package Product_Gallery_Slider_Woo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PGS_Shortcode {

	public function __construct() {
		add_shortcode( 'pgs_product_gallery', array( $this, 'render' ) );
	}

	/**
	 * Shortcode handler.
	 *
	 * Usage:
	 *   [pgs_product_gallery]                     -> current product (on a single product page)
	 *   [pgs_product_gallery id="123"]             -> specific product by ID
	 *   [pgs_product_gallery layout="thumb-left"]  -> force a layout, ignoring global/per-product setting
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render( $atts ) {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return '';
		}

		$atts = shortcode_atts(
			array(
				'id'     => 0,
				'layout' => '',
			),
			$atts,
			'pgs_product_gallery'
		);

		$product_id = absint( $atts['id'] );

		if ( ! $product_id ) {
			// Fall back to the product on the current page, if any.
			global $post;
			if ( $post && 'product' === get_post_type( $post ) ) {
				$product_id = $post->ID;
			}
		}

		if ( ! $product_id ) {
			return '';
		}

		$renderer = $GLOBALS['pgs_woo_gallery_render'] ?? null;
		if ( ! ( $renderer instanceof PGS_Gallery_Render ) ) {
			return '';
		}

		// Assets are normally only enqueued on is_product() - make sure they load
		// here too, since the shortcode can appear on any page/template.
		$renderer->do_enqueue();

		$layout_override = $atts['layout'] ? sanitize_key( $atts['layout'] ) : null;

		return $renderer->get_gallery_html( $product_id, $layout_override );
	}
}
