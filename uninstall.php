<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

delete_option( 'wooprint_settings' );
delete_option( 'wooprint_db_version' );

$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}wooprint_queue" );

$posts = get_posts( array(
	'post_type'      => array( 'wooprint_printer', 'wooprint_rule' ),
	'posts_per_page' => -1,
	'post_status'    => 'any',
) );
foreach ( $posts as $post ) {
	wp_delete_post( $post->ID, true );
}
