<?php

/**
 * Demo export: widgets (needs the Widget Importer & Exporter plugin)
 * {site}/wp-admin/admin-post.php?action=ohio_export_widgets – logged-in administrators, or the demo builder with the export key
 */
ohio_extra_register_demo_export( 'widgets', function () {
	ohio_extra_demo_export_check();

	if ( !defined( 'WIE_PATH' ) ) ohio_extra_demo_export_output( __( 'Please enable the Widget Importer & Exporter plugin', 'ohio-extra' ) );

	require_once( WIE_PATH . '/includes/export.php' );
	require_once( WIE_PATH . '/includes/widgets.php' );

	ohio_extra_demo_export_output( wie_generate_export_data() );
} );
