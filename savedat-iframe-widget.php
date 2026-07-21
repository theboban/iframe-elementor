<?php
/**
 * Plugin Name: SaveDat Iframe Widget for Elementor
 * Description: Custom iframe widget for Elementor with Dynamic Tags support for ACF and JetEngine fields.
 * Version: 1.0.0
 * Author: Владимир Козлов
 * Text Domain: savedat-iframe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'plugins_loaded', function () {

	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	add_action( 'elementor/elements/categories_registered', function ( $elements_manager ) {

		$elements_manager->add_category(
			'savedat',
			[
				'title' => esc_html__( 'SaveDat', 'savedat-iframe' ),
				'icon'  => 'fa fa-plug',
			]
		);

	} );

	add_action( 'elementor/widgets/register', function ( $widgets_manager ) {

		if ( class_exists( 'SaveDat_Iframe_Widget' ) ) {
			return;
		}

		class SaveDat_Iframe_Widget extends \Elementor\Widget_Base {

			public function get_name() {
				return 'savedat_iframe';
			}

			public function get_title() {
				return esc_html__( 'SaveDat Iframe', 'savedat-iframe' );
			}

			public function get_icon() {
				return 'eicon-frame-expand';
			}

			public function get_categories() {
				return [ 'savedat' ];
			}

			public function get_keywords() {
				return [
					'iframe',
					'frame',
					'embed',
					'video',
					'acf',
					'jetengine',
					'dynamic',
					'savedat',
				];
			}

			protected function register_controls() {

				$this->start_controls_section(
					'section_content',
					[
						'label' => esc_html__( 'Iframe', 'savedat-iframe' ),
						'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
					]
				);

				$this->add_control(
					'iframe_url',
					[
						'label'       => esc_html__( 'Iframe URL', 'savedat-iframe' ),
						'type'        => \Elementor\Controls_Manager::URL,
						'placeholder' => 'https://example.com/embed',
						'label_block' => true,
						'dynamic'     => [
							'active' => true,
						],
					]
				);

				$this->add_control(
					'iframe_title',
					[
						'label'       => esc_html__( 'Title', 'savedat-iframe' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'default'     => esc_html__( 'Iframe content', 'savedat-iframe' ),
						'placeholder' => esc_html__( 'Iframe title', 'savedat-iframe' ),
						'label_block' => true,
						'dynamic'     => [
							'active' => true,
						],
					]
				);

				$this->add_responsive_control(
					'iframe_height',
					[
						'label'      => esc_html__( 'Height', 'savedat-iframe' ),
						'type'       => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ 'px', 'vh' ],
						'range'      => [
							'px' => [
								'min' => 100,
								'max' => 2000,
							],
							'vh' => [
								'min' => 10,
								'max' => 100,
							],
						],
						'default'    => [
							'size' => 600,
							'unit' => 'px',
						],
						'selectors'  => [
							'{{WRAPPER}} .savedat-iframe-widget iframe' => 'height: {{SIZE}}{{UNIT}};',
						],
					]
				);

				$this->add_control(
					'lazy_load',
					[
						'label'        => esc_html__( 'Lazy Load', 'savedat-iframe' ),
						'type'         => \Elementor\Controls_Manager::SWITCHER,
						'label_on'     => esc_html__( 'Yes', 'savedat-iframe' ),
						'label_off'    => esc_html__( 'No', 'savedat-iframe' ),
						'return_value' => 'yes',
						'default'      => 'yes',
					]
				);

				$this->add_control(
					'allow_fullscreen',
					[
						'label'        => esc_html__( 'Allow Fullscreen', 'savedat-iframe' ),
						'type'         => \Elementor\Controls_Manager::SWITCHER,
						'label_on'     => esc_html__( 'Yes', 'savedat-iframe' ),
						'label_off'    => esc_html__( 'No', 'savedat-iframe' ),
						'return_value' => 'yes',
						'default'      => 'yes',
					]
				);

				$this->add_control(
					'iframe_allow',
					[
						'label'       => esc_html__( 'Allow', 'savedat-iframe' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'default'     => 'fullscreen; autoplay; clipboard-write; encrypted-media; picture-in-picture',
						'placeholder' => 'fullscreen; autoplay; clipboard-write',
						'label_block' => true,
						'dynamic'     => [
							'active' => true,
						],
					]
				);

				$this->add_control(
					'iframe_sandbox',
					[
						'label'       => esc_html__( 'Sandbox', 'savedat-iframe' ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'default'     => '',
						'placeholder' => 'allow-scripts allow-same-origin allow-forms allow-popups',
						'description' => esc_html__( 'Оставьте пустым, если sandbox не нужен.', 'savedat-iframe' ),
						'label_block' => true,
						'dynamic'     => [
							'active' => true,
						],
					]
				);

				$this->end_controls_section();

				$this->start_controls_section(
					'section_style',
					[
						'label' => esc_html__( 'Style', 'savedat-iframe' ),
						'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
					]
				);

				$this->add_responsive_control(
					'iframe_width',
					[
						'label'      => esc_html__( 'Width', 'savedat-iframe' ),
						'type'       => \Elementor\Controls_Manager::SLIDER,
						'size_units' => [ '%', 'px', 'vw' ],
						'range'      => [
							'%' => [
								'min' => 10,
								'max' => 100,
							],
							'px' => [
								'min' => 100,
								'max' => 2000,
							],
							'vw' => [
								'min' => 10,
								'max' => 100,
							],
						],
						'default'    => [
							'size' => 100,
							'unit' => '%',
						],
						'selectors'  => [
							'{{WRAPPER}} .savedat-iframe-widget iframe' => 'width: {{SIZE}}{{UNIT}};',
						],
					]
				);

				$this->add_responsive_control(
					'iframe_border_radius',
					[
						'label'      => esc_html__( 'Border Radius', 'savedat-iframe' ),
						'type'       => \Elementor\Controls_Manager::DIMENSIONS,
						'size_units' => [ 'px', '%', 'em', 'rem' ],
						'selectors'  => [
							'{{WRAPPER}} .savedat-iframe-widget iframe' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);

				$this->add_group_control(
					\Elementor\Group_Control_Border::get_type(),
					[
						'name'     => 'iframe_border',
						'label'    => esc_html__( 'Border', 'savedat-iframe' ),
						'selector' => '{{WRAPPER}} .savedat-iframe-widget iframe',
					]
				);

				$this->add_group_control(
					\Elementor\Group_Control_Box_Shadow::get_type(),
					[
						'name'     => 'iframe_box_shadow',
						'label'    => esc_html__( 'Box Shadow', 'savedat-iframe' ),
						'selector' => '{{WRAPPER}} .savedat-iframe-widget iframe',
					]
				);

				$this->end_controls_section();
			}

			private function get_iframe_url_from_settings( $settings ) {

				$iframe_url = '';

				if ( ! empty( $settings['iframe_url'] ) ) {

					if ( is_array( $settings['iframe_url'] ) && ! empty( $settings['iframe_url']['url'] ) ) {
						$iframe_url = $settings['iframe_url']['url'];
					}

					if ( is_string( $settings['iframe_url'] ) ) {
						$iframe_url = $settings['iframe_url'];
					}
				}

				$iframe_url = trim( $iframe_url );

				if ( empty( $iframe_url ) ) {
					return '';
				}

				return esc_url( $iframe_url );
			}

			private function clean_iframe_attribute( $value ) {

				if ( empty( $value ) || ! is_string( $value ) ) {
					return '';
				}

				$value = wp_strip_all_tags( $value );
				$value = trim( $value );

				return $value;
			}

			protected function render() {

				$settings = $this->get_settings_for_display();

				$url = $this->get_iframe_url_from_settings( $settings );

				if ( empty( $url ) ) {

					if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
						echo '<div class="savedat-iframe-widget-empty" style="padding:16px;border:1px dashed #999;">Добавьте iframe URL или выберите динамическое поле ACF / JetEngine.</div>';
					}

					return;
				}

				$title   = ! empty( $settings['iframe_title'] ) ? $this->clean_iframe_attribute( $settings['iframe_title'] ) : 'Iframe content';
				$allow   = ! empty( $settings['iframe_allow'] ) ? $this->clean_iframe_attribute( $settings['iframe_allow'] ) : '';
				$sandbox = ! empty( $settings['iframe_sandbox'] ) ? $this->clean_iframe_attribute( $settings['iframe_sandbox'] ) : '';

				$this->add_render_attribute(
					'iframe',
					[
						'src'   => $url,
						'title' => $title,
					]
				);

				if ( ! empty( $allow ) ) {
					$this->add_render_attribute( 'iframe', 'allow', $allow );
				}

				if ( ! empty( $sandbox ) ) {
					$this->add_render_attribute( 'iframe', 'sandbox', $sandbox );
				}

				if ( ! empty( $settings['lazy_load'] ) && 'yes' === $settings['lazy_load'] ) {
					$this->add_render_attribute( 'iframe', 'loading', 'lazy' );
				}

				if ( ! empty( $settings['allow_fullscreen'] ) && 'yes' === $settings['allow_fullscreen'] ) {
					$this->add_render_attribute( 'iframe', 'allowfullscreen', 'allowfullscreen' );
				}

				$this->add_render_attribute(
					'iframe',
					'style',
					'display:block;border:0;max-width:100%;'
				);

				?>
				<div class="savedat-iframe-widget">
					<iframe <?php echo $this->get_render_attribute_string( 'iframe' ); ?>></iframe>
				</div>
				<?php
			}
		}

		$widgets_manager->register( new \SaveDat_Iframe_Widget() );

	} );

} );
