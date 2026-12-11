<?php

/**
* WPBakery Page Builder Ohio Trusted By shortcode view
*/

?>
<div class="ohio-widget-holder<?php echo esc_attr( $align_classes ); ?>">

    <?php if ( $link && !empty( $link_url['url'] ) ) : ?>
        <a class="-undash -unlink" href="<?php echo esc_url( $link_url['url'] ); ?>"<?php if ( $link_url['blank'] ) { echo ' target="_blank"'; } ?>>
    <?php endif; ?>

        <div class="ohio-widget trusted-by<?php echo esc_attr( $wrapper_classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>" <?php echo esc_attr( $animation_attrs ); ?>>

            <div class="trusted-by-avatars">
                <?php if ( !empty( $avatar_ids ) ) : ?>
                    <?php foreach ( $avatar_ids as $avatar_id ) : ?>
                        <div class="<?php echo esc_attr( $avatar_class ); ?>">
                            <?php echo wp_get_attachment_image( $avatar_id, 'thumbnail', false, array( 'loading' => 'lazy' ) ); ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <?php for ( $i = 0; $i < 4; $i++ ) : ?>
                        <div class="<?php echo esc_attr( $avatar_class ); ?>"></div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>

            <?php if ( !empty( $title ) || !empty( $subtitle ) ) : ?>
                <div class="trusted-by-details">
                    <?php if ( !empty( $title ) ) : ?>
                        <<?php echo esc_attr( $heading_tag ); ?> class="trusted-by-title h6"><?php echo $title; ?></<?php echo esc_attr( $heading_tag ); ?>>
                    <?php endif; ?>

                    <?php if ( !empty( $subtitle ) ) : ?>
                        <div class="trusted-by-subtitle"><?php echo $subtitle; ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>

    <?php if ( $link && !empty( $link_url['url'] ) ) : ?>
        </a>
    <?php endif; ?>

</div>
