<?php

/**
* WPBakery Page Builder Ohio Process Steps Inner (Step) shortcode
*/

add_shortcode( 'ohio_process_steps_inner', 'ohio_process_steps_inner_func' );

function ohio_process_steps_inner_func( $atts, $content_html = '' ) {
	if ( isset( $atts ) && is_array( $atts ) ) extract( $atts );

	// Parent Process Steps state
	$parent = array(
		'index' => 0,
		'active' => 1,
		'label' => '',
		'heading_tag' => 'h4',
	);
	$stack_key = null;

	if ( !empty( $GLOBALS['ohio_process_steps_stack'] ) ) {
		$stack_key = count( $GLOBALS['ohio_process_steps_stack'] ) - 1;
		$GLOBALS['ohio_process_steps_stack'][ $stack_key ]['index']++;
		$parent = $GLOBALS['ohio_process_steps_stack'][ $stack_key ];
	}

	$title = isset( $title ) ? OhioExtraFilter::string( $title, 'string', '' ) : '';
	$is_active = ( $parent['index'] === $parent['active'] );
	$counter = ( isset( $counter ) && trim( $counter ) !== '' ) ? OhioExtraFilter::string( $counter, 'string', '' ) : '';

	// Wrapper ID
	$wrapper_id = !empty( $tab_id ) ? OhioExtraFilter::string( $tab_id, 'attr', '' ) : uniqid( 'ohio-custom-' );

	// Wrapper classes
	$wrapper_classes = $is_active ? ' active' : '';
	$wrapper_classes .= isset( $css_class ) ? ' ' . OhioExtraFilter::string( $css_class, 'attr', '' ) : '';

	// Design options
	$content_styles = isset( $content_styles ) ? OhioExtraFilter::string( $content_styles ) : false;
	if ( $content_styles ) {
		$content_styles_str = strpos( $content_styles, "{" );
		OhioLayout::append_to_shortcodes_css_buffer( '#' . $wrapper_id . substr( $content_styles, $content_styles_str ) );
	}

	$heading_tag = OhioExtraFilter::headingTag( $parent['heading_tag'], 'h4', true );
	$label = $parent['label'];

	// Handling
	$content_html = wpautop( $content_html );

	ob_start();
	include( plugin_dir_path( __FILE__ ) . 'process_steps_inner__view.php' );
	return ob_get_clean();
}
