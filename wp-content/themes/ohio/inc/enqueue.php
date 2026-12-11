<?php

function ohio_enqueue_admin_style()
{

    $ohio_fonts_type = OhioOptions::get_global( 'page_font_type', 'google_fonts' );
    if ( $ohio_fonts_type == 'adobe_fonts' ) {
        $ohio_adobekit_url = OhioOptions::get_global( 'adobekit_url' );
        if ( $ohio_adobekit_url ) {
            wp_enqueue_style( 'adobe-font', esc_url( '//use.typekit.net/' . $ohio_adobekit_url . '.css' ) );
        }
    }

    wp_enqueue_style( 'fontawesome-font', get_template_directory_uri() . '/assets/fonts/fa/css/all.css', array(), OHIO_THEME_VERSION );
    wp_enqueue_style( 'ionicons-font', get_template_directory_uri() . '/assets/fonts/ionicons/css/ionicons.min.css', array(), OHIO_THEME_VERSION );
    wp_enqueue_style( 'bootstrap-font', get_template_directory_uri() . '/assets/fonts/bootstrap/css/bootstrap.min.css', array(), OHIO_THEME_VERSION );
    if ( ! ( function_exists( 'vc_is_inline' ) && vc_is_inline() ) ) { // Not in the WPBakery front-end editor, where admin.min.js breaks loading
        wp_enqueue_script( 'ohio-admin-scripts', get_template_directory_uri() . '/assets/js/admin.min.js', array(), OHIO_THEME_VERSION );
    }
}

add_action( 'admin_head', 'ohio_enqueue_admin_style' );

// Styles including
function ohio_enqueue_own_styles() {
    wp_enqueue_style( 'ohio-style', get_stylesheet_uri(), array(), wp_get_theme()->Version );
    if ( is_rtl() ) {
        wp_enqueue_style( 'ohio-rtl', get_template_directory_uri() . '/rtl.css', array(), OHIO_THEME_VERSION );
    }

    // WooCommerce requirements
    if ( function_exists( 'WC' ) ) {
        wp_enqueue_style( 'ohio-woocommerce-style', get_template_directory_uri() . '/assets/css/woocommerce.css', array(), OHIO_THEME_VERSION );
    }

    get_template_part( '/inc/dynamic_css/index' );

    // User custom JS
    $ohio_custom_js_header = OhioOptions::get_global( 'header_javascript' );
    if ( $ohio_custom_js_header ) {
        echo $ohio_custom_js_header;
    }
}

add_action( 'wp_enqueue_scripts', 'ohio_enqueue_own_styles' );

function ohio_enqueue_force_loaded_icon_fonts() {
    $icon_fonts = OhioIconManager::get_force_loaded_icon_font_urls();

    if ( $icon_fonts ) {
        foreach ( $icon_fonts as $name => $url ) {
            wp_enqueue_style( 'icon-pack-' . $name, $url );
        }
    }
}

add_action( 'wp_enqueue_scripts', 'ohio_enqueue_force_loaded_icon_fonts' );

function ohio_enqueue_own_styles_secondary()
{

    if ( isset( $GLOBALS['ohio_google_fonts'] ) ) {
        $ohio_google_fonts_string = OhioHelper::parse_google_fonts_to_query_string( $GLOBALS['ohio_google_fonts'] );
        if ( $ohio_google_fonts_string ) {
            // Serve a self-hosted copy when "Load Google Fonts Locally" is on (falls back to Google if the download failed)
            if ( OhioLocalFonts::is_enabled() ) {
                $ohio_local_fonts_url = OhioLocalFonts::get_local_url( $ohio_google_fonts_string );
                if ( $ohio_local_fonts_url ) {
                    $ohio_google_fonts_string = $ohio_local_fonts_url;
                }
            }
            wp_enqueue_style( 'ohio-global-fonts', $ohio_google_fonts_string, array() );
        }
    }

    // User custom JS
    $ohio_custom_js_footer = OhioOptions::get_global( 'footer_javascript' );
    if ( $ohio_custom_js_footer ) {
        echo $ohio_custom_js_footer;
    }
}

