<?php

    $API_path = plugin_dir_path( __FILE__ );

    require_once( $API_path . '/lazy_load.php' );

    // Demo export tools, only on the Ohio demo sites. They used to be public REST routes;
    // now they're admin-post URLs, open only to administrators and the demo builder (theme: demo_import/builder).
    if ( strpos( home_url(), 'ohio.clbthemes.com' ) ) {

        // Allowed for a logged-in administrator (browser) or a request carrying the export key (demo builder).
        // The key lives only on the server, e.g. Apache: SetEnv OHIO_DEMO_EXPORT_KEY "<long random string>"
        function ohio_extra_demo_export_key() {
            if ( defined( 'OHIO_DEMO_EXPORT_KEY' ) ) return (string) OHIO_DEMO_EXPORT_KEY;

            foreach ( [ 'OHIO_DEMO_EXPORT_KEY', 'REDIRECT_OHIO_DEMO_EXPORT_KEY' ] as $name ) {
                if ( ! empty( $_SERVER[ $name ] ) ) return (string) $_SERVER[ $name ];
            }

            return (string) getenv( 'OHIO_DEMO_EXPORT_KEY' );
        }

        function ohio_extra_demo_export_check() {
            if ( current_user_can( 'export' ) ) return;

            $server_key = ohio_extra_demo_export_key();
            $sent_key = isset( $_SERVER['HTTP_X_OHIO_EXPORT_KEY'] ) ? (string) $_SERVER['HTTP_X_OHIO_EXPORT_KEY'] : '';

            // A short or missing server key never grants access
            if ( strlen( $server_key ) >= 20 && $sent_key !== '' && hash_equals( $server_key, $sent_key ) ) return;

            wp_die( esc_html__( 'Sorry, you are not allowed to export this content.', 'ohio-extra' ), '', [ 'response' => 403 ] );
        }

        // Registers an export for logged-in admins and for key-based requests
        function ohio_extra_register_demo_export( $slug, $callback ) {
            add_action( 'admin_post_ohio_export_' . $slug, $callback );
            add_action( 'admin_post_nopriv_ohio_export_' . $slug, $callback );
        }

        // Same output the REST routes produced, so existing workflows don't change
        function ohio_extra_demo_export_output( $value ) {
            nocache_headers();
            header( 'Content-Type: application/json; charset=' . get_option( 'blog_charset' ) );
            echo wp_json_encode( $value );
            exit;
        }

        require_once( $API_path . '/full_export.php' );
        require_once( $API_path . '/get_acf_options.php' );
        require_once( $API_path . '/rev_slider_export.php' );
        require_once( $API_path . '/widgets_export.php' );
    }
