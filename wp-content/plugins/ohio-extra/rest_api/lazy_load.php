<?php

add_action( 'rest_api_init', function () {
    register_rest_route( 'wp/v2', 'ohio_lazy_load_shortcodes', [
        'methods' => 'POST',
        'callback' => function() {
            if ( empty( $_POST['shortcode'] ) || ! is_string( $_POST['shortcode'] ) ) return '';

            $shortcode = $_POST['shortcode'];
            if ( ! in_array( $shortcode, [ 'ohio_gallery', 'ohio_recent_posts', 'ohio_recent_projects' ], true ) ) return '';

            $page = isset( $_POST['paged'] ) ? max( 1, (int) $_POST['paged'] ) : 1;
            set_query_var( 'paged', $page );

            $params = ( isset( $_POST['params'] ) && is_string( $_POST['params'] ) ) ? OhioExtraParser::decodeShortcodeParams( $_POST['params'] ) : [];
            if ( ! is_array( $params ) ) $params = [];

            // Params come from the page markup and can be edited by anyone, so keep them within
            // the limits the builders allow (Output Limit / items per page is 1–100 in the builders)
            foreach ( [ 'posts_in_block', 'projects_in_block', 'pagination_items_per_page' ] as $limit_key ) {
                if ( isset( $params[ $limit_key ] ) ) {
                    $params[ $limit_key ] = min( 100, max( 1, (int) $params[ $limit_key ] ) );
                }
            }

            // Gallery: image IDs only, and not an unlimited list
            if ( isset( $params['content_images'] ) && is_string( $params['content_images'] ) ) {
                $image_ids = array_filter( array_map( 'absint', explode( ',', $params['content_images'] ) ) );
                $params['content_images'] = implode( ',', array_slice( $image_ids, 0, 500 ) );
            }

            $html = do_shortcode( OhioExtraParser::formShortcode( $shortcode, $params ) );
            $html .= OhioLayout::get_footer_buffer_content();

            return $html;
        },
        'permission_callback' => function() {
            return true;
        }
    ]);
});