add_action( 'wp_footer', 'ohio_enqueue_own_styles_secondary' );

function deregister_my_styles() {
    wp_deregister_style( 'yith-wcan-frontend' );
}
add_action( 'wp_print_styles', 'deregister_my_styles', 100 );

// Builder previews render widgets after page load, so every library has to be available there
function ohio_is_builder_preview() {
    if ( isset( $_GET['elementor-preview'] ) ) {
        return true;
    }
    if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
        return true;
    }
    if ( function_exists( 'vc_is_page_editable' ) && vc_is_page_editable() ) {
        return true;
    }
    return false;
}

// Register libraries early, so builder widgets can list them as dependencies
function ohio_register_own_scripts() {
    // Core Masonry has no jQuery dependency, so this alias makes sure jQuery prints first and $.fn.masonry exists
    wp_register_script( 'ohio-masonry', false, array( 'jquery', 'masonry' ), false, true );
    wp_register_script( 'ohio-slider', get_template_directory_uri() . '/assets/js/libs/slider.js', array( 'jquery' ), OHIO_THEME_VERSION, true );
    wp_register_script( 'tilt-effect', get_template_directory_uri() . '/assets/js/libs/tilt.min.js', array( 'jquery' ), OHIO_THEME_VERSION, true );
    // Typed.js + Letter Reveal for the Dynamic Text widget/shortcode
    wp_register_script( 'ohio-dynamic-text', get_template_directory_uri() . '/assets/js/libs/dynamic-text.min.js', array( 'jquery' ), OHIO_THEME_VERSION, true );
}

add_action( 'wp_enqueue_scripts', 'ohio_register_own_scripts', 5 );

