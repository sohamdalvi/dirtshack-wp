<?php
/*
    General

    Table of contents: (use search)

    # General
        ## 1. Primary Color
        ## 2. Surface Color (Theme Options field: global_page_backgrounds_color)
        ## 3. Badge Fill Color
        ## 4. Badge Corner Radius
        ## 5. Badge Size
        ## 6. Overlay Color
        ## 7. Highlight Color
        ## 8. Lines & Dividers Color
        ## 9. Links Color
        ## 10. Links Color (Hover)
        ## 11. Corner Radius
        ## 12. Grid Corner Radius
        ## 13. Column Padding (Theme Options field: global_page_grid_gutter)

    # Buttons
        ## 14. Button Fill Color
        ## 15. Button Fill Color (Hover)
        ## 16. Button Corner Radius
        ## 17. Button Border Width
        ## 18. Button Height

    # Forms
        ## 19. Form Corner Radius
        ## 20. Form Border Width
        ## 21. Text Fields Height

    # Color Mode
        ## 22. Dark Mode Fill Color
        ## 23. Dark Mode Text Color
*/


# General

## 1. Primary Color
$brand_color = OhioOptions::get_global( 'page_brand_color' );
if ( $brand_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-primary', $brand_color );

    // Heading Widget highlighted text gradient color
    $brand_color_highlighted = OhioHelper::hex_to_rgba( $brand_color, .5 );
    $_selector = [
        '.heading .title .highlighted-text'
    ];
    $_css = 'background-image: linear-gradient(' . $brand_color_highlighted . ', ' . $brand_color_highlighted . ');';
    OhioBuffer::pack_dynamic_css_to_buffer( $_selector, $_css );
}

## 2. Surface Color (Theme Options field: global_page_backgrounds_color)
$fill_color = OhioOptions::get_global( 'page_backgrounds_color' );
if ( $fill_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-surface', $fill_color );
}

## 3. Badge Fill Color
$badge_fill_color = OhioOptions::get_global( 'page_badge_fill_color' );
if ( $badge_fill_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-badge', $badge_fill_color );
}

## 4. Badge Corner Radius
$badge_corners = OhioOptions::get_global( 'page_badge_corners' );
if ( $badge_corners ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-radius-badge', $badge_corners );
}

## 5. Badge Size
$badge_size = OhioOptions::get_global( 'page_badge_size' );
if ( in_array( $badge_size, [ 'small', 'large' ], true ) ) {
    $badge_suffix = ( $badge_size === 'small' ) ? 'sm' : 'lg';
    OhioBuffer::append_to_variables_css_buffer( '--clb-badge-height', 'var(--clb-badge-height-' . $badge_suffix . ')' );
    OhioBuffer::append_to_variables_css_buffer( '--clb-badge-padding', 'var(--clb-badge-padding-' . $badge_suffix . ')' );
    OhioBuffer::append_to_variables_css_buffer( '--clb-badge-font-size', 'var(--clb-badge-font-size-' . $badge_suffix . ')' );
}

## 6. Overlay Color
$overlay_color = OhioOptions::get_global( 'page_overlay_color' );
if ( $overlay_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-overlay', $overlay_color );
}

## 7. Highlight Color
$selection_color = OhioOptions::get_global( 'page_selection_color' );
if ( $selection_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-selection', $selection_color );
}

## 8. Lines & Dividers Color
$borders_color = OhioOptions::get_global( 'page_borders_color' );
if ( $borders_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-border', $borders_color );
}

## 9. Links Color
$links_color = OhioOptions::get_global( 'page_links_color' );
if ( $links_color ) {
    $_selector = [
        '.page-content a:not(.-unlink):not(.tag)',
        '.comment-form a:not(.-unlink):not(.tag)',
        '.comment-content a:not(.-unlink):not(.tag)',
        '.project-content a:not(.-unlink):not(.tag)',
        '.woocommerce-product-details__short-description a:not(.-unlink):not(.tag)',
        '.wpb-content-wrapper a:not(.-unlink):not(.tag)',
        '.elementor a:not(.-unlink):not(.tag)'
    ];
    $_css = '--clb-color-link:' . $links_color . ';';
    OhioBuffer::pack_dynamic_css_to_buffer( $_selector, $_css );
}

## 10. Links Color (Hover)
$links_hover_color = OhioOptions::get_global( 'page_links_hover_color' );
if ( $links_hover_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-link-hover', $links_hover_color );
}

## 11. Corner Radius
$container_corners = OhioOptions::get_global( 'page_container_corners' );
if ( $container_corners ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-radius-container', $container_corners );
}

## 12. Grid Corner Radius
$grid_corners = OhioOptions::get_global( 'page_grid_corners' );
if ( $grid_corners ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-radius-grid', $grid_corners );
}

## 13. Column Padding (Theme Options field: global_page_grid_gutter)
$grid_gutter = OhioOptions::get_global( 'page_grid_gutter' );
if ( $grid_gutter ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-space-column-padding', $grid_gutter );
}


# Buttons

## 14. Button Fill Color
$buttons_color = OhioOptions::get_global( 'page_buttons_color' );
if ( $buttons_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-button', $buttons_color );
}

## 15. Button Fill Color (Hover)
$buttons_hover_color = OhioOptions::get_global( 'page_buttons_hover_color' );
if ( $buttons_hover_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-button-hover', $buttons_hover_color );
}

## 16. Button Corner Radius
$buttons_corners = OhioOptions::get_global( 'page_buttons_corners' );
if ( $buttons_corners ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-radius-button', $buttons_corners );
}

## 17. Button Border Width
$buttons_border_width = OhioOptions::get_global( 'page_buttons_border_width' );
if ( $buttons_border_width ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-button-border-width', $buttons_border_width );
}

## 18. Button Height
$buttons_height = OhioOptions::get_global( 'page_buttons_height' );
if ( $buttons_height ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-size-button', $buttons_height );
}


# Forms

## 19. Form Corner Radius
$forms_corners = OhioOptions::get_global( 'page_forms_corners' );
if ( $forms_corners ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-radius-field', $forms_corners );
}

## 20. Form Border Width
$forms_border_width = OhioOptions::get_global( 'page_forms_border_width' );
if ( $forms_border_width ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-text-field-border-width', $forms_border_width );
}

## 21. Text Fields Height
$forms_height = OhioOptions::get_global( 'page_forms_height' );
if ( $forms_height ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-size-field', $forms_height );
}


# Color Mode

## 22. Dark Mode Fill Color
$dark_mode_fill_color = OhioOptions::get_global( 'page_dark_mode_background_color' );
if ( $dark_mode_fill_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-fill-dark-mode', $dark_mode_fill_color );
}

## 23. Dark Mode Text Color
$dark_mode_text_color = OhioOptions::get_global( 'page_dark_mode_text_color' );
if ( $dark_mode_text_color ) {
    OhioBuffer::append_to_variables_css_buffer( '--clb-color-white-dark-mode', $dark_mode_text_color );
}