<?php

/**
 * Demo export: Full WordPress export (WXR) of the demo content
 * {site}/wp-admin/admin-post.php?action=ohio_export_full_export – logged-in administrators, or the demo builder with the export key
 */
ohio_extra_register_demo_export( 'full_export', function () {
	ohio_extra_demo_export_check();

	require_once( ABSPATH . 'wp-admin/includes/export.php' );
	export_wp();
	die();
} );
