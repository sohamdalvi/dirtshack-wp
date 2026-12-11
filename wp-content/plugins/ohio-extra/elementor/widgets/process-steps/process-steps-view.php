<div class="<?php echo esc_attr( $this->getWrapperClasses() ); ?>" data-active-step="<?php echo esc_attr( $active_step ); ?>">
    <?php foreach ( $steps as $index => $item ) : ?>
        <div class="process-steps-item elementor-repeater-item-<?php echo esc_attr( $item['_id'] ); ?><?php if ( $index + 1 === $active_step ) { echo ' active'; } ?><?php if ( !empty( $item['custom_class'] ) ) { echo ' ' . esc_attr( $item['custom_class'] ); } ?>" tabindex="0">
            <div class="process-steps-header">
                <div class="process-steps-label titles-typo h5 title">
                    <?php if ( !empty( $settings['label'] ) ) : ?>
                        <span class="process-steps-label-text"><?php echo esc_html( $settings['label'] ); ?></span>
                    <?php endif; ?>
                    <?php if ( isset( $item['step_counter'] ) && $item['step_counter'] !== '' ) : ?>
                        <span class="process-steps-counter"><?php echo esc_html( $item['step_counter'] ); ?></span>
                    <?php endif; ?>
                </div>
                <?php if ( !empty( $item['step_title'] ) ) : ?>
                    <<?php echo esc_attr( $settings['heading_tag'] ); ?> class="process-steps-title title"><?php echo esc_html( $item['step_title'] ); ?></<?php echo esc_attr( $settings['heading_tag'] ); ?>>
                <?php endif; ?>
            </div>
            <div class="process-steps-content -fade-up">
                <?php
                    if ( $item['list_content_type'] === 'template' ) {
                        if ( !empty( $item['list_content_template'] ) && $item['list_content_template'] != 0 ) {
                            echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $this->getLocalizedTemplate( $item['list_content_template'] ) );
                        } else {
                            $this->renderNoTemplateMessage();
                        }
                    } else {
                        echo do_shortcode( $item['list_content_editor'] );
                    }
                ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
