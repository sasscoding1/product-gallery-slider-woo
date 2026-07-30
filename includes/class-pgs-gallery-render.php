<?php
/**
 * Replaces the default WooCommerce product gallery with a Swiper-based slider.
 *
 * @package Product_Gallery_Slider_Woo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PGS_Gallery_Render {

	/**
	 * Cached settings for current request.
	 *
	 * @var array
	 */
	private $settings;

	public function __construct() {
		$this->settings = PGS_Admin_Settings::get_settings();

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		// Remove default WooCommerce gallery and add our own at the same priority slot.
		add_action( 'woocommerce_before_single_product_summary', array( $this, 'replace_gallery' ), 5 );
	}

	/**
	 * Swap out the default gallery for ours (only if auto-insert is enabled).
	 */
	public function replace_gallery() {
		if ( 'yes' !== $this->settings['auto_insert'] ) {
			return;
		}
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		add_action( 'woocommerce_before_single_product_summary', array( $this, 'render_gallery' ), 20 );
	}

	/**
	 * Enqueue Swiper + our CSS/JS. Called automatically on single product pages,
	 * and also triggered manually by the shortcode when used on other page types.
	 */
	public function enqueue_assets() {
		if ( function_exists( 'is_product' ) && is_product() ) {
			$this->do_enqueue();
			return;
		}
	}

	/**
	 * Actually register/enqueue the assets (idempotent - safe to call more than once).
	 */
	public function do_enqueue() {
		wp_enqueue_style( 'pgs-swiper', PGS_WOO_URL . 'assets/lib/swiper/swiper-bundle.min.css', array(), PGS_WOO_VERSION );
		wp_enqueue_script( 'pgs-swiper', PGS_WOO_URL . 'assets/lib/swiper/swiper-bundle.min.js', array(), PGS_WOO_VERSION, true );

		wp_enqueue_style( 'pgs-woo-frontend', PGS_WOO_URL . 'assets/css/pgs-frontend.css', array( 'pgs-swiper' ), PGS_WOO_VERSION );
		wp_enqueue_script( 'pgs-woo-frontend', PGS_WOO_URL . 'assets/js/pgs-frontend.js', array( 'pgs-swiper' ), PGS_WOO_VERSION, true );

		wp_localize_script(
			'pgs-woo-frontend',
			'PGS_WOO',
			array(
				'breakpointMobile' => 767,
			)
		);
	}

	/**
	 * Return the gallery markup as a string (used by shortcode, etc).
	 *
	 * @param int|null    $product_id      Optional explicit product ID.
	 * @param string|null $layout_override Optional forced layout key.
	 * @return string
	 */
	public function get_gallery_html( $product_id = null, $layout_override = null ) {
		ob_start();
		$this->render_gallery( $product_id, $layout_override );
		return ob_get_clean();
	}

	/**
	 * Render the custom gallery markup.
	 *
	 * @param int|null    $product_id      Optional explicit product ID (defaults to global $product / current post).
	 * @param string|null $layout_override Optional forced layout key, bypassing global/per-product settings.
	 */
	public function render_gallery( $product_id = null, $layout_override = null ) {
		if ( $product_id ) {
			$product = wc_get_product( $product_id );
		} else {
			global $product;
			if ( ! $product instanceof WC_Product ) {
				$product = wc_get_product( get_the_ID() );
			}
		}
		if ( ! $product ) {
			return;
		}

		$attachment_ids = $product->get_gallery_image_ids();
		$main_image_id  = $product->get_image_id();

		if ( $main_image_id ) {
			array_unshift( $attachment_ids, $main_image_id );
		}
		$attachment_ids = array_unique( array_filter( $attachment_ids ) );

		if ( empty( $attachment_ids ) ) {
			// Fallback to placeholder, matching WooCommerce default behaviour.
			echo '<div class="pgs-woo-gallery pgs-layout-normal"><div class="pgs-main-swiper swiper"><div class="swiper-wrapper"><div class="swiper-slide">';
			echo wc_placeholder_img( 'woocommerce_single' ); // phpcs:ignore
			echo '</div></div></div></div>';
			return;
		}

		$layout = $layout_override && array_key_exists( $layout_override, pgs_woo_get_layouts() )
			? $layout_override
			: PGS_Product_Meta::get_layout_for_product( $product->get_id(), $this->settings['layout'] );
		$mobile_layout = $this->settings['mobile_layout'];

		$wrapper_classes = array(
			'pgs-woo-gallery',
			'pgs-layout-' . sanitize_html_class( $layout ),
			'pgs-mobile-layout-' . sanitize_html_class( $mobile_layout ),
		);

		$has_thumbs = 'normal' !== $layout;

		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
			data-layout="<?php echo esc_attr( $layout ); ?>"
			data-mobile-layout="<?php echo esc_attr( $mobile_layout ); ?>"
			data-loop="<?php echo esc_attr( $this->settings['loop'] ); ?>"
			data-autoplay="<?php echo esc_attr( $this->settings['autoplay'] ); ?>"
			data-autoplay-delay="<?php echo esc_attr( $this->settings['autoplay_delay'] ); ?>"
			data-zoom="<?php echo esc_attr( $this->settings['zoom'] ); ?>"
			data-arrows="<?php echo esc_attr( $this->settings['main_nav_arrows'] ); ?>"
			data-pagination="<?php echo esc_attr( $this->settings['show_pagination'] ); ?>"
			data-thumbs-count="<?php echo esc_attr( $this->settings['thumbs_count'] ); ?>"
			data-thumb-size="<?php echo esc_attr( $this->settings['thumb_size'] ); ?>"
			data-gap="<?php echo esc_attr( $this->settings['gap'] ); ?>"
		>

			<div class="pgs-main-wrap">
				<div class="pgs-main-swiper swiper">
					<div class="swiper-wrapper">
						<?php foreach ( $attachment_ids as $attachment_id ) : ?>
							<div class="swiper-slide">
								<div class="pgs-zoom-container swiper-zoom-container">
									<?php
									echo wp_get_attachment_image(
										$attachment_id,
										'woocommerce_single',
										false,
										array(
											'class'    => 'pgs-main-image',
											'data-src' => wp_get_attachment_image_url( $attachment_id, 'full' ),
										)
									);
									?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( 'yes' === $this->settings['main_nav_arrows'] ) : ?>
						<div class="pgs-main-next swiper-button-next"></div>
						<div class="pgs-main-prev swiper-button-prev"></div>
					<?php endif; ?>
					<?php if ( 'yes' === $this->settings['show_pagination'] ) : ?>
						<div class="pgs-main-pagination swiper-pagination"></div>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $has_thumbs && count( $attachment_ids ) > 1 ) : ?>
				<div class="pgs-thumbs-wrap">
					<div class="pgs-thumb-swiper swiper">
						<div class="swiper-wrapper">
							<?php foreach ( $attachment_ids as $attachment_id ) : ?>
								<div class="swiper-slide pgs-thumb-slide">
									<?php
									echo wp_get_attachment_image(
										$attachment_id,
										'woocommerce_gallery_thumbnail',
										false,
										array( 'class' => 'pgs-thumb-image' )
									);
									?>
								</div>
							<?php endforeach; ?>
						</div>
						<?php if ( 'yes' === $this->settings['thumb_nav_arrows'] ) : ?>
							<div class="pgs-thumb-next swiper-button-next"></div>
							<div class="pgs-thumb-prev swiper-button-prev"></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

		</div>
		<?php
	}
}
