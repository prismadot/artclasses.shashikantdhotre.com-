<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Wplms_Batch_Courses extends \Elementor\Widget_Base  // We'll use this just to avoid function name conflicts 
{


    public function get_name() {
		return 'batch_courses';
	}

	public function get_title() {
		return __( 'Batch Courses', 'wplms-batches' );
	}

	public function get_icon() {
		return 'vicon vicon-layout-media-center-alt';
	}

	public function get_categories() {
		return [ 'wplms-batches' ];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Controls', 'wplms-batches' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => __( 'Title', 'wplms-batches' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'input_type' => 'text',
				'placeholder' => __( 'Enter Title', 'wplms-batches' ),
			]
		);
		

		$this->end_controls_section();

	}

	protected function render() {

		$settings = $this->get_settings_for_display();

		if(function_exists('bp_get_current_group_id') && !empty(bp_get_current_group_id())){
			$group_id = bp_get_current_group_id();
		}
		$init = VibeBP_Init::init();
		if(empty($group_id)){
			if(!empty($init->group_id)){
				$group_id = $init->group_id;
			}
		}

		if(empty($group_id) && empty($_GET['action'])){
			
			if(empty($init->group_id)){
				global $wpdb,$bp;
				$group_id = $wpdb->get_var("SELECT id FROM {$bp->groups->table_name} LIMIT 0,1");
				$init->group_id = $group_id;
			}else{
				$group_id = $init->group_id;
			}
		}

		if($init->group->id == $group_id){
			$group = $init->group;
		}else if(empty($init->group)){
			$init->group = groups_get_group($group_id);
			$group = $init->group;
		}

        $course_ids = groups_get_groupmeta($group_id,'batch_course',false);
        $course_ids = array_unique($course_ids);
        
        if(!empty($settings['title'])){
        	echo do_shortcode('[heading]'.$settings['title'].'[/heading]');
        }

    	echo '<div class="batch_courses">';

        foreach($course_ids as $course_id){
        	echo '<div class="row">';
        	echo '<div class="col-md-3 col-sm-3">'.get_the_post_thumbnail($course_id,'full').'</div>';
        	echo '<div class="col-md-6 col-sm-6">
        	<h5><a href="'.get_permalink($course_id).'">'.get_the_title($course_id).'</a></h5>';
        	echo '<div class="course_excerpt">'.get_post_field('post_excerpt',$course_id).'</div>';
        	echo '</div><div class="col-md-3 col-sm-3">';
        	$rating = get_post_meta($course_id,'average_rating',true);
        	if(empty($rating)){$rating=0;}
        	echo '<div class="course_rating"><span class="mega_text">'.(empty($rating)?__('N.A','wplms-batches'):$rating).'</span>';
        	echo bp_course_display_rating($rating);
        	if(is_user_logged_in()){
        		$user_id = get_current_user_id();
        		if(bp_course_is_member($course_id,$user_id)){
        			$progress = bp_course_get_user_progress($user_id,$course_id); 
        			echo do_shortcode('[progressbar percentage="'.(empty($progress)?0:$progress).'"]');
        		}
        	}
        	echo '</div>';

        	echo '</div></div><hr />';
        }
        echo '</div><style>
        .batch_courses .course_rating span.mega_text { font-size:2rem; margin:0.5rem }
        </style>';

        
		
	}
}