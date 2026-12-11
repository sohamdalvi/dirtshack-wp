<div class="ohio-widget-holder <?php echo esc_attr( $align_classes ); ?>">

    <?php if ( $has_link ) : ?>
        <a class="-undash -unlink" <?php echo $this->getLinkAttributesString( $settings['link'] ); ?>>
    <?php endif; ?>

        <div class="ohio-widget trusted-by <?php echo $this->getWrapperClasses(); ?>">

            <div class="trusted-by-avatars">
                <?php if ( ! empty( $avatars ) ) : ?>
                    <?php foreach ( $avatars as $avatar ) : ?>
                        <div class="<?php echo esc_attr( $avatar_class ); ?>">
                            <?php if ( $avatar['id'] ) : ?>
                                <?php echo wp_get_attachment_image( $avatar['id'], 'thumbnail', false, [ 'loading' => 'lazy' ] ); ?>
                            <?php else : ?>
                                <img src="<?php echo esc_url( $avatar['url'] ); ?>" alt="" loading="lazy">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <?php for ( $i = 0; $i < 4; $i++ ) : ?>
                        <div class="<?php echo esc_attr( $avatar_class ); ?>"></div>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $settings['title'] ) || ! empty( $settings['subtitle'] ) ) : ?>
                <div class="trusted-by-details">
                    <?php if ( ! empty( $settings['title'] ) ) : ?>
                        <<?php echo esc_attr( $heading_tag ); ?> class="trusted-by-title h6"><?php echo $settings['title']; ?></<?php echo esc_attr( $heading_tag ); ?>>
                    <?php endif; ?>

                    <?php if ( ! empty( $settings['subtitle'] ) ) : ?>
                        <div class="trusted-by-subtitle"><?php echo $settings['subtitle']; ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>

    <?php if ( $has_link ) : ?>
        </a>
    <?php endif; ?>

</div>
