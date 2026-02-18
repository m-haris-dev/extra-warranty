<?php

if (!defined('ABSPATH')) {
	exit;
}

final class EWM_Discount_Rule {

	private static $meta_key = '';

	public static function init($meta_key) {
		self::$meta_key = (string) $meta_key;
		add_action('woocommerce_cart_calculate_fees', [__CLASS__, 'apply_discount'], 20);
	}

	public static function apply_discount($cart) {
		if (is_admin() && !defined('DOING_AJAX')) {
			return;
		}

		if (!$cart || $cart->is_empty()) {
			return;
		}

		$discount_base = 0;

		foreach ($cart->get_cart() as $cart_item) {
			if (empty($cart_item['data']) || !($cart_item['data'] instanceof WC_Product)) {
				continue;
			}

			$months = absint($cart_item['data']->get_meta(self::$meta_key));
			if ($months <= 12) {
				continue;
			}

			$line_subtotal = isset($cart_item['line_subtotal']) ? (float) $cart_item['line_subtotal'] : 0;
			$discount_base += $line_subtotal;
		}

		if ($discount_base <= 0) {
			return;
		}

		$discount = round($discount_base * 0.10, wc_get_price_decimals());
		if ($discount <= 0) {
			return;
		}

		$cart->add_fee(__('Extra Warranty Discount (10%)', 'extra-warranty-ewm'), -$discount, false);
	}
}
