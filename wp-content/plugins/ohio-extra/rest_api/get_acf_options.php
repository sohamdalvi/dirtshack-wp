<?php

/**
 * Demo export: Theme Settings values
 * {site}/wp-admin/admin-post.php?action=ohio_export_acf_options – logged-in administrators, or the demo builder with the export key
 */
ohio_extra_register_demo_export( 'acf_options', function () {
	ohio_extra_demo_export_check();

	global $wpdb;

	$options = $wpdb->get_results( 'SELECT option_name, option_value FROM ' . $wpdb->options .' WHERE option_name LIKE "%options_global%" AND option_name NOT LIKE "%_google_maps_api_key"' );
	ohio_extra_demo_export_output( json_encode( $options ) );
} );
