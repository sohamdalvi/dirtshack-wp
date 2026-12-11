<?php 

/**
* WPBakery Page Builder Ohio Accordion shortcode
*/

add_shortcode( 'ohio_accordion', 'ohio_accordion_func' );

function ohio_accordion_func( $atts, $content = null ) {
	if ( isset( $atts ) && is_array( $atts ) ) extract( $atts );

	// Default values, parsing and filtering
	$accordion_tabs_type = isset( $accordion_tabs_type ) ? OhioExtraFilter::string( $accordion_tabs_type, 'string', 'default' ) : 'default';
	$tab_bg_color = isset( $tab_bg_color ) ? OhioExtraFilter::string( $tab_bg_color ) : false;
	$icon_color = isset( $icon_color ) ? OhioExtraFilter::string( $icon_color ) : false;
	$icon_bg_color = isset( $icon_bg_color ) ? OhioExtraFilter::string( $icon_bg_color ) : false;
	$tab_border_color = isset( $tab_border_color ) ? OhioExtraFilter::string( $tab_border_color ) : false;
	$accordion_tabs_title_typo = isset( $accordion_tabs_title_typo ) ? OhioExtraFilter::string( $accordion_tabs_title_typo ) : false;
	$accordion_tabs_content_typo = isset( $accordion_tabs_content_typo ) ? OhioExtraFilter::string( $accordion_tabs_content_typo ) : false;
	$border_width = isset( $border_width ) ? OhioExtraFilter::string( $border_width, 'string', '' ) : '';
	$border_radius = isset( $border_radius ) ? OhioExtraFilter::string( $border_radius, 'string', '' ) : '';
	$show_numbers = isset( $show_numbers ) ? OhioExtraFilter::boolean( $show_numbers ) : false;
	$number_typo = isset( $number_typo ) ? OhioExtraFilter::string( $number_typo ) : false;
	$description_typo = isset( $description_typo ) ? OhioExtraFilter::string( $description_typo ) : false;

	// Design options
    $content_styles = isset( $content_styles ) ? OhioExtraFilter::string( $content_styles ) : false;
    $content_styles_str = strpos($content_styles, "{");
    $content_styles_css = substr($content_styles, $content_styles_str);

	// Appear effect
	$appearance_effect = isset( $appearance_effect ) ? OhioExtraFilter::string( $appearance_effect, 'attr', 'none' )  : 'none';
	$appearance_once = isset( $appearance_once ) ? OhioExtraFilter::boolean( $appearance_once ) : true;
	$appearance_duration = isset( $appearance_duration ) ? OhioExtraFilter::string( $appearance_duration, 'attr', false )  : false;
	$appearance_delay = isset( $appearance_delay ) ? OhioExtraFilter::string( $appearance_delay, 'attr', false ) : false;
	
	$animation_attrs = '';
	if ( $appearance_effect != 'none' ) {
		OhioHelper::add_required_script( 'aos' );
	}
	if ( $appearance_effect != 'none' ) {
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

	$layout_classes = '';
	switch ( $accordion_tabs_type ) {
		case 'default':
			$layout_classes .= '';
			break;
		case 'outlined':
			$layout_classes .= '-outlined';
			break;
		case 'outline':
			$layout_classes .= '-text';
			break;
		case 'contained':
			$layout_classes .= '-contained';
			break;
		case 'divided':
			$layout_classes .= '-divided';
			break;
	}

	$wrapper_classes .= $layout_classes;
	if ( $show_numbers ) {
		$wrapper_classes .= ' -numbered';
	}
	$wrapper_classes .= isset( $css_class ) ? ' ' . OhioExtraFilter::string( $css_class, 'attr', '' )  : '';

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

	$tab_title_typo = OhioExtraParser::VC_typo_to_CSS( $accordion_tabs_title_typo );
	OhioExtraParser::VC_typo_custom_font( $accordion_tabs_title_typo );

	if ( $tab_title_typo ) {
		$_selector = '#' . $wrapper_id . ' .accordion-header{';
		$_block_typo = $tab_title_typo;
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

	// Description
	$tab_description_typo = OhioExtraParser::VC_typo_to_CSS( $description_typo );
	OhioExtraParser::VC_typo_custom_font( $description_typo );

	if ( $tab_description_typo ) {
		$_selector = '#' . $wrapper_id . ' .accordion-description{';
		$_block_typo = $tab_description_typo;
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

	// Numbers
	if ( $show_numbers ) {
		$tab_number_typo = OhioExtraParser::VC_typo_to_CSS( $number_typo );
		OhioExtraParser::VC_typo_custom_font( $number_typo );

		if ( $tab_number_typo ) {
			$_selector = '#' . $wrapper_id . '.-numbered .accordion-header::before{';
			$_block_typo = $tab_number_typo;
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

	$tab_content_typo = OhioExtraParser::VC_typo_to_CSS( $accordion_tabs_content_typo );
	OhioExtraParser::VC_typo_custom_font( $accordion_tabs_content_typo );

	if ( $tab_content_typo ) {
		$_selector = '#' . $wrapper_id . ' .accordion-body{';
		$_block_typo = $tab_content_typo;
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
	
	$tab_bg_color = OhioExtraParser::VC_color_to_CSS( $tab_bg_color, '{{color}}' );
	if ( $tab_bg_color ) {
		$_style_block .= '#' . $wrapper_id . ':not(.-outlined):not(.-text):not(.-divided):not(.-contained) .accordion-item .accordion-button,';
		$_style_block .= '#' . $wrapper_id . '.-contained .accordion-item.active{';
		$_style_block .= 'background-color:' . $tab_bg_color . ';';
		$_style_block .= '}';
	}
	
	$icon_color = OhioExtraParser::VC_color_to_CSS( $icon_color, '{{color}}' );
	if ( $icon_color ) {
		$_style_block .= '#' . $wrapper_id . ' .icon-button{';
		$_style_block .= 'color:' . $icon_color . ';';
		$_style_block .= '}';
	}

	$icon_bg_color = OhioExtraParser::VC_color_to_CSS( $icon_bg_color, '{{color}}' );
	if ( $icon_bg_color ) {
		$_style_block .= '#' . $wrapper_id . ' .accordion-item .accordion-button .icon-button{';
		$_style_block .= 'background-color:' . $icon_bg_color . ';';
		$_style_block .= '}';
	}

	$tab_border_color = OhioExtraParser::VC_color_to_CSS( $tab_border_color, '{{color}}' );
	if ( $tab_border_color ) {
		if ( $accordion_tabs_type == 'default' ) {
			$_style_block .= '#' . $wrapper_id . ':not(.-outlined):not(.-text):not(.-divided) .accordion-item .accordion-button{';
			$_style_block .= 'border-color:' . $tab_border_color . ';';
			$_style_block .= '}';
		}
		if ( $accordion_tabs_type == 'divided' ) {
			$_style_block .= '#' . $wrapper_id . '.-divided > .accordion-item{';
			$_style_block .= 'border-bottom-color:' . $tab_border_color . ';';
			$_style_block .= '}';
		}
		if ( $accordion_tabs_type == 'outlined' ) {
			$_style_block .= '#' . $wrapper_id . '.-outlined .accordion-item:first-child .accordion-button,';
			$_style_block .= '#' . $wrapper_id . '.-outlined .accordion-item.active + .accordion-item .accordion-button{';
			$_style_block .= 'border-top-color:' . $tab_border_color . ';';
			$_style_block .= '}';
			$_style_block .= '#' . $wrapper_id . '.-outlined .accordion-item .accordion-button{';
			$_style_block .= 'border-bottom-color:' . $tab_border_color . ';';
			$_style_block .= '}';
		}
	}

	if ( isset( $border_width ) && $border_width != '' ) {
		$_style_block .= '#' . $wrapper_id . '.accordion:not(.-outlined):not(.-text):not(.-divided) .accordion-item .accordion-button{';
		$_style_block .= 'border-width:' . $border_width . 'px;';
		$_style_block .= 'border-style: solid';
		$_style_block .= '}';
	}

	if ( isset( $border_radius ) && $border_radius != '' ) {
		$_style_block .= '#' . $wrapper_id . '.accordion:not(.-outlined):not(.-text):not(.-divided) .accordion-item .accordion-button{';
		$_style_block .= 'border-radius:' . $border_radius . 'px;';
		$_style_block .= '}';
	}

	if ( $content_styles_css ) {
	    $_style_block .= '#' . $wrapper_id . $content_styles_css;
	}
	
	OhioLayout::append_to_shortcodes_css_buffer( $_style_block );

	ob_start();
	include( plugin_dir_path( __FILE__ ) . 'accordion__view.php' );
	return ob_get_clean();
}