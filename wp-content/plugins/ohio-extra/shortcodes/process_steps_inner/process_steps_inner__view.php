<?php

/**
* WPBakery Page Builder Ohio Process Steps Inner (Step) shortcode view
*/

?>
<div class="process-steps-item<?php echo esc_attr( $wrapper_classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>" tabindex="0">
	<div class="process-steps-header">
		<div class="process-steps-label titles-typo h5 title">
			<?php if ( !empty( $label ) ) : ?>
				<span class="process-steps-label-text"><?php echo esc_html( $label ); ?></span>
			<?php endif; ?>
			<?php if ( $counter !== '' ) : ?>
				<span class="process-steps-counter"><?php echo esc_html( $counter ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( !empty( $title ) ) : ?>
			<<?php echo esc_attr( $heading_tag ); ?> class="process-steps-title title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $heading_tag ); ?>>
		<?php endif; ?>
	</div>
	<div class="process-steps-content -fade-up">
		<?php echo do_shortcode( $content_html ); ?>
	</div>
</div>
