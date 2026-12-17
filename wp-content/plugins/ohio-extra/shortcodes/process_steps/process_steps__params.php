<?php

/**
* WPBakery Page Builder Ohio Process Steps shortcode params
*/

vc_lean_map( 'ohio_process_steps', 'ohio_process_steps_sc_map' );

function ohio_process_steps_sc_map() {
	return array(
		'name' => __( 'Process Steps', 'ohio-extra' ),
		'description' => __( 'Step-by-step process with hover', 'ohio-extra' ),
		'base' => 'ohio_process_steps',
		'category' => __( 'Ohio', 'ohio-extra' ),
		'icon' => OHIO_EXTRA_DIR_URL . 'assets/images/shortcodes/process_icon.svg',
		'is_container' => true,
		'show_settings_on_create' => false,
		'as_parent' => array(
			'only' => 'ohio_process_steps_inner',
		),
		'js_view' => 'VcOhioBackendTtaProcessStepsView',
		'custom_markup' => '
			<div class="vc_tta-container" data-vc-action="collapseAll">
				<div class="vc_general vc_tta vc_tta-accordion vc_tta-color-backend-accordion-white vc_tta-style-flat vc_tta-shape-rounded vc_tta-o-shape-group vc_tta-controls-align-left vc_tta-gap-2">
				<div class="vc_tta-panels vc_clearfix {{container-class}}">
					<div class="vc_tta-panel vc_tta-section-append">
						<div class="vc_tta-panel-heading">
							<h4 class="vc_tta-panel-title vc_tta-controls-icon-position-left">
							<a href="javascript:;" aria-expanded="false" class="vc_tta-backend-add-control">
								<span class="vc_tta-title-text">' . esc_html__( 'Add Step', 'ohio-extra' ) . '</span>
									<i class="vc_tta-controls-icon vc_tta-controls-icon-plus"></i>
								</a>
							</h4>
						</div>
					</div>
				</div>
				</div>
			</div>
		',
		'default_content' => '[ohio_process_steps_inner title="' . esc_attr__( 'Think', 'ohio-extra' ) . '" counter="01"][/ohio_process_steps_inner][ohio_process_steps_inner title="' . esc_attr__( 'Define', 'ohio-extra' ) . '" counter="02"][/ohio_process_steps_inner][ohio_process_steps_inner title="' . esc_attr__( 'Design', 'ohio-extra' ) . '" counter="03"][/ohio_process_steps_inner][ohio_process_steps_inner title="' . esc_attr__( 'Deliver', 'ohio-extra' ) . '" counter="04"][/ohio_process_steps_inner]',
		'params' => array(

			// General.
			array(
				'type' => 'ohio_choose_box',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Layout', 'ohio-extra' ),
				'param_name' => 'layout',
				'value' => array(
					array(
						'icon' => plugin_dir_url( __FILE__ ) . 'images/wpb_params_process_dividers.svg',
						'key' => 'dividers',
						'title' => __( 'With Dividers', 'ohio-extra' ),
					),
					array(
						'icon' => plugin_dir_url( __FILE__ ) . 'images/wpb_params_process_boxed.svg',
						'key' => 'boxed',
						'title' => __( 'Boxed', 'ohio-extra' ),
					),
				),
				'std' => 'dividers',
				'settings' => array( 'default' => 'dividers' ),
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Label', 'ohio-extra' ),
				'description' => __( 'Shown before the counter of the open step, e.g. Step, Phase or Stage.', 'ohio-extra' ),
				'param_name' => 'label',
				'std' => __( 'Step', 'ohio-extra' ),
				'settings' => array( 'default' => __( 'Step', 'ohio-extra' ) ),
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Active Step', 'ohio-extra' ),
				'description' => __( 'The step that is open on page load. Hovering another step opens it. Set 0 to keep all steps closed until hovered.', 'ohio-extra' ),
				'param_name' => 'active_step',
				'std' => '1',
				'settings' => array( 'default' => '1' ),
			),
			array(
				'type' => 'dropdown',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Title HTML Tag', 'ohio-extra' ),
				'param_name' => 'heading_tag',
				'value' => array(
					'h4' => 'h4',
					'h2' => 'h2',
					'h3' => 'h3',
					'h5' => 'h5',
					'h6' => 'h6',
					'div' => 'div',
				),
				'std' => 'h4',
				'settings' => array( 'default' => 'h4' ),
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Step Min Height', 'ohio-extra' ),
				'description' => __( 'Use CSS units, e.g. 320px.', 'ohio-extra' ),
				'param_name' => 'step_min_height',
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Step Min Height (Mobile)', 'ohio-extra' ),
				'description' => __( 'On screens up to 768px, e.g. 0. Leave empty to keep Step Min Height.', 'ohio-extra' ),
				'param_name' => 'step_min_height_mobile',
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Gap', 'ohio-extra' ),
				'description' => __( 'Space between steps, in CSS units, e.g. 24px. With Dividers, it is the space on each side of a divider.', 'ohio-extra' ),
				'param_name' => 'steps_gap',
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Content Gap', 'ohio-extra' ),
				'description' => __( 'Space between the step header and its content, in CSS units, e.g. 48px.', 'ohio-extra' ),
				'param_name' => 'content_gap',
			),
			array(
				'type' => 'textfield',
				'group' => __( 'General', 'ohio-extra' ),
				'heading' => __( 'Step Corners', 'ohio-extra' ),
				'description' => __( 'Corner radius of the boxed steps, in CSS units, e.g. 24px.', 'ohio-extra' ),
				'param_name' => 'step_corners',
				'dependency' => array(
					'element' => 'layout',
					'value' => array(
						'boxed'
					)
				),
			),

			// Styles.
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Title Color', 'ohio-extra' ),
				'param_name' => 'title_color',
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Title Color (Active)', 'ohio-extra' ),
				'param_name' => 'title_active_color',
			),
			array(
				'type' => 'ohio_typography',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Title Typography', 'ohio-extra' ),
				'param_name' => 'title_typo',
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Label Color', 'ohio-extra' ),
				'param_name' => 'label_color',
				'dependency' => array(
					'element' => 'label',
					'not_empty' => true,
				),
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Counter Color', 'ohio-extra' ),
				'param_name' => 'counter_color',
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Label Color (Active)', 'ohio-extra' ),
				'param_name' => 'label_active_color',
				'dependency' => array(
					'element' => 'label',
					'not_empty' => true,
				),
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Counter Color (Active)', 'ohio-extra' ),
				'param_name' => 'counter_active_color',
			),
			array(
				'type' => 'ohio_typography',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Label & Counter Typography', 'ohio-extra' ),
				'param_name' => 'label_typo',
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Content Color', 'ohio-extra' ),
				'param_name' => 'content_color',
			),
			array(
				'type' => 'ohio_typography',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Content Typography', 'ohio-extra' ),
				'param_name' => 'content_typo',
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Divider Color', 'ohio-extra' ),
				'param_name' => 'divider_color',
				'dependency' => array(
					'element' => 'layout',
					'value' => array( 'dividers' ),
				),
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Step Background', 'ohio-extra' ),
				'param_name' => 'step_bg_color',
				'dependency' => array(
					'element' => 'layout',
					'value' => array( 'boxed' ),
				),
			),
			array(
				'type' => 'ohio_colorpicker',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Step Background (Active)', 'ohio-extra' ),
				'param_name' => 'step_active_bg_color',
				'dependency' => array(
					'element' => 'layout',
					'value' => array( 'boxed' ),
				),
			),
			array(
				'type' => 'dropdown',
				'group' => __( 'Styles', 'ohio-extra' ),
				'heading' => __( 'Dark Mode Background', 'ohio-extra' ),
				'param_name' => 'dark_mode_scheme',
				'value' => array(
					__( 'None', 'ohio-extra' ) => 'none',
					__( 'Inherited', 'ohio-extra' ) => 'dark',
					__( 'Lighter Tint', 'ohio-extra' ) => 'light'
				),
				'dependency' => array(
					'element' => 'layout',
					'value' => array( 'boxed' ),
				),
			),

			// Design Options.
			array(
				'type' => 'css_editor',
				'heading' => __( 'CSS', 'ohio-extra' ),
				'param_name' => 'content_styles',
				'group' => __( 'Design Options', 'ohio-extra' ),
			),
			array(
				'type' => 'ohio_divider',
				'group' => __( 'Design Options', 'ohio-extra' ),
				'param_name' => 'other_settings_title',
				'value' => __( 'Other', 'ohio-extra' ),
			),
			array(
				'type' => 'textfield',
				'group' => __( 'Design Options', 'ohio-extra' ),
				'heading' => __( 'CSS Class', 'ohio-extra' ),
				'param_name' => 'css_class',
				'description' => __( 'Style particular content element differently - add a class name and refer to it in custom CSS.', 'ohio-extra' ),
			),

			// Appear Effect.
			array(
				'type' => 'dropdown',
				'group' => __( 'Appear Effect', 'ohio-extra' ),
				'heading' => __( 'Appear Effect', 'ohio-extra' ),
				'param_name' => 'appearance_effect',
				'value' => array(
					__( 'None', 'ohio-extra' ) => 'none',
					__( 'Fade Up', 'ohio-extra' ) => 'fade-up',
					__( 'Fade Down', 'ohio-extra' ) => 'fade-down',
					__( 'Fade Left', 'ohio-extra' ) => 'fade-left',
					__( 'Fade Right', 'ohio-extra' ) => 'fade-right',
					__( 'Flip Up', 'ohio-extra' ) => 'flip-up',
					__( 'Flip Down', 'ohio-extra' ) => 'flip-down',
					__( 'Zoom In', 'ohio-extra' ) => 'zoom-in',
					__( 'Zoom Out', 'ohio-extra' ) => 'zoom-out'
				)
			),
			array(
				'type' => 'textfield',
				'group' => __( 'Appear Effect', 'ohio-extra' ),
				'heading' => __( 'Animation Duration', 'ohio-extra' ),
				'param_name' => 'appearance_duration',
				'description' => __( 'Duration accept values from 50 to 3000 (ms), with step 50.', 'ohio-extra' ),
			),
			array(
				'type' => 'textfield',
				'group' => __( 'Appear Effect', 'ohio-extra' ),
				'heading' => __( 'Animation Delay', 'ohio-extra' ),
				'param_name' => 'appearance_delay',
				'description' => __( 'A delay before animation, accepted values are in range from 50 to 3000 (ms), with a step of 50.', 'ohio-extra' ),
			),
			array(
				'type' => 'ohio_check',
				'group' => __( 'Appear Effect', 'ohio-extra' ),
				'heading' => __( 'Animation Repeat', 'ohio-extra' ),
				'description' => __( 'Repeat animation while scrolling page up and down', 'ohio-extra' ),
				'param_name' => 'appearance_once',
				'value' => array(
					__( 'Yes', 'ohio-extra' ) => '1'
				)
			),
		)
	);
}

