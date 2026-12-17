<?php

/**
* WPBakery Page Builder Ohio List shortcode view
*/

?>
<div class="ohio-widget list<?php echo esc_attr( $wrapper_classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>" <?php echo esc_attr( $animation_attrs ); ?>>

	<?php if ( !empty( $list_items ) ) : ?>
		<ul class="list-items -unlist">

			<?php foreach ( $list_items as $list_item ) : ?>
				<li class="list-item">
					<span class="icon-group<?php echo esc_attr( $icon_classes ); ?>">
						<?php if ( $icon_type == 'font_icon' && $icon_as_icon ) : ?>
							<i class="icon <?php echo esc_attr( $icon_as_icon ); ?>"></i>
						<?php elseif ( $icon_type == 'custom_html' && $icon_as_html ) : ?>
							<?php echo OhioExtraParser::VC_icon_html( $icon_as_html, 'icon' ); ?>
						<?php elseif ( $icon_image_atts ) : ?>
							<img <?php echo $icon_image_atts; ?>>
						<?php endif; ?>
					</span>
					<span class="list-item-text"><?php echo $list_item; ?></span>
				</li>
			<?php endforeach; ?>

		</ul>
	<?php endif; ?>

</div>
