<?php
class Ohio_Elementor_Process_Steps_Widget extends Ohio_Elementor_Widget_Base {

    public function __construct( $data = [], $args = null ) {
        parent::__construct( $data, $args );

        wp_register_script( 'ohio-elementor-process-steps-widget', plugin_dir_url( __FILE__ ) . 'handler.js', [ 'jquery', 'elementor-frontend' ], OHIO_EXTRA_VERSION, true );
    }

    public function get_name()
    {
        return 'ohio_process_steps';
    }

    public function get_title()
    {
        return __( 'Process Steps', 'ohio-extra' );
    }

    public function get_icon()
    {
        return 'ohio-icon-sc-process';
    }

    public function get_script_depends() {
        return [ 'ohio-elementor-process-steps-widget' ];
    }

    public function get_keywords()
    {
        return [ 'process', 'steps', 'phases', 'timeline', 'workflow' ];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'general_section',
            [
                'label' => __( 'Process Steps', 'ohio-extra' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // General

        $this->add_control(
            'layout',
            [
                'label' => __( 'Layout', 'ohio-extra' ),
                'type' => 'ohio-image-choose',
                'options' => [
                    'dividers' => [
                        'title' => __( 'With Dividers', 'ohio-extra' ),
                        'icon' => OHIO_EXTRA_DIR_URL . '/shortcodes/process_steps/images/wpb_params_process_dividers.svg',
                    ],
                    'boxed' => [
                        'title' => __( 'Boxed', 'ohio-extra' ),
                        'icon' => OHIO_EXTRA_DIR_URL . '/shortcodes/process_steps/images/wpb_params_process_boxed.svg',
                    ],
                ],
                'default' => 'dividers',
            ]
        );

        $this->add_control(
            'steps',
            [
                'label' => __( 'Steps', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $this->getStepsControls(),
                'default' => [
                    [ 'step_title' => __( 'Think', 'ohio-extra' ), 'step_counter' => '01' ],
                    [ 'step_title' => __( 'Define', 'ohio-extra' ), 'step_counter' => '02' ],
                    [ 'step_title' => __( 'Design', 'ohio-extra' ), 'step_counter' => '03' ],
                    [ 'step_title' => __( 'Deliver', 'ohio-extra' ), 'step_counter' => '04' ],
                ],
                'title_field' => '{{{ step_title }}}',
                'prevent_empty' => false,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'label',
            [
                'label' => __( 'Label', 'ohio-extra' ),
                'description' => __( 'Shown before the counter of the open step, e.g. Step, Phase or Stage.', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Step', 'ohio-extra' ),
                'separator' => 'before',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'active_step',
            [
                'label' => __( 'Active Step', 'ohio-extra' ),
                'description' => __( 'The step that is open on page load. Hovering another step opens it. Set 0 to keep all steps closed until hovered.', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
                'default' => 1,
            ]
        );

        $this->add_control(
            'heading_tag',
            [
                'label' => __( 'Title HTML Tag', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'h4',
                'options' => [
                    'div' => 'div',
                    'h2' => 'h2',
                    'h3' => 'h3',
                    'h4' => 'h4',
                    'h5' => 'h5',
                    'h6' => 'h6',
                ]
            ]
        );

        $this->add_responsive_control(
            'step_min_height',
            [
                'label' => __( 'Step Min Height', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'vh', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 1000 ],
                    'vh' => [ 'min' => 0, 'max' => 100 ],
                    'rem' => [ 'min' => 0, 'max' => 60 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps-item' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'steps_gap',
            [
                'label' => __( 'Gap', 'ohio-extra' ),
                'description' => __( 'Space between steps. With Dividers, it is the space on each side of a divider.', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'rem', '%' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 200 ],
                    'rem' => [ 'min' => 0, 'max' => 12 ],
                    '%' => [ 'min' => 0, 'max' => 10 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps' => '--clb-process-steps-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_gap',
            [
                'label' => __( 'Content Gap', 'ohio-extra' ),
                'description' => __( 'Space between the step header and its content.', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 200 ],
                    'rem' => [ 'min' => 0, 'max' => 12 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps' => '--clb-process-steps-item-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'step_corners',
            [
                'label' => __( 'Step Corners', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                    'em' => [ 'min' => 0, 'max' => 6 ],
                    'rem' => [ 'min' => 0, 'max' => 6 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps.-boxed .process-steps-item' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'layout' => 'boxed',
                ],
            ]
        );

        $this->end_controls_section();

        // Styles

        $this->start_controls_section(
            'steps_style_section',
            [
                'label' => __( 'Steps', 'ohio-extra' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __( 'Title Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .process-steps-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_active_color',
            [
                'label' => __( 'Title Color (Active)', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .process-steps-item.active .process-steps-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __( 'Title Typography', 'ohio-extra' ),
                'selector' => '{{WRAPPER}} .process-steps-title',
            ]
        );

        $this->add_control(
            'label_color',
            [
                'label' => __( 'Label Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'separator' => 'before',
                'condition' => [
                    'label!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps-label-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'counter_color',
            [
                'label' => __( 'Counter Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .process-steps-counter' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'label_active_color',
            [
                'label' => __( 'Label Color (Active)', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'label!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps-item.active .process-steps-label-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'counter_active_color',
            [
                'label' => __( 'Counter Color (Active)', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .process-steps-item.active .process-steps-counter' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => __( 'Label & Counter Typography', 'ohio-extra' ),
                'selector' => '{{WRAPPER}} .process-steps-label',
            ]
        );

        $this->add_control(
            'content_color',
            [
                'label' => __( 'Content Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .process-steps-content' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'content_typography',
                'label' => __( 'Content Typography', 'ohio-extra' ),
                'selector' => '{{WRAPPER}} .process-steps-content',
            ]
        );

        $this->add_control(
            'divider_color',
            [
                'label' => __( 'Divider Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'separator' => 'before',
                'condition' => [
                    'layout' => 'dividers',
                ],
                'selectors' => [
                    '{{WRAPPER}} .process-steps.-dividers .process-steps-item' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'step_background',
            [
                'label' => __( 'Step Background', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'separator' => 'before',
                'condition' => [
                    'layout' => 'boxed',
                ],
                'selectors' => [
                    'body:not(.dark-scheme) {{WRAPPER}} .process-steps-item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'step_active_background',
            [
                'label' => __( 'Step Background (Active)', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'layout' => 'boxed',
                ],
                'selectors' => [
                    'body:not(.dark-scheme) {{WRAPPER}} .process-steps-item.active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dark_mode_scheme',
            [
                'label' => __( 'Dark Mode Background', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'condition' => [
                    'layout' => 'boxed',
                ],
                'options' => [
                    'none' => __( 'None', 'ohio-extra' ),
                    'dark' => __( 'Inherited', 'ohio-extra' ),
                    'light' => __( 'Lighter Tint', 'ohio-extra' ),
                ],
                'prefix_class' => '',
                'classes_dictionary' => [
                    'none' => '',
                    'light' => 'clb__dark_mode_light',
                    'dark' => 'clb__dark_mode_black',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function getStepsControls()
    {
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'step_title',
            [
                'label' => __( 'Title', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Step title', 'ohio-extra' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->add_control(
            'step_counter',
            [
                'label' => __( 'Counter', 'ohio-extra' ),
                'description' => __( 'E.g. 01 or 1. Leave empty to hide the counter.', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => '01',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $repeater->add_control(
            'list_content_type',
            [
                'label' => __( 'Content Type', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'editor' => __( 'Text Editor', 'ohio-extra' ),
                    'template' => __( 'Template', 'ohio-extra' ),
                ],
                'label_block' => true,
                'default' => 'editor',
            ]
        );

        $repeater->add_control(
            'list_content_editor',
            [
                'label' => __( 'Editor', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => __( 'Describe what happens in this step.', 'ohio-extra' ),
                'condition' => [
                    'list_content_type' => 'editor',
                ],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        // Available templates
        $templates = \Elementor\Plugin::$instance->templates_manager->get_source( 'local' )->get_items();
        $options = [ '0' => '— ' . esc_html__( 'Select', 'ohio-extra' ) . ' —' ];
        $types = [];

        foreach ( $templates as $template ) {
            $options[ $template['template_id'] ] = $template['title'] . ' (' . $template['type'] . ')';
            $types[ $template['template_id'] ] = $template['type'];
        }

        $repeater->add_control(
            'list_content_template',
            [
                'label' => esc_html__( 'Choose Template', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '0',
                'options' => $options,
                'types' => $types,
                'label_block' => true,
                'condition' => [
                    'list_content_type' => 'template',
                ],
            ]
        );

        $repeater->add_control(
            'custom_class',
            [
                'label' => __( 'CSS Class', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'separator' => 'before',
            ]
        );

        return $repeater->get_controls();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $settings['heading_tag'] = OhioExtraFilter::headingTag( $settings['heading_tag'], 'h4', true );

        $steps = !empty( $settings['steps'] ) ? $settings['steps'] : [];
        $steps_count = count( $steps );
        // 0 keeps every step closed until hovered
        $active_step = ( isset( $settings['active_step'] ) && $settings['active_step'] !== '' ) ? intval( $settings['active_step'] ) : 1;
        $active_step = max( 0, min( $active_step, $steps_count ) );

        $this->addWrapperClass( 'ohio-widget' );
        $this->addWrapperClass( 'process-steps' );
        $this->addWrapperClass( ( $settings['layout'] === 'boxed' ) ? '-boxed' : '-dividers' );

        include( plugin_dir_path( __FILE__ ) . 'process-steps-view.php' );
    }

    /**
     * Prints the "no template" notice with a link to create one
     */
    protected function renderNoTemplateMessage()
    {
        $link = add_query_arg(
            array(
                'post_type'     => 'elementor_library',
                'action'        => 'elementor_new_post',
                '_wpnonce'      => wp_create_nonce( 'elementor_action_new_post' ),
                'template_type' => 'section',
            ),
            esc_url( admin_url( '/edit.php' ) )
        );

        echo '<div>';
        echo __( 'Template is not defined. Select an existing template or create a', 'ohio-extra' );
        echo ' <a class="new-template-link elementor-clickable brand-color" target="_blank" href="' . esc_url( $link ) . '">' . esc_html__( 'new one', 'ohio-extra' ) . '</a>.';
        echo '</div>';
    }
}

\Elementor\Plugin::instance()->widgets_manager->register( new \Ohio_Elementor_Process_Steps_Widget() );
