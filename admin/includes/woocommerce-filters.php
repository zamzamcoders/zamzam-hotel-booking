<?php
namespace Zamhb\Admin\Integrations\WooCommerce;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class Zamhb_WooCommerce_Filters {

	/**
	 * Register WooCommerce filters and actions.
	 *
	 * @since 1.0.0
	 */
	public static function register() {
		add_filter( 'woocommerce_product_get_permalink', __CLASS__ . '::change_product_permalink', 10, 2 );
		add_filter( 'post_type_link', __CLASS__ . '::custom_product_permalink', 10, 2 );
		add_filter( 'woocommerce_cart_item_permalink', __CLASS__ . '::cart_item_permalink', 10, 3 );
		add_filter( 'woocommerce_cart_item_name', __CLASS__ . '::cart_item_name', 10, 3 );
		add_filter( 'woocommerce_order_item_permalink', __CLASS__ . '::order_item_permalink', 10, 3 );
		add_action( 'woocommerce_product_query', __CLASS__ . '::hide_products_with_accommodation_id' );
		add_filter( 'woocommerce_related_products', __CLASS__ . '::remove_related_products_with_accommodation_id', 10, 3 );
		add_action( 'wp', __CLASS__ . '::remove_default_coupon_form' );
		add_action( 'woocommerce_review_order_before_payment', __CLASS__ . '::render_order_review_actions', 10 );
		add_action( 'woocommerce_thankyou', __CLASS__ . '::remove_order_again_button', 1 );
		add_filter( 'woocommerce_enable_order_notes_field', __CLASS__ . '::enable_order_notes_field' );
		add_filter( 'woocommerce_checkout_fields', __CLASS__ . '::filter_checkout_fields', 20 );
	}

	/**
	 * Change product permalink to accommodation permalink at shop page.
	 *
	 * @param string $url    Product permalink.
	 * @param object $product WC_Product object.
	 * @return string
	 * @since 1.0.0
	 */
	public static function change_product_permalink( $url, $product ) {
		if ( ! $product || ! is_object( $product ) ) {
			return $url;
		}

		$accomodation_id = get_post_meta( $product->get_id(), '_accomodation_id', true );
		$accomodation_permalink = get_permalink( $accomodation_id );

		if ( ! empty( $accomodation_id ) && $accomodation_permalink ) {
			return $accomodation_permalink;
		}

		return $url;
	}

	/**
	 * Custom product permalink for post_type_link filter.
	 *
	 * @param string $url Permalink.
	 * @param object $post Post object.
	 * @return string
	 * @since 1.0.0
	 */
	public static function custom_product_permalink( $url, $post ) {
		if ( ! $post || ! is_object( $post ) || $post->post_type !== 'product' ) {
			return $url;
		}

		$accomodation_id = get_post_meta( $post->ID, '_accomodation_id', true );

		if ( ! empty( $accomodation_id ) ) {
			// Temporarily remove the filter to prevent infinite loop
			remove_filter( 'post_type_link', __CLASS__ . '::custom_product_permalink', 10 );

			$accomodation_permalink = get_permalink( $accomodation_id );

			// Add the filter back
			add_filter( 'post_type_link', __CLASS__ . '::custom_product_permalink', 10, 2 );

			if ( $accomodation_permalink ) {
				return $accomodation_permalink;
			}
		}

		return $url;
	}

	/**
	 * Change product permalink to accommodation permalink at cart table.
	 *
	 * @param string $url          Permalink.
	 * @param array  $cart_item    Cart item data.
	 * @param string $cart_item_key Cart item key.
	 * @return string
	 * @since 1.0.0
	 */
	public static function cart_item_permalink( $url, $cart_item, $cart_item_key ) {
		if ( ! isset( $cart_item['product_id'] ) || empty( $cart_item['product_id'] ) ) {
			return $url;
		}

		$accomodation_id = get_post_meta( $cart_item['product_id'], '_accomodation_id', true );
		$accomodation_permalink = get_permalink( $accomodation_id );

		if ( ! empty( $accomodation_id ) && $accomodation_permalink ) {
			return $accomodation_permalink;
		}

		return $url;
	}

	/**
	 * Change product permalink to accommodation permalink at checkout page.
	 *
	 * @param string $name      Product name.
	 * @param array  $cart_item Cart item data.
	 * @param string $cart_item_key Cart item key.
	 * @return string
	 * @since 1.0.0
	 */
	public static function cart_item_name( $name, $cart_item, $cart_item_key ) {
		if ( ! isset( $cart_item['product_id'] ) || empty( $cart_item['product_id'] ) || ! isset( $cart_item['data'] ) ) {
			return $name;
		}

		$accomodation_id = get_post_meta( $cart_item['product_id'], '_accomodation_id', true );
		$accomodation_permalink = get_permalink( $accomodation_id );

		if ( ! empty( $accomodation_id ) && $accomodation_permalink ) {
			$product_name = $cart_item['data']->get_name();

			return '<a href="' . esc_url( $accomodation_permalink ) . '">' . esc_html( $product_name ) . '</a>';
		}

		return $name;
	}

	/**
	 * Change product permalink to accommodation permalink at order page.
	 *
	 * @param string $url Permalink.
	 * @param object $item Order item object.
	 * @param object $order WC_Order object.
	 * @return string
	 * @since 1.0.0
	 */
	public static function order_item_permalink( $url, $item, $order ) {
		if ( ! $item || ! is_object( $item ) ) {
			return $url;
		}

		$product_id = $item->get_product_id();
		if ( ! $product_id ) {
			return $url;
		}

		$accomodation_id = get_post_meta( $product_id, '_accomodation_id', true );
		$accomodation_permalink = get_permalink( $accomodation_id );

		if ( ! empty( $accomodation_id ) && $accomodation_permalink ) {
			return $accomodation_permalink;
		}

		return $url;
	}

