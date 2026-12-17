<?php

/**
* WPBakery Page Builder Ohio Trusted By shortcode
*/

add_shortcode( 'ohio_trusted_by', 'ohio_trusted_by_func' );

function ohio_trusted_by_func( $atts ) {
	if ( isset( $atts ) && is_array( $atts ) ) extract( $atts );

	// Default values, parsing and filtering
	$avatars = isset( $avatars ) ? OhioExtraFilter::string( $avatars, 'string', '' ) : '';
	$avatar_size = isset( $avatar_size ) ? OhioExtraFilter::string( $avatar_size, 'string', 'default' ) : 'default';
	$outline = isset( $outline ) ? OhioExtraFilter::boolean( $outline ) : false;
	$alignment = isset( $alignment ) ? OhioExtraFilter::string( $alignment, 'string', 'left' ) : 'left';
	// WPBakery leaves both cleared fields and values equal to the param default (std) out of the shortcode,
	// so Title and Subtitle have no default text – a cleared field stays empty
	$title = isset( $title ) ? OhioExtraFilter::string( $title, 'string', '' ) : '';
	$heading_tag = isset( $heading_tag ) ? OhioExtraFilter::headingTag( $heading_tag, 'div', true ) : 'div';
	$subtitle = isset( $subtitle ) ? OhioExtraFilter::string( $subtitle, 'string', '' ) : '';
	$link = isset( $link ) ? OhioExtraFilter::boolean( $link ) : false;
	$link_url = OhioExtraParser::VC_link_params( ( isset( $link_url ) ? $link_url : '' ), array( 'caption' => '' ) );
	$title_typo = isset( $title_typo ) ? OhioExtraFilter::string( $title_typo ) : false;
	$subtitle_typo = isset( $subtitle_typo ) ? OhioExtraFilter::string( $subtitle_typo ) : false;
	$title_color = isset( $title_color ) ? OhioExtraFilter::string( $title_color, 'string', false ) : false;
	$subtitle_color = isset( $subtitle_color ) ? OhioExtraFilter::string( $subtitle_color, 'string', false ) : false;
	$outline_color = isset( $outline_color ) ? OhioExtraFilter::string( $outline_color, 'string', false ) : false;
	$outline_width = isset( $outline_width ) ? OhioExtraFilter::string( $outline_width, 'string', '' ) : '';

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
	$wrapper_classes = '';
	$avatar_class = 'avatar';

	switch ( $avatar_size ) {
		case 'small':
			$wrapper_classes .= ' -small';
			$avatar_class .= ' -small';
			break;
		case 'large':
			$wrapper_classes .= ' -large';
			$avatar_class .= ' -large';
			break;
	}

	if ( $outline ) {
		$wrapper_classes .= ' -outlined';
	}

	$wrapper_classes .= isset( $css_class ) ? ' ' . OhioExtraFilter::string( $css_class, 'attr', '' ) : '';

	$align_classes = '';
	switch ( $alignment ) {
		case 'center':
			$align_classes = ' -center';
			break;
		case 'right':
			$align_classes = ' -right';
			break;
	}

	// Avatars: selected images, or 4 empty placeholders so the layout is visible on insert
	$avatar_ids = array_filter( array_map( 'intval', explode( ',', $avatars ) ) );

	/**
	* Assembling styles
	*/

	$_style_block = '';

	$typo_blocks = array(
		' .trusted-by-title' => $title_typo,
		' .trusted-by-subtitle' => $subtitle_typo,
	);

	foreach ( $typo_blocks as $_sub_selector => $_typo ) {
		$_block_typo = OhioExtraParser::VC_typo_to_CSS( $_typo );
		OhioExtraParser::VC_typo_custom_font( $_typo );

		if ( $_block_typo ) {
			$_selector = '#' . $wrapper_id . $_sub_selector . '{';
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

	$title_color = OhioExtraParser::VC_color_to_CSS( $title_color, '{{color}}' );
	if ( $title_color ) {
		$_style_block .= '#' . $wrapper_id . ' .trusted-by-title{color:' . $title_color . ';}';
	}

	$subtitle_color = OhioExtraParser::VC_color_to_CSS( $subtitle_color, '{{color}}' );
	if ( $subtitle_color ) {
		$_style_block .= '#' . $wrapper_id . ' .trusted-by-subtitle{color:' . $subtitle_color . ';}';
	}

	$outline_color = OhioExtraParser::VC_color_to_CSS( $outline_color, '{{color}}' );
	if ( $outline && $outline_color ) {
		$_style_block .= '#' . $wrapper_id . '.-outlined .avatar{border-color:' . $outline_color . ';}';
	}

	if ( $outline && $outline_width !== '' ) {
		$_style_block .= '#' . $wrapper_id . '.-outlined .avatar{border-width:' . intval( $outline_width ) . 'px;}';
	}

	if ( $content_styles_css ) {
		$_style_block .= '#' . $wrapper_id . $content_styles_css;
	}

	OhioLayout::append_to_shortcodes_css_buffer( $_style_block );

	ob_start();
	include( plugin_dir_path( __FILE__ ) . 'trusted_by__view.php' );
	return ob_get_clean();
}