// Scripts and libs
function ohio_enqueue_own_scripts() {
    // Libraries below load only when the page content asked for them (OhioHelper::add_required_script)
    $ohio_load_all_libs = apply_filters( 'ohio_load_all_scripts', ohio_is_builder_preview() );

    if ( $ohio_load_all_libs || OhioHelper::is_script_required( 'masonry' ) ) {
        wp_enqueue_script( 'ohio-masonry' );
    }
    if ( $ohio_load_all_libs || OhioHelper::is_script_required( 'slider' ) ) {
        wp_enqueue_script( 'ohio-slider' );
    }
    if ( $ohio_load_all_libs || OhioHelper::is_script_required( 'tilt' ) ) {
        wp_enqueue_script( 'tilt-effect' );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
    if ( OhioHelper::is_script_required( 'underscore' ) ) {
        wp_enqueue_script( 'underscore' );
    }
    if ( OhioHelper::is_script_required( 'aos' ) ) {
        wp_enqueue_script( 'aos', get_template_directory_uri() . '/assets/js/libs/aos.min.js', array( 'jquery' ), OHIO_THEME_VERSION, true );
    }
    if ( OhioHelper::is_script_required( 'isotope' ) ) {
        wp_enqueue_script( 'isotope', get_template_directory_uri() . '/assets/js/libs/isotope.min.js', array( 'jquery' ), OHIO_THEME_VERSION, true );
    }
    if ( OhioHelper::is_script_required( 'compare') ) {
        wp_enqueue_script( 'jquery-event-move', get_template_directory_uri() . '/assets/js/libs/event-move.min.js', array( 'jquery' ), '1.0.0', true );
        wp_enqueue_script( 'jquery-twentytwenty', get_template_directory_uri() . '/assets/js/libs/compare.min.js', array( 'jquery', 'jquery-event-move' ), '1.0.0', true );
    }
    if ( OhioHelper::is_script_required( 'countdown') ) {
        wp_enqueue_script( 'jquery-countdown', get_template_directory_uri() . '/assets/js/libs/countdown.min.js', array( 'jquery' ), '2.1.0', true );
    }
    if ( $ohio_load_all_libs || OhioHelper::is_script_required( 'dynamic-text' ) ) {
        wp_enqueue_script( 'ohio-dynamic-text' );
    }
    if (OhioHelper::is_script_required( 'google-maps' ) ) {
        wp_enqueue_script( 'jquery-maps', get_template_directory_uri() . '/assets/js/libs/google-maps.min.js', array( 'jquery' ), '1.0.0', true );
    }
    if ( ( isset( $GLOBALS['ohio_use_map'] ) && $GLOBALS['ohio_use_map'] ) || OhioHelper::is_script_required( 'google-maps' ) ) { // Google Maps
        
        $ohio_api_key = OhioOptions::get_global( 'google_maps_api_key', '' );
        wp_enqueue_script( 'google-maps', 'https://maps.googleapis.com/maps/api/js?v=3.exp&key=' . urlencode( esc_attr( $ohio_api_key ) ) . '&callback=handleGoogleMaps', false, null, true );
    }

    // WooCommerce
    if ( function_exists( 'WC' ) ) {
        
        // required since WC 7.8.0
        if ( OhioOptions::get_global( 'woocommerce_product_ajax_cart', true ) ) {
            wp_enqueue_script( 'wc-cart-fragments' );
        }

        wp_enqueue_script( 'ohio-woocommerce', get_template_directory_uri() . '/assets/js/woocommerce.min.js', [ 'jquery' ], OHIO_THEME_VERSION );

        // Quick View variations
        if ( OhioOptions::get_global( 'woocommerce_quickview_button', true ) ) {
            wp_enqueue_script( 'wp-util' );

            $frontend_script_path = str_replace( array( 'http:', 'https:' ), '', WC()->plugin_url() ) . '/assets/js/frontend/';
            wp_enqueue_script( 'wc-add-to-cart-variation', $frontend_script_path . 'add-to-cart-variation.min.js', [ 'jquery', 'wp-util' ] );
        }
    }
    
    wp_enqueue_script( 'ohio-main', get_template_directory_uri() . '/assets/js/main.min.js', [ 'jquery' ], OHIO_THEME_VERSION, true );

    $ohio_variables = array(
        'url' => esc_url( admin_url( 'admin-ajax.php' ) ),
        'view_cart' => esc_html__( 'View Cart', 'ohio' ),
        'add_to_cart_message' => esc_html__( 'has been added to the cart', 'ohio' ),
    );

    if ( function_exists( 'wc_get_cart_url' ) ) {
        $ohio_variables['cart_page'] = esc_url( wc_get_cart_url() );
    }

    $ohio_variables['subscribe_popup_enable'] = OhioOptions::get_global( 'subscribe_popup_switch', false );
    if ( $ohio_variables['subscribe_popup_enable'] ) {
        if ( OhioOptions::get_global( 'subscribe_popup_display_trigger' ) ) {
            $ohio_variables['subscribe_popup_type'] = OhioOptions::get_global( 'subscribe_popup_display_trigger' );

            if ( $ohio_variables['subscribe_popup_type'] == 'time' ) {
                $ohio_variables['subscribe_popup_var'] = OhioOptions::get_global( 'delay_subcribe_popup' );
            }
            if ( $ohio_variables['subscribe_popup_type'] == 'scroll' ) {
                $ohio_variables['subscribe_popup_var'] = OhioOptions::get_global( 'subscribe_popup_scroll_percent' );
            }
        }
    }

    $ohio_variables['notification_enable'] = OhioOptions::get_global( 'notification_bar' );
    if ( $ohio_variables['notification_enable'] ) {
        $ohio_variables['notification_expires'] = OhioOptions::get_global( 'notification_expires', 360 );
    }

    if ( OhioOptions::get( 'page_dark_mode_switcher', false ) ) {
        $ohio_variables['save_color_mode_state'] = OhioOptions::get_global( 'page_dark_mode_save_state', true );
    }

    wp_localize_script( 'ohio-main', 'ohioVariables', $ohio_variables );
}

add_action( 'wp_footer', 'ohio_enqueue_own_scripts' );

function ohio_enqueue_page_shorcodes_icon_fonts()
{
    $icon_fonts = OhioIconManager::get_page_shortcodes_icon_font_urls();

    if ( $icon_fonts ) {
        foreach ( $icon_fonts as $name => $url ) {
            wp_enqueue_style( 'icon-pack-' . $name, $url );
        }
    }
}

add_action( 'wp_footer', 'ohio_enqueue_page_shorcodes_icon_fonts' );