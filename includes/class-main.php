<?php
defined( 'ABSPATH' ) || exit;

class ReceiptJet_Main {

    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->init_hooks();
    }

    private function init_hooks() {
        ReceiptJet_Settings::instance();
        ReceiptJet_Renderer::instance();
        ReceiptJet_Printer::instance();
        ReceiptJet_Rule_Engine::instance();
        ReceiptJet_Queue::instance();

        if ( is_admin() ) {
            ReceiptJet_Admin::instance();
        }

        ReceiptJet_Frontend::instance();

        add_action( 'before_woocommerce_init', array( $this, 'declare_hpos_compatibility' ) );
        add_filter( 'plugin_action_links_' . RECEIPTJET_BASENAME, array( $this, 'add_settings_link' ) );
    }

    public function declare_hpos_compatibility() {
        if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', RECEIPTJET_FILE, true );
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', RECEIPTJET_FILE, true );
        }
    }

    public function add_settings_link( $links ) {
        $settings_url = admin_url( 'admin.php?page=receiptjet-settings' );
        $links[] = '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'receiptjet' ) . '</a>';
        return $links;
    }
}
