=== ReceiptJet - POS Receipt & Thermal Printer for WooCommerce ===
Contributors: studioimmens
Tags: woocommerce receipt, pos receipt, thermal printer, order print, receipt printer, kitchen printer, restaurant printing
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.4
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Requires Plugins: woocommerce
WC requires at least: 6.0
WC tested up to: 9.0

Generate professional, customizable POS receipts for WooCommerce orders. Perfect for retail stores, restaurants, bars, and thermal printers.

== Description ==

ReceiptJet transforms your WooCommerce orders into clean, professional POS receipts ready for printing. Whether you run a retail store, restaurant, bar, or any physical business using WooCommerce as your POS system, ReceiptJet gives you and your customers a polished receipt in seconds.

= Features =

* **One-click printing** - Print receipts directly from the WooCommerce order list or order detail page
* **Bulk printing** - Select and print multiple receipts at once
* **Frontend printing** - Customers can print receipts from the Thank You page and My Account area
* **Customizable logo** - Upload your business logo to appear on every receipt
* **Custom header/footer text** - Add promotional messages, thank you notes, or legal information
* **Configurable columns** - Choose which columns to display (ID, Quantity, Product Name, Total)
* **Product name truncation** - Set a character limit for product names (ideal for thermal printers)
* **Paper width support** - Compatible with 80mm and 58mm thermal paper
* **Shortcode support** - Use `[receiptjet_receipt]` anywhere on your site
* **HPOS compatible** - Full support for WooCommerce High-Performance Order Storage
* **Print preview** - Preview receipts before printing
* **Auto-print rules** - Automatically print receipts when orders are placed or status changes
* **Multi-user queue** - Print jobs are queued and delivered to assigned staff browsers
* **Translation ready** - English and Italian included

= Perfect For =

* Retail stores using WooCommerce as POS
* Restaurants and bars using table management plugins
* Coffee shops and cafes
* Pop-up shops and market stalls
* Any WooCommerce store wanting professional receipts

= Integration =

ReceiptJet integrates seamlessly with Studio Immens Quick Order for restaurant table management. The PRO version adds direct ESC/POS printing to thermal printers over network, USB, or serial connection.

== Installation ==

1. Go to Plugins > Add New in your WordPress admin
2. Search for "ReceiptJet"
3. Click Install Now, then Activate
4. Go to WooCommerce > ReceiptJet to configure your settings
5. Upload your logo and customize header/footer text
6. Create printers and auto-print rules under WooCommerce > Printers
7. Start printing receipts directly from your order pages

== Frequently Asked Questions ==

= Do I need any other plugin? =

No. ReceiptJet works standalone with WooCommerce. No additional plugins required.

= Which paper sizes are supported? =

80mm and 58mm thermal paper roll sizes are supported. You can configure this in Settings.

= Can customers print receipts? =

Yes. Customers can print receipts from the order thank you page and their My Account > Orders section.

= Is it compatible with HPOS? =

Yes. ReceiptJet fully supports WooCommerce High-Performance Order Storage (HPOS).

= Can I customize the receipt? =

Yes. You can upload your logo, add header/footer text, choose which columns to display, and set the paper width.

= What is auto-print? =

Create print rules that automatically print receipts when a new order is placed or when an order status changes. Staff browsers poll for pending jobs and print them automatically.

= Does it work with Quick Order? =

Yes. ReceiptJet integrates with Studio Immens Quick Order for complete restaurant ordering and printing.

== Screenshots ==

1. WooCommerce order list with print buttons
2. Order detail page with receipt meta box
3. Settings page with all configuration options
4. Sample printed receipt preview
5. Print rules configuration for auto-printing

== Changelog ==

= 1.0.4 =
* Security: printer settings metabox now verifies edit_post before saving and validates paper width, connection type and copy count against their allowed values. Previously any posted string was stored as the paper width.
* Security: copies are clamped to the 1-10 range declared by the form.

= 1.0.1 =
* Fixed: Uninstall cleanup now removes queue table, posts, and post meta
* Fixed: Removed PRO upsell labels from dropdowns for WordPress.org compliance
* Improved: Enhanced compatibility with Quick Order PRO for automatic printing
* Added: `get_pending_for_node()` method for Print Node support

= 1.0.0 =
* Initial release
* One-click receipt printing from order admin
* Bulk printing support
* Frontend printing (thank you page, my account)
* Customizable logo, header, footer
* Configurable table columns
* 58mm and 80mm paper support
* Shortcode support
* Auto-print rules engine
* Multi-user print queue
* HPOS compatible

== Upgrade Notice ==

= 1.0.1 =
Enhanced uninstall cleanup and WordPress.org compliance fixes.
