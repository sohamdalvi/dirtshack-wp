<?php

/**
* WPBakery Page Builder Ohio Process Steps shortcode
*/

add_shortcode( 'ohio_process_steps', 'ohio_process_steps_func' );

function ohio_process_steps_func( $atts, $content = null ) {
	if ( isset( $atts ) && is_array( $atts ) ) extract( $atts );

	// Default values, parsing and filtering
	$layout = isset( $layout ) ? OhioExtraFilter::string( $layout, 'string', 'dividers' ) : 'dividers';
	$label = isset( $label ) ? OhioExtraFilter::string( $label, 'string', '' ) : __( 'Step', 'ohio-extra' );
	$active_step = ( isset( $active_step ) && trim( $active_step ) !== '' ) ? max( 0, intval( $active_step ) ) : 1; // 0 keeps every step closed until hovered
	$heading_tag = OhioExtraFilter::headingTag( isset( $heading_tag ) ? $heading_tag : 'h4', 'h4', true );
	$step_min_height = isset( $step_min_height ) ? OhioExtraFilter::string( $step_min_height, 'attr', '' ) : '';
	$step_min_height_mobile = isset( $step_min_height_mobile ) ? OhioExtraFilter::string( $step_min_height_mobile, 'attr', '' ) : '';
	$steps_gap = isset( $steps_gap ) ? OhioExtraFilter::string( $steps_gap, 'attr', '' ) : '';
	$content_gap = isset( $content_gap ) ? OhioExtraFilter::string( $content_gap, 'attr', '' ) : '';
	$step_corners = isset( $step_corners ) ? OhioExtraFilter::string( $step_corners, 'attr', '' ) : '';

	$title_color = isset( $title_color ) ? OhioExtraFilter::string( $title_color ) : false;
	$title_typo = isset( $title_typo ) ? OhioExtraFilter::string( $title_typo ) : false;
	$label_color = isset( $label_color ) ? OhioExtraFilter::string( $label_color ) : false;
	$counter_color = isset( $counter_color ) ? OhioExtraFilter::string( $counter_color ) : false;
	$label_typo = isset( $label_typo ) ? OhioExtraFilter::string( $label_typo ) : false;
	$title_active_color = isset( $title_active_color ) ? OhioExtraFilter::string( $title_active_color ) : false;
	$label_active_color = isset( $label_active_color ) ? OhioExtraFilter::string( $label_active_color ) : false;
	$counter_active_color = isset( $counter_active_color ) ? OhioExtraFilter::string( $counter_active_color ) : false;
	$content_color = isset( $content_color ) ? OhioExtraFilter::string( $content_color ) : false;
	$content_typo = isset( $content_typo ) ? OhioExtraFilter::string( $content_typo ) : false;
	$divider_color = isset( $divider_color ) ? OhioExtraFilter::string( $divider_color ) : false;
	$step_bg_color = isset( $step_bg_color ) ? OhioExtraFilter::string( $step_bg_color ) : false;
	$step_active_bg_color = isset( $step_active_bg_color ) ? OhioExtraFilter::string( $step_active_bg_color ) : false;

	// Design options
	$content_styles = isset( $content_styles ) ? OhioExtraFilter::string( $content_styles ) : false;
	$content_styles_str = strpos( $content_styles, "{" );
	$content_styles_css = substr( $content_styles, $content_styles_str );

	// Appear effect
	$appearance_effect = isset( $appearance_effect ) ? OhioExtraFilter::string( $appearance_effect, 'attr', 'none' ) : 'none';
	$appearance_once = isset( $appearance_once ) ? OhioExtraFilter::boolean( $appearance_once ) : true;
	$appearance_duration = isset( $appearance_duration ) ? OhioExtraFilter::string( $appearance_duration, 'attr', false ) : false;
	$appearance_delay = isset( $appearance_delay ) ? OhioExtraFilter::string( $appearance_delay, 'attr', false ) : false;

	$animation_attrs = '';
	if ( $appearance_effect != 'none' ) {
		OhioHelper::add_required_script( 'aos' );
		$animation_attrs .= ' data-aos=' . esc_attr( $appearance_effect ) . '';
	}
	if ( !$appearance_once ) {
		$animation_attrs .= ' data-aos-once=true';
	}
	if ( !empty( $appearance_duration ) ) {
		$animation_attrs .= ' data-aos-duration=' . intval( $appearance_duration ) . '';
	}
	if ( !empty( $appearance_delay ) ) {
		$animation_attrs .= ' data-aos-delay=' . intval( $appearance_delay ) . '';
	}

	// Wrapper ID
	$wrapper_id = uniqid( 'ohio-custom-' );

	// Wrapper classes
	$wrapper_classes = ( $layout === 'boxed' ) ? ' -boxed' : ' -dividers';
	$wrapper_classes .= isset( $css_class ) ? ' ' . OhioExtraFilter::string( $css_class, 'attr', '' ) : '';

	$dark_mode_scheme = isset( $dark_mode_scheme ) ? OhioExtraFilter::string( $dark_mode_scheme, 'string', 'none' ) : 'none';
	if ( 'light' === $dark_mode_scheme ) {
		$wrapper_classes .= ' clb__dark_mode_light';
	} elseif ( 'dark' === $dark_mode_scheme ) {
		$wrapper_classes .= ' clb__dark_mode_black';
	}

	/**
	* Assembling styles
	*/

	$_style_block = '';

	$typo_blocks = array(
		' .process-steps-title' => $title_typo,
		' .process-steps-label' => $label_typo,
		' .process-steps-content' => $content_typo,
	);

	foreach ( $typo_blocks as $_target => $_typo_value ) {
		$_block_typo = OhioExtraParser::VC_typo_to_CSS( $_typo_value );
		OhioExtraParser::VC_typo_custom_font( $_typo_value );

		if ( $_block_typo ) {
			$_selector = '#' . $wrapper_id . $_target . '{';
			if ( !empty( $_block_typo['desktop'] ) ) {
				$_style_block .= $_selector . $_block_typo['desktop'] . '}';
			}
			if ( !empty( $_block_typo['tablet'] ) ) {
				$_style_block .= '@media screen and (min-width: 769px) and (max-width: 1180px){';
				$_style_block .= $_selector . $_block_typo['tablet'] . '}';
				$_style_block .= '}';
			}
			if ( !empty( $_block_typo['mobile'] ) ) {
				$_style_block .= '@media screen and (max-width: 768px){';
				$_style_block .= $_selector . $_block_typo['mobile'] . '}';
				$_style_block .= '}';
			}
		}
	}

	$color_blocks = array(
		array( $title_color, '#' . $wrapper_id . ' .process-steps-title', 'color' ),
		array( $label_color, '#' . $wrapper_id . ' .process-steps-label-text', 'color' ),
		array( $counter_color, '#' . $wrapper_id . ' .process-steps-counter', 'color' ),
		array( $title_active_color, '#' . $wrapper_id . ' .process-steps-item.active .process-steps-title', 'color' ),
		array( $label_active_color, '#' . $wrapper_id . ' .process-steps-item.active .process-steps-label-text', 'color' ),
		array( $counter_active_color, '#' . $wrapper_id . ' .process-steps-item.active .process-steps-counter', 'color' ),
		array( $content_color, '#' . $wrapper_id . ' .process-steps-content', 'color' ),
		array( $divider_color, '#' . $wrapper_id . '.-dividers .process-steps-item', 'border-color' ),
		array( $step_bg_color, 'body:not(.dark-scheme) #' . $wrapper_id . ' .process-steps-item', 'background-color' ),
		array( $step_active_bg_color, 'body:not(.dark-scheme) #' . $wrapper_id . ' .process-steps-item.active', 'background-color' ),
	);

	foreach ( $color_blocks as $_color_block ) {
		$_color = OhioExtraParser::VC_color_to_CSS( $_color_block[0], '{{color}}' );
		if ( $_color ) {
			$_style_block .= $_color_block[1] . '{' . $_color_block[2] . ':' . $_color . ';}';
		}
	}

	if ( $step_min_height ) {
		$_style_block .= '#' . $wrapper_id . ' .process-steps-item{min-height:' . $step_min_height . ';}';
	}

	if ( $step_min_height_mobile !== '' ) {
		$_style_block .= '@media screen and (max-width: 768px){';
		$_style_block .= '#' . $wrapper_id . ' .process-steps-item{min-height:' . $step_min_height_mobile . ';}';
		$_style_block .= '}';
	}

	if ( $step_corners !== '' ) {
		$_style_block .= '#' . $wrapper_id . '.-boxed .process-steps-item{border-radius:' . $step_corners . ';}';
	}

	if ( $steps_gap !== '' ) {
		$_style_block .= '#' . $wrapper_id . '{--clb-process-steps-gap:' . $steps_gap . ';}';
	}

	if ( $content_gap !== '' ) {
		$_style_block .= '#' . $wrapper_id . '{--clb-process-steps-item-gap:' . $content_gap . ';}';
	}

	if ( $content_styles_css ) {
		$_style_block .= '#' . $wrapper_id . $content_styles_css;
	}

	OhioLayout::append_to_shortcodes_css_buffer( $_style_block );

	// Shared state for the inner Step shortcodes (a stack, so nested Process Steps keep their own counters)
	if ( !isset( $GLOBALS['ohio_process_steps_stack'] ) ) {
		$GLOBALS['ohio_process_steps_stack'] = array();
	}
	$GLOBALS['ohio_process_steps_stack'][] = array(
		'index' => 0,
		'active' => $active_step,
		'label' => $label,
		'heading_tag' => $heading_tag,
	);

	$steps_html = do_shortcode( $content );

	array_pop( $GLOBALS['ohio_process_steps_stack'] );

	ob_start();
	include( plugin_dir_path( __FILE__ ) . 'process_steps__view.php' );
	return ob_get_clean();
}
