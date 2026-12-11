jQuery( window ).on('elementor/frontend/init', () => {
    if (elementorFrontend.isEditMode()) {
        elementorFrontend.hooks.addAction('frontend/element_ready/ohio_process_steps.default', ( $element ) => {
            jQuery(window).trigger('ohio:handle_process_steps');
        });
    }
});
