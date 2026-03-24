<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Wplms_Profile_Batches extends \Elementor\Widget_Base  // We'll use this just to avoid function name conflicts 
{


    public function get_name() {
		return 'profile_batches';
	}

	public function get_title() {
		return __( 'Profile Batches', 'wplms-batches' );
	}

	public function get_icon() {
		return 'vicon vicon-layout-list-thumb-alt';
	}

	public function get_categories() {
		return [ 'wplms' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Controls', 'wplms' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'bg',
			[
				'label' => __( 'Background color', 'wplms' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'placeholder' => '',
			]
		);

		$this->add_control(
			'bordercolor',
			[
				'label' => __( 'Border Color', 'wplms' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'placeholder' => '',
			]
		);

		$this->add_control(
			'color',
			[
				'label' => __( 'Text Color', 'wplms' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'placeholder' => '',
			]
		);

		$this->add_control(
			'content',
			[
				'label' => __( 'content', 'wplms' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => __( 'content', 'wplms' ),
			]
		);

		$this->end_controls_section();

	}

	protected function render() {

		$settings = $this->get_settings_for_display();

		
	}
}