<?php

/**
 * Demo export: first Slider Revolution slider
 * {site}/wp-admin/admin-post.php?action=ohio_export_rev_sliders – logged-in administrators, or the demo builder with the export key
 */
ohio_extra_register_demo_export( 'rev_sliders', function () {
	ohio_extra_demo_export_check();

	global $wpdb;

	if ( !defined( 'RS_PLUGIN_PATH' ) ) ohio_extra_demo_export_output( __( 'No active Slider Revolution found', 'ohio-extra' ) );

	require_once( RS_PLUGIN_PATH . 'admin/includes/export.class.php' );

	$data = $wpdb->get_results( 'SELECT id FROM ' . $wpdb->prefix . 'revslider_sliders LIMIT 1;' );
	if ( empty($data) ) ohio_extra_demo_export_output( __( 'No Sliders to export', 'ohio-extra' ) );

	$slider = new RevSliderSliderExport();
	ohio_extra_demo_export_output( $slider->export_slider($data[0]->id) );
} );
