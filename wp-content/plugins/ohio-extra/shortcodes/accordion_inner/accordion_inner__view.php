<?php

/**
* WPBakery Page Builder Ohio Accordion Inner shortcode view
*/

?>
<div class="accordion-item<?php echo esc_attr( $wrapper_classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>">
	<div class="accordion-button<?php if ( $tab_description ) echo ' -with-description'; ?>">
        <div class="h6 accordion-header">
        	<?php if ( $with_icon && $icon_type == 'custom_html' && $icon_as_html ) : ?>
				<?php echo OhioExtraParser::VC_icon_html( $icon_as_html, 'icon' ); ?>
			<?php elseif ( $with_icon && $icon_as_icon ) : ?>
				<i class="icon <?php echo $icon_as_icon; ?>"></i>
			<?php endif; ?>
        	<?php if ( $tab_description ) : ?>
        		<div class="accordion-text">
        			<span class="accordion-title"><?php echo $heading; ?></span>
        			<p class="accordion-description"><?php echo wp_kses_post( $tab_description ); ?></p>
        		</div>
        	<?php else : ?>
        		<?php echo $heading; ?>
        	<?php endif; ?>
    	</div>
        <button class="icon-button -extra-small" aria-label="<?php esc_html_e( 'Toggle', 'ohio-extra' ); ?>">
            <i class="icon"></i>
        </button>
    </div>
    <div class="accordion-collapse">
        <div class="accordion-body">
            <?php echo do_shortcode( $content_html ); ?>
        </div>
    </div>
</div>
