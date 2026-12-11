<?php

/**
* WPBakery Page Builder Ohio Process Steps shortcode view
*/

?>
<div class="ohio-widget process-steps<?php echo esc_attr( $wrapper_classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>" data-active-step="<?php echo esc_attr( $active_step ); ?>" <?php echo esc_attr( $animation_attrs ); ?>>
	<?php echo $steps_html; ?>
</div>
