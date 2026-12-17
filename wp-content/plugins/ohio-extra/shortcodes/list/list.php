<?php

/**
* WPBakery Page Builder Ohio List shortcode
*/

add_shortcode( 'ohio_list', 'ohio_list_func' );

function ohio_list_func( $atts ) {
	if ( isset( $atts ) && is_array( $atts ) ) extract( $atts );

	// Default values, parsing and filtering
	$items = isset( $items ) ? json_decode( urldecode( OhioExtraFilter::string( $items ) ) ) : false;
	$separator_use = isset( $separator_use ) ? OhioExtraFilter::boolean( $separator_use ) : false;
	$separator_style = isset( $separator_style ) ? OhioExtraFilter::string( $separator_style, 'string', 'solid' ) : 'solid';
	$icon_type_layout = isset( $icon_type_layout ) ? OhioExtraFilter::string( $icon_type_layout, 'string', 'default' ) : 'default';
	$icon_group_size = isset( $icon_group_size ) ? OhioExtraFilter::string( $icon_group_size, 'string', 'default' ) : 'default';
	$icon_type = isset( $icon_type ) ? OhioExtraFilter::string( $icon_type, 'string', 'font_icon' ) : 'font_icon';
	$icon_as_icon = isset( $icon_as_icon ) ? OhioExtraFilter::string( $icon_as_icon, 'attr', '' ) : '';
	$icon_as_image = isset( $icon_as_image ) ? OhioExtraFilter::string( $icon_as_image ) : false;
	$icon_as_html = isset( $icon_as_html ) ? rawurldecode( base64_decode( $icon_as_html ) ) : '';
	$icon_image_atts = ( $icon_type == 'user_image' && $icon_as_image ) ? OhioExtraParser::generateImageAttsById( $icon_as_image, __( 'Icon', 'ohio-extra' ) ) : '';
	$icon_size = isset( $icon_size ) ? OhioExtraFilter::string( $icon_size, 'string', '' ) : '';
	$text_typo = isset( $text_typo ) ? OhioExtraFilter::string( $text_typo ) : false;
	$separator_color = isset( $separator_color ) ? OhioExtraFilter::string( $separator_color, 'string', false ) : false;
	$icon_color = isset( $icon_color ) ? OhioExtraFilter::string( $icon_color, 'string', false ) : false;
	$fill_color = isset( $fill_color ) ? OhioExtraFilter::string( $fill_color, 'string', false ) : false;
	$border_color = isset( $border_color ) ? OhioExtraFilter::string( $border_color, 'string', false ) : false;

	// Check icon by default
	if ( $icon_type == 'font_icon' && empty( $icon_as_icon ) ) {
		$icon_as_icon = 'bi bi-check2';
	}

	if ( $icon_type == 'font_icon' ) {
		$GLOBALS['ohio_icon_fonts'][] = $icon_as_icon;
	}

	// Items
	$list_items = array();
	if ( is_array( $items ) ) {
		foreach ( $items as $item ) {
			if ( isset( $item->item_text ) && $item->item_text !== '' ) {
				$list_items[] = OhioExtraFilter::string( $item->item_text );
			}
		}
	}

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
	if ( $separator_use ) {
		$wrapper_classes .= ' -separator';

		if ( $separator_style == 'dashed' ) {
			$wrapper_classes .= ' -dashed';
		}
	}
	$wrapper_classes .= isset( $css_class ) ? ' ' . OhioExtraFilter::string( $css_class, 'attr', '' ) : '';

	// Icon classes
	$icon_classes = '';
	switch ( $icon_type_layout ) {
		case 'border':
			$icon_classes = ' -outlined';
			break;
		case 'only_fill':
			$icon_classes = ' -contained';
			break;
	}

	switch ( $icon_group_size ) {
		case 'small':
			$icon_classes .= ' -small';
			break;
		case 'large':
			$icon_classes .= ' -large';
			break;
	}

	/**
	* Assembling styles
	*/

	$_style_block = '';

	$list_text_typo = OhioExtraParser::VC_typo_to_CSS( $text_typo );
	OhioExtraParser::VC_typo_custom_font( $text_typo );

	if ( $list_text_typo ) {
		$_selector = '#' . $wrapper_id . ' .list-item-text{';
		if ( !empty( $list_text_typo['desktop'] ) ) {
			$_style_block .= $_selector . $list_text_typo['desktop'] . '}';
		}
		if ( !empty( $list_text_typo['tablet'] ) ) {
			$_style_block .= '@media screen and (min-width: 769px) and (max-width: 1180px){';
			$_style_block .= $_selector . $list_text_typo['tablet'] . '}';
			$_style_block .= '}';
		}
		if ( !empty( $list_text_typo['mobile'] ) ) {
			$_style_block .= '@media screen and (max-width: 768px){';
			$_style_block .= $_selector . $list_text_typo['mobile'] . '}';
			$_style_block .= '}';
		}
	}

	$separator_color = OhioExtraParser::VC_color_to_CSS( $separator_color, '{{color}}' );
	if ( $separator_use && $separator_color ) {
		$_style_block .= '#' . $wrapper_id . ' .list-item{border-color:' . $separator_color . ';}';
	}

	$icon_color = OhioExtraParser::VC_color_to_CSS( $icon_color, '{{color}}' );
	if ( $icon_color ) {
		$_style_block .= '#' . $wrapper_id . ' .icon-group{color:' . $icon_color . ';}';
	}

	$fill_color = OhioExtraParser::VC_color_to_CSS( $fill_color, '{{color}}' );
	if ( $fill_color && $icon_type_layout == 'only_fill' ) {
		$_style_block .= '#' . $wrapper_id . ' .icon-group.-contained{background-color:' . $fill_color . ';}';
	}

	$border_color = OhioExtraParser::VC_color_to_CSS( $border_color, '{{color}}' );
	if ( $border_color && $icon_type_layout == 'border' ) {
		$_style_block .= '#' . $wrapper_id . ' .icon-group.-outlined{border-color:' . $border_color . ';}';
	}

	if ( $icon_size !== '' && $icon_size !== '0' ) {
		$_style_block .= '#' . $wrapper_id . ' .icon-group .icon,';
		$_style_block .= '#' . $wrapper_id . ' .icon-group > span{font-size:' . $icon_size . 'px;}';
		$_style_block .= '#' . $wrapper_id . ' .icon-group svg{height:' . $icon_size . 'px;}';
	}

	if ( $content_styles_css ) {
		$_style_block .= '#' . $wrapper_id . $content_styles_css;
	}

	OhioLayout::append_to_shortcodes_css_buffer( $_style_block );

	ob_start();
	include( plugin_dir_path( __FILE__ ) . 'list__view.php' );
	return ob_get_clean();
}
