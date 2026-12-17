<div class="ohio-widget list <?php echo $this->getWrapperClasses(); ?>">

    <?php if ( !empty( $settings['items'] ) ) : ?>
        <ul class="list-items -unlist">

            <?php foreach ( $settings['items'] as $item ) : ?>
                <li class="list-item">
                    <span class="icon-group<?php echo esc_attr( $icon_classes ); ?>">
                        <?php $this->showIconInView( 'icon' ); ?>
                    </span>
                    <span class="list-item-text"><?php echo $item['item_text']; ?></span>
                </li>
            <?php endforeach; ?>

        </ul>
    <?php endif; ?>

</div>
