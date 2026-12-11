<?php
    // Icon class: -left / -right next to text, -center when the button has no text
    $has_text = trim( (string) $settings['title'] ) !== '';
?>
<div class="ohio-widget-holder<?php echo esc_attr( $align_classes ); ?>">
    <a <?php echo $this->getLinkAttributesString( $settings['link'] ); ?> class="ohio-widget button <?php echo $this->getWrapperClasses(); ?>">
        
        <?php if ( $settings['use_icon'] && $settings['icon_position'] == 'left' ): ?>
            <?php $this->showIconInView( $has_text ? 'icon -left' : 'icon -center' ); ?>
        <?php endif; ?>

        <?php echo $settings['title']; ?>

        <?php if ( $settings['use_icon'] && $settings['icon_position'] == 'right' ): ?>
            <?php $this->showIconInView( $has_text ? 'icon -right' : 'icon -center' ); ?>
        <?php endif; ?>
    </a>
</div>