if ( class_exists( 'WPBakeryShortCode' ) ) {
	class WPBakeryShortCode_Ohio_Process_Steps extends WPBakeryShortCode {
		protected $controls_css_settings = 'out-tc vc_controls-content-widget';

		public function __construct( $settings ) {
			parent::__construct( $settings );
		}

		public function contentAdmin( $atts, $content = null ) {
			$width = $custom_markup = '';
			$shortcode_attributes = array( 'width' => '1/1' );
			foreach ( $this->settings['params'] as $param ) {
				if ( 'content' !== $param['param_name'] ) {
					$shortcode_attributes[ $param['param_name'] ] = isset( $param['value'] ) ? $param['value'] : null;
				} elseif ( 'content' === $param['param_name'] && null === $content ) {
					$content = $param['value'];
				}
			}
			extract( shortcode_atts( $shortcode_attributes, $atts ) );

			$elem = $this->getElementHolder( $width );

			$inner = '';
			foreach ( $this->settings['params'] as $param ) {
				$param_value = isset( ${$param['param_name']} ) ? ${$param['param_name']} : '';
				if ( is_array( $param_value ) ) {
					// Get first element from the array
					reset( $param_value );
					$first_key = key( $param_value );
					$param_value = $param_value[ $first_key ];
				}
				$inner .= $this->singleParamHtmlHolder( $param, $param_value );
			}

			$tmp = '';

			if ( isset( $this->settings['custom_markup'] ) && '' !== $this->settings['custom_markup'] ) {
				if ( '' !== $content ) {
					$custom_markup = str_ireplace( '%content%', $tmp . $content, $this->settings['custom_markup'] );
				} elseif ( '' === $content && isset( $this->settings['default_content_in_template'] ) && '' !== $this->settings['default_content_in_template'] ) {
					$custom_markup = str_ireplace( '%content%', $this->settings['default_content_in_template'], $this->settings['custom_markup'] );
				} else {
					$custom_markup = str_ireplace( '%content%', '', $this->settings['custom_markup'] );
				}
				$inner .= do_shortcode( $custom_markup );
			}
			$output = str_ireplace( '%wpb_element_content%', $inner, $elem );

			return $output;
		}
	}
}