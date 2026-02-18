<?php
/**
 * Plugin Name: Extra Warranty (EWM)
 * Description: Adds an "Extra Warranty Months" field to WooCommerce products, displays it on product and cart pages, and applies a 10% discount when warranty is above 12 months.
 * Version: 1.0.0
 * Author: Muhammad Haris
 * Requires Plugins: woocommerce
 * Text Domain: extra-warranty-ewm
 */

if (!defined('ABSPATH')) {
	exit;
}

final class EWM_Extra_Warranty_Plugin {

	const VERSION  = '1.0.0';
	const META_KEY = '_ewm_extra_warranty_months';

	private static $instance = null;

	public static function instance() {
		if (null === self::$instance) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action('plugins_loaded', [$this, 'boot']);
	}

	public function boot() {
		if (!class_exists('WooCommerce')) {
			return;
		}

		$this->includes();

		EWM_Admin_Product_Field::init(self::META_KEY);
		EWM_Frontend_Display::init(self::META_KEY);
		EWM_Discount_Rule::init(self::META_KEY);
	}

	private function includes() {
		require_once plugin_dir_path(__FILE__) . 'includes/class-ewm-admin-product-field.php';
		require_once plugin_dir_path(__FILE__) . 'includes/class-ewm-frontend-display.php';
		require_once plugin_dir_path(__FILE__) . 'includes/class-ewm-discount-rule.php';
	}
}

EWM_Extra_Warranty_Plugin::instance();