	/**
	 * Hide from WooCommerce product query products with accommodation ID meta.
	 *
	 * @param object $q WP_Query object.
	 * @since 1.0.0
	 */
	public static function hide_products_with_accommodation_id( $q ) {
		$meta_query = $q->get( 'meta_query' );

		$meta_query[] = array(
			'key'     => '_accomodation_id',
			'compare' => 'NOT EXISTS',
		);

		$q->set( 'meta_query', $meta_query );
	}

	/**
	 * Remove related products that have accommodation ID meta.
	 *
	 * @param array  $related_posts Related product IDs.
	 * @param int    $product_id    Product ID.
	 * @param array  $args          Query args.
	 * @return array
	 * @since 1.0.0
	 */
	public static function remove_related_products_with_accommodation_id( $related_posts, $product_id, $args ) {
		$filtered = [];

		foreach ( $related_posts as $related_product_id ) {
			$accommodation_id = get_post_meta( $related_product_id, '_accomodation_id', true );

			if ( empty( $accommodation_id ) ) {
				$filtered[] = $related_product_id;
			}
		}

		return $filtered;
	}

	/**
	 * Remove default WooCommerce coupon form on wp action.
	 *
	 * @since 1.0.0
	 */
	public static function remove_default_coupon_form() {
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
	}

	/**
	 * Render custom order review actions before payment.
	 *
	 * @since 1.0.0
	 */
	public static function render_order_review_actions() {
		$archive_url = get_post_type_archive_link( 'zamhb_accomodation' );
		?>
		<div class="zamhb-order-review-actions">
			<div class="zamhb-order-review-actions__left">
				<?php if ( $archive_url ) : ?>
				<a href="<?php echo esc_url( $archive_url ); ?>" class="button zamhb-add-more-btn">
					<?php esc_html_e( 'Add more accommodation', 'zamzam-hotel-booking' ); ?>
				</a>
				<?php endif; ?>
			</div>
			<div class="zamhb-order-review-actions__right">
				<?php if ( wc_coupons_enabled() ) : ?>
				<div class="zamhb-coupon-wrap">
					<p class="zamhb-coupon-toggle">
						<?php esc_html_e( 'Have a coupon?', 'zamzam-hotel-booking' ); ?>
						<a href="#" class="zamhb-showcoupon"><?php esc_html_e( 'Click here to enter your code', 'zamzam-hotel-booking' ); ?></a>
					</p>
					<div class="zamhb-coupon-fields" style="display:none;">
						<p class="form-row">
							<input type="text" class="zamhb-coupon-code input-text" placeholder="<?php esc_attr_e( 'Coupon code', 'zamzam-hotel-booking' ); ?>" />
							<button type="button" class="zamhb-apply-coupon button"><?php esc_html_e( 'Apply coupon', 'zamzam-hotel-booking' ); ?></button>
						</p>
						<div class="zamhb-coupon-message"></div>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Remove "Order again" button from WooCommerce Thank You page.
	 *
	 * @param int $order_id Order ID.
	 * @since 1.0.0
	 */
	public static function remove_order_again_button( $order_id ) {
		remove_action( 'woocommerce_order_details_after_order_table', 'woocommerce_order_again_button', 10 );
	}

	/**
	 * Filter WooCommerce enable order notes field based on plugin settings.
	 *
	 * @param bool $enabled Whether order notes field is enabled.
	 * @return bool
	 * @since 1.0.0
	 */
	public static function enable_order_notes_field( $enabled ) {
		$settings = get_option( 'zamhb_settings', array() );

		if ( empty( $settings['checkout-additional-fields'] ) ) {
			return false;
		}

		return $enabled;
	}

	/**
	 * Filter checkout fields based on plugin settings.
	 *
	 * @param array $fields Checkout fields array.
	 * @return array
	 * @since 1.0.0
	 */
	public static function filter_checkout_fields( $fields ) {
		$settings = get_option( 'zamhb_settings', array() );

		// Rename address labels
		if ( isset( $fields['billing']['billing_address_1']['label'] ) ) {
			$fields['billing']['billing_address_1']['label'] = __( 'Address', 'zamzam-hotel-booking' );
		}
		if ( isset( $fields['shipping']['shipping_address_1']['label'] ) ) {
			$fields['shipping']['shipping_address_1']['label'] = __( 'Address', 'zamzam-hotel-booking' );
		}

		// Billing fields
		$allowed_billing = isset( $settings['checkout-billing-fields'] ) ? (array) $settings['checkout-billing-fields'] : null;
		if ( is_array( $allowed_billing ) && ! empty( $allowed_billing ) ) {
			foreach ( array_keys( $fields['billing'] ?? array() ) as $key ) {
				if ( ! in_array( $key, $allowed_billing, true ) ) {
					unset( $fields['billing'][ $key ] );
				}
			}
		}

		// Shipping fields
		$allowed_shipping = isset( $settings['checkout-shipping-fields'] ) ? (array) $settings['checkout-shipping-fields'] : null;
		if ( is_array( $allowed_shipping ) && ! empty( $allowed_shipping ) ) {
			foreach ( array_keys( $fields['shipping'] ?? array() ) as $key ) {
				if ( ! in_array( $key, $allowed_shipping, true ) ) {
					unset( $fields['shipping'][ $key ] );
				}
			}
		}

		// Additional information section
		$additional_enabled = ! empty( $settings['checkout-additional-fields'] );
		if ( ! $additional_enabled ) {
			$fields['order'] = array();
		} elseif ( isset( $settings['checkout-order-notes'] ) && ! $settings['checkout-order-notes'] ) {
			unset( $fields['order']['order_comments'] );
		}

		return $fields;
	}
}
