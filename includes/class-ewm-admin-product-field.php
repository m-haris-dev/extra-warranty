<?php

if (!defined('ABSPATH')) {
	exit;
}

final class EWM_Admin_Product_Field {

	private static $meta_key = '';

	public static function init($meta_key) {
		self::$meta_key = (string) $meta_key;

		add_action('woocommerce_product_options_general_product_data', [__CLASS__, 'add_field']);
		add_action('woocommerce_admin_process_product_object', [__CLASS__, 'save_field']);
	}

	public static function add_field() {
		woocommerce_wp_text_input([
			'id' => self::$meta_key,
			'label' => __('Extra Warranty Months', 'extra-warranty-ewm'),
			'desc_tip' => true,
			'description' => __('Number of extra warranty months for this product (e.g., 6, 12, 18).', 'extra-warranty-ewm'),
			'type' => 'number',
			'custom_attributes' => [
				'min' => '0',
				'step' => '1',
			],
		]);
	}

	public static function save_field($product) {
		if (!$product instanceof WC_Product) {
			return;
		}

		if (!isset($_POST[self::$meta_key])) {
			return;
		}

		$months = wc_clean(wp_unslash($_POST[self::$meta_key]));
		$months = is_numeric($months) ? absint($months) : 0;

		if ($months > 0) {
			$product->update_meta_data(self::$meta_key, $months);
		} else {
			$product->delete_meta_data(self::$meta_key);
		}
	}
}
