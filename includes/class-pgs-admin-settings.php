<?php
/**
 * Admin settings page for global slider options.
 *
 * @package Product_Gallery_Slider_Woo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PGS_Admin_Settings {

	const OPTION_KEY = 'pgs_woo_settings';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
	}

	/**
	 * Add settings page under WooCommerce menu.
	 */
	public function add_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'Gallery Slider', 'pgs-woo' ),
			__( 'Gallery Slider', 'pgs-woo' ),
			'manage_woocommerce',
			'pgs-woo-settings',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Default option values.
	 */
	public static function defaults() {
		return array(
			'layout'           => 'thumb-bottom',
			'thumbs_count'     => 4,
			'autoplay'         => 'no',
			'autoplay_delay'   => 3000,
			'loop'             => 'yes',
			'zoom'             => 'yes',
			'main_nav_arrows'  => 'yes',
			'thumb_nav_arrows' => 'yes',
			'show_pagination'  => 'yes',
			'mobile_layout'    => 'thumb-bottom',
			'thumb_size'       => 80,
			'gap'              => 10,
			'auto_insert'      => 'yes',
		);
	}

	/**
	 * Get current settings merged with defaults.
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION_KEY, array() );
		return wp_parse_args( $saved, self::defaults() );
	}

	/**
	 * Register settings + fields.
	 */
	public function register_settings() {
		register_setting( 'pgs_woo_settings_group', self::OPTION_KEY, array( $this, 'sanitize' ) );
	}

	/**
	 * Sanitize submitted settings.
	 *
	 * @param array $input Raw input.
	 * @return array
	 */
	public function sanitize( $input ) {
		$defaults = self::defaults();
		$clean    = array();

		$layouts = array_keys( pgs_woo_get_layouts() );

		$clean['layout']          = in_array( $input['layout'] ?? '', $layouts, true ) ? $input['layout'] : $defaults['layout'];
		$clean['mobile_layout']   = in_array( $input['mobile_layout'] ?? '', $layouts, true ) ? $input['mobile_layout'] : $defaults['mobile_layout'];
		$clean['thumbs_count']   = max( 2, min( 10, absint( $input['thumbs_count'] ?? $defaults['thumbs_count'] ) ) );
		$clean['autoplay']        = ( isset( $input['autoplay'] ) && 'yes' === $input['autoplay'] ) ? 'yes' : 'no';
		$clean['autoplay_delay'] = max( 1000, absint( $input['autoplay_delay'] ?? $defaults['autoplay_delay'] ) );
		$clean['loop']             = ( isset( $input['loop'] ) && 'yes' === $input['loop'] ) ? 'yes' : 'no';
		$clean['zoom']             = ( isset( $input['zoom'] ) && 'yes' === $input['zoom'] ) ? 'yes' : 'no';
		$clean['main_nav_arrows'] = ( isset( $input['main_nav_arrows'] ) && 'yes' === $input['main_nav_arrows'] ) ? 'yes' : 'no';
		$clean['thumb_nav_arrows'] = ( isset( $input['thumb_nav_arrows'] ) && 'yes' === $input['thumb_nav_arrows'] ) ? 'yes' : 'no';
		$clean['show_pagination'] = ( isset( $input['show_pagination'] ) && 'yes' === $input['show_pagination'] ) ? 'yes' : 'no';
		$clean['thumb_size']      = max( 40, min( 200, absint( $input['thumb_size'] ?? $defaults['thumb_size'] ) ) );
		$clean['gap']              = max( 0, min( 50, absint( $input['gap'] ?? $defaults['gap'] ) ) );
		$clean['auto_insert']      = ( isset( $input['auto_insert'] ) && 'yes' === $input['auto_insert'] ) ? 'yes' : 'no';

		return $clean;
	}

	/**
	 * Enqueue admin CSS on our settings page + product edit screen.
	 */
	public function admin_assets( $hook ) {
		global $post_type;
		if ( 'woocommerce_page_pgs-woo-settings' === $hook || 'product' === $post_type ) {
			wp_enqueue_style( 'pgs-woo-admin', PGS_WOO_URL . 'assets/css/pgs-admin.css', array(), PGS_WOO_VERSION );
		}
	}

	/**
	 * Render the settings page.
	 */
	public function render_page() {
		$settings = self::get_settings();
		$layouts  = pgs_woo_get_layouts();
		?>
		<div class="wrap pgs-woo-settings-wrap">
			<h1><?php esc_html_e( 'Product Gallery Slider Settings', 'pgs-woo' ); ?></h1>
			<p><?php esc_html_e( 'Configure the default gallery slider behaviour for all products. You can override the layout per-product from the Product edit screen.', 'pgs-woo' ); ?></p>

			<form method="post" action="options.php">
				<?php settings_fields( 'pgs_woo_settings_group' ); ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Auto-Insert on Product Page', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[auto_insert]" value="yes" <?php checked( $settings['auto_insert'], 'yes' ); ?> />
								<?php esc_html_e( 'Automatically replace the default WooCommerce gallery on single product pages', 'pgs-woo' ); ?>
							</label>
							<p class="description">
								<?php esc_html_e( 'Turn this OFF if you prefer to place the gallery manually using the shortcode below (useful for custom page-builder layouts).', 'pgs-woo' ); ?>
								<br>
								<code>[pgs_product_gallery]</code>
								<?php esc_html_e( '— on a single product page it shows the current product automatically. You can also target a specific product: ', 'pgs-woo' ); ?>
								<code>[pgs_product_gallery id="123"]</code>
								<?php esc_html_e( 'and optionally force a layout: ', 'pgs-woo' ); ?>
								<code>[pgs_product_gallery layout="thumb-left"]</code>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pgs_layout"><?php esc_html_e( 'Default Layout (Desktop/Tablet)', 'pgs-woo' ); ?></label></th>
						<td>
							<select name="<?php echo esc_attr( self::OPTION_KEY ); ?>[layout]" id="pgs_layout">
								<?php foreach ( $layouts as $key => $label ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['layout'], $key ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'How the gallery appears on larger screens.', 'pgs-woo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pgs_mobile_layout"><?php esc_html_e( 'Layout on Mobile', 'pgs-woo' ); ?></label></th>
						<td>
							<select name="<?php echo esc_attr( self::OPTION_KEY ); ?>[mobile_layout]" id="pgs_mobile_layout">
								<?php foreach ( $layouts as $key => $label ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['mobile_layout'], $key ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Recommended: Thumbnail Slider - Bottom for small screens.', 'pgs-woo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pgs_thumbs_count"><?php esc_html_e( 'Visible Thumbnails', 'pgs-woo' ); ?></label></th>
						<td>
							<input type="number" min="2" max="10" id="pgs_thumbs_count" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[thumbs_count]" value="<?php echo esc_attr( $settings['thumbs_count'] ); ?>" class="small-text" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pgs_thumb_size"><?php esc_html_e( 'Thumbnail Size (px)', 'pgs-woo' ); ?></label></th>
						<td>
							<input type="number" min="40" max="200" id="pgs_thumb_size" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[thumb_size]" value="<?php echo esc_attr( $settings['thumb_size'] ); ?>" class="small-text" />
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="pgs_gap"><?php esc_html_e( 'Gap Between Slides (px)', 'pgs-woo' ); ?></label></th>
						<td>
							<input type="number" min="0" max="50" id="pgs_gap" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[gap]" value="<?php echo esc_attr( $settings['gap'] ); ?>" class="small-text" />
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Loop Slides', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[loop]" value="yes" <?php checked( $settings['loop'], 'yes' ); ?> />
								<?php esc_html_e( 'Enable infinite loop', 'pgs-woo' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Autoplay', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[autoplay]" value="yes" <?php checked( $settings['autoplay'], 'yes' ); ?> />
								<?php esc_html_e( 'Enable autoplay', 'pgs-woo' ); ?>
							</label>
							&nbsp;&nbsp;
							<label>
								<?php esc_html_e( 'Delay (ms):', 'pgs-woo' ); ?>
								<input type="number" min="1000" step="500" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[autoplay_delay]" value="<?php echo esc_attr( $settings['autoplay_delay'] ); ?>" class="small-text" />
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Zoom on Hover/Click', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[zoom]" value="yes" <?php checked( $settings['zoom'], 'yes' ); ?> />
								<?php esc_html_e( 'Enable image zoom on the main slide', 'pgs-woo' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Main Slider Arrows', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[main_nav_arrows]" value="yes" <?php checked( $settings['main_nav_arrows'], 'yes' ); ?> />
								<?php esc_html_e( 'Show prev/next arrows on the main image', 'pgs-woo' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Thumbnail Arrows', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[thumb_nav_arrows]" value="yes" <?php checked( $settings['thumb_nav_arrows'], 'yes' ); ?> />
								<?php esc_html_e( 'Show prev/next arrows on the thumbnail strip (all layouts: left, right, top, bottom)', 'pgs-woo' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Pagination Dots', 'pgs-woo' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[show_pagination]" value="yes" <?php checked( $settings['show_pagination'], 'yes' ); ?> />
								<?php esc_html_e( 'Show pagination dots below the main image', 'pgs-woo' ); ?>
							</label>
						</td>
					</tr>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
