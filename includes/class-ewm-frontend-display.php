<?php

if (!defined('ABSPATH')) {
	exit;
}

final class EWM_Frontend_Display {

	private static $meta_key = '';

	public static function init($meta_key) {
		self::$meta_key = (string) $meta_key;

		add_action('woocommerce_single_product_summary', [__CLASS__, 'render_product_page'], 25);
		add_filter('woocommerce_get_item_data', [__CLASS__, 'render_cart_item_data'], 10, 2);
	}

	public static function render_product_page() {
		global $product;

		if (!$product instanceof WC_Product) {
			return;
		}

		$months = absint($product->get_meta(self::$meta_key));
		if ($months <= 0) {
			return;
		}

		echo '<div class="ewm-extra-warranty" style="margin:10px 0;">';
		echo '<strong>' . esc_html__('Extra Warranty:', 'extra-warranty-ewm') . '</strong> ';
		echo esc_html(self::months_label($months));
		echo '</div>';
	}

	public static function render_cart_item_data($item_data, $cart_item) {
		if (empty($cart_item['data']) || !($cart_item['data'] instanceof WC_Product)) {
			return $item_data;
		}

		$months = absint($cart_item['data']->get_meta(self::$meta_key));
		if ($months <= 0) {
			return $item_data;
		}

		$item_data[] = [
			'key' => __('Extra Warranty', 'extra-warranty-ewm'),
			'value' => self::months_label($months),
		];

		return $item_data;
	}

	private static function months_label($months) {
		return sprintf(
			_n('%d month', '%d months', $months, 'extra-warranty-ewm'),
			$months
		);
	}
}
