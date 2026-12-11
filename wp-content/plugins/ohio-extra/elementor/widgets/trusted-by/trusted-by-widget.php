<?php
class Ohio_Elementor_Trusted_By_Widget extends Ohio_Elementor_Widget_Base {

    public function get_name()
    {
        return 'ohio_trusted_by';
    }

    public function get_title()
    {
        return __( 'Trusted By', 'ohio-extra' );
    }

    public function get_icon()
    {
        return 'ohio-icon-sc-team-members';
    }

    public function get_keywords()
    {
        return [ 'trusted', 'avatars', 'social proof', 'customers', 'reviews' ];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Trusted By', 'ohio-extra' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'avatars',
            [
                'label' => __( 'Avatars', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'description' => __( 'Square images work best. Shown in the selected order, each next avatar overlaps the previous one.', 'ohio-extra' ),
                'default' => [],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'avatar_size',
            [
                'label' => __( 'Avatar Size', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'small' => __( 'Small', 'ohio-extra' ),
                    'default' => __( 'Default', 'ohio-extra' ),
                    'large' => __( 'Large', 'ohio-extra' ),
                ],
                'default' => 'default',
            ]
        );

        $this->add_control(
            'outline',
            [
                'label' => __( 'Outline', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'ohio-extra' ),
                'label_off' => __( 'No', 'ohio-extra' ),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => __( 'Alignment', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'ohio-extra' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'ohio-extra' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'ohio-extra' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'toggle' => false,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __( 'Title', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Trusted by', 'ohio-extra' ),
                'label_block' => true,
                'separator' => 'before',
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'heading_tag',
            [
                'label' => __( 'Title HTML Tag', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'div',
                'options' => [
                    'div' => 'div',
                    'h1' => 'h1',
                    'h2' => 'h2',
                    'h3' => 'h3',
                    'h4' => 'h4',
                    'h5' => 'h5',
                    'h6' => 'h6',
                ],
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => __( 'Subtitle', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( '2.3K+ leadership teams', 'ohio-extra' ),
                'label_block' => true,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->add_control(
            'use_link',
            [
                'label' => __( 'Add Link?', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'ohio-extra' ),
                'label_off' => __( 'No', 'ohio-extra' ),
                'return_value' => 'yes',
                'default' => '',
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => __( 'URL', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'ohio-extra' ),
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'condition' => [
                    'use_link' => 'yes',
                ],
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->end_controls_section();

        // Styles
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Trusted By', 'ohio-extra' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __( 'Title Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trusted-by-title' => 'color:{{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __( 'Title Typography', 'ohio-extra' ),
                'selector' => '{{WRAPPER}} .trusted-by-title',
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label' => __( 'Subtitle Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trusted-by-subtitle' => 'color:{{VALUE}}',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'label' => __( 'Subtitle Typography', 'ohio-extra' ),
                'selector' => '{{WRAPPER}} .trusted-by-subtitle',
            ]
        );

        $this->add_control(
            'outline_color',
            [
                'label' => __( 'Outline Color', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .trusted-by.-outlined .avatar' => 'border-color:{{VALUE}}',
                ],
                'condition' => [
                    'outline' => 'yes',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'outline_width',
            [
                'label' => __( 'Outline Width', 'ohio-extra' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 8,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .trusted-by.-outlined .avatar' => 'border-width:{{SIZE}}{{UNIT}}',
                ],
                'condition' => [
                    'outline' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        switch ( $settings['avatar_size'] ?? 'default' ) {
            case 'small':
                $this->addWrapperClass( '-small' );
                break;
            case 'large':
                $this->addWrapperClass( '-large' );
                break;
        }

        if ( ! empty( $settings['outline'] ) ) {
            $this->addWrapperClass( '-outlined' );
        }

        $align_classes = '';
        switch ( $settings['alignment'] ?? 'left' ) {
            case 'center':
                $align_classes = '-center';
                break;
            case 'right':
                $align_classes = '-right';
                break;
        }

        $avatar_class = 'avatar';
        if ( ( $settings['avatar_size'] ?? '' ) == 'small' ) {
            $avatar_class .= ' -small';
        } elseif ( ( $settings['avatar_size'] ?? '' ) == 'large' ) {
            $avatar_class .= ' -large';
        }

        // Avatars: selected images, or 4 empty placeholders so the layout is visible on insert
        $avatars = [];
        if ( ! empty( $settings['avatars'] ) && is_array( $settings['avatars'] ) ) {
            foreach ( $settings['avatars'] as $image ) {
                if ( empty( $image['id'] ) && empty( $image['url'] ) ) continue;
                $avatars[] = [
                    'id' => ! empty( $image['id'] ) ? intval( $image['id'] ) : 0,
                    'url' => ! empty( $image['url'] ) ? $image['url'] : '',
                ];
            }
        }

        $heading_tag = OhioExtraFilter::headingTag( $settings['heading_tag'] ?? 'div', 'div', true );
        $has_link = ! empty( $settings['use_link'] ) && ! empty( $settings['link']['url'] );

        include( plugin_dir_path( __FILE__ ) . 'trusted-by-view.php' );
    }
}

\Elementor\Plugin::instance()->widgets_manager->register( new \Ohio_Elementor_Trusted_By_Widget() );
