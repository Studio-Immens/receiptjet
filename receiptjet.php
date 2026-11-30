<?php
/**
 * @package           ReceiptJet
 * @author            Studio Immens
 * @link              https://studioimmens.com
 *
 * @wordpress-plugin
 * Plugin Name:       ReceiptJet - POS Receipt & Thermal Printer for WooCommerce
 * Plugin URI:        https://studioimmens.com/receiptjet
 * Description:       Generate professional, customizable POS receipts for WooCommerce orders. Perfect for retail stores, restaurants, and thermal printers.
 * Version:           1.0.5
 * Author:            Studio Immens
 * Author URI:        https://studioimmens.com
 * Text Domain:       receiptjet
 * Domain Path:       /languages
 * License:           GPL v3 or later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Requires Plugins:  woocommerce
 * Requires at least: 5.8
 * Tested up to:      7.0
 * WC requires at least: 6.0
 * WC tested up to:   9.0
 */

defined( 'ABSPATH' ) || exit;

define( 'RECEIPTJET_VERSION', '1.0.4' );
define( 'RECEIPTJET_FILE', __FILE__ );
define( 'RECEIPTJET_PATH', plugin_dir_path( __FILE__ ) );
define( 'RECEIPTJET_URL', plugin_dir_url( __FILE__ ) );
define( 'RECEIPTJET_BASENAME', plugin_basename( __FILE__ ) );

spl_autoload_register( function ( $class ) {
    $prefix = 'ReceiptJet_';
    if ( strncmp( $prefix, $class, strlen( $prefix ) ) !== 0 ) {
        return;
    }
    $class_name = str_replace( $prefix, '', $class );
    $file       = RECEIPTJET_PATH . 'includes/class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';
    if ( file_exists( $file ) ) {
        require_once $file;
    }
} );

add_action( 'plugins_loaded', 'receiptjet_init' );

function receiptjet_init() {
    load_plugin_textdomain( 'receiptjet', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

    if ( !class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'receiptjet_woocommerce_missing_notice' );
        return;
    }
    ReceiptJet_Main::instance();
}

function receiptjet_woocommerce_missing_notice() {
    ?>
    <div class="notice notice-error">
        <p><?php esc_html_e( 'ReceiptJet requires WooCommerce to be installed and active.', 'receiptjet' ); ?></p>
    </div>
    <?php
}

// Link documentazione nella pagina plugin
add_filter( 'plugin_row_meta', function ( $meta, $file ) {
    if ( RECEIPTJET_BASENAME === $file ) {
        $meta[] = '<a href="https://docs.studioimmens.com/receiptjet/" target="_blank" rel="noopener">' . esc_html__( 'Documentation', 'receiptjet' ) . '</a>';
    }
    return $meta;
}, 10, 2 );
