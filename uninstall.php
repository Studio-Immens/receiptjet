<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

delete_option( 'receiptjet_settings' );
delete_option( 'receiptjet_queue_db_version' );
delete_option( 'receiptjet_error_log' );

$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}receiptjet_queue" );

$posts = get_posts( array(
	'post_type'      => array( 'receiptjet_printer', 'receiptjet_rule' ),
	'posts_per_page' => -1,
	'post_status'    => 'any',
) );
foreach ( $posts as $post ) {
	wp_delete_post( $post->ID, true );
}
