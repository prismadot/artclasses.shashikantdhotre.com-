<?php
/*
Plugin Name: WPLMS Batches
Plugin URI: http://www.vibethemes.com/
Description: This plugin extends WPLMS LMS Platform to Support Batches/Classes for Courses
Version: 4.4
Author: Vibethemes
Author URI: http://www.vibethemes.com/
Text Domain: wplms-batches
Domain Path: /languages/
*/
if ( !defined( 'ABSPATH' ) ) exit;  
/*  Copyright 2016 VibeThemes  (email: vibethemes@gmail.com) */


if( !defined('WPLMS_BATCHES_VERSION')){
    define( 'WPLMS_BATCHES_VERSION', '4.4'); 
}

if( !defined('WPLMS_BATCHES_UPDATE_URL')){
    define( 'WPLMS_BATCHES_UPDATE_URL', 'https://wplms.io' ); 
}
if( !defined('WPLMS_BATCHES_ITEM_ID')){
    define( 'WPLMS_BATCHES_ITEM_ID', 2491 ); 
}



include_once 'includes/class.updater.php';
include_once 'includes/class.config.php';

$active_components = get_option('bp-active-components');


if(!empty($active_components['groups'])){
    include_once 'includes/class.template.php';
    include_once 'includes/class.admin.php';
    include_once 'includes/class.init.php';
    include_once 'includes/class.functions.php';
    include_once 'includes/class.filters.php';
    include_once 'includes/class.actions.php';
    
    include_once 'includes/buy_batch/buy_batch_class.php';
    include_once 'includes/buy_batch/buy_batch_filters.php';
    include_once 'includes/buy_batch/buy_batch_actions.php';
    
    include_once 'vibebp/includes/class.init.php';
    include_once 'vibebp/includes/class.filters.php';    
    include_once 'includes/class.elementor.php';    

    
    include_once 'includes/class.v4.php';

    add_action('bp_include','wplms_batches_load_filess');
    function wplms_batches_load_filess(){
        include_once 'includes/batches/create.php';
        include_once 'includes/batches/statistics.php';
        include_once 'includes/batches/batches.php';
        include_once 'includes/batches/calendar.php';
    }
    
}else{
    add_action('bp_loaded',function(){
        if(function_exists('bp_is_active')){
            if(bp_is_active('groups')){
                add_action('admin_notices', function(){ echo '<div class="update-nag notice"><p>'.sprintf(__('WPLMS Batches requires an active BuddyPress Groups component, %s click here to enable %s','wplms-batches'),'<a href="'.admin_url( 'options-general.php?page=bp-components' ).'">','</a>').'</p></div>';});
            }
        }else{
            //BuddyPress not active !
            add_action('admin_notices', function(){ echo '<div class="update-nag notice"><p>'.__('WPLMS Batches requires BuddyPress to be installed and active.','wplms-batches').'</p></div>';});
        }
    });
}




add_action('plugins_loaded',function(){
    if(defined('WPLMS_PLUGIN_VERSION')){

        include_once 'vibebp/includes/class.api.php';
    }else{
        include_once 'includes/class.api.php';
    }
});

add_action('plugins_loaded','wplms_batches_translations');
function wplms_batches_translations(){
    $locale = apply_filters("plugin_locale", get_locale(), 'wplms-batches');
    $lang_dir = dirname( __FILE__ ) . '/languages/';
    $mofile        = sprintf( '%1$s-%2$s.mo', 'wplms-batches', $locale );
    $mofile_local  = $lang_dir . $mofile;
    $mofile_global = WP_LANG_DIR . '/plugins/' . $mofile;

    if ( file_exists( $mofile_global ) ) {
        load_textdomain( 'wplms-batches', $mofile_global );
    } else {
        load_textdomain( 'wplms-batches', $mofile_local );
    }  
}

function Wplms_Batches_Plugin_updater() {
    $license_key = trim( get_option( 'wplms_batches_license_key' ) );
    $edd_updater = new Wplms_Batches_Plugin_Updater( WPLMS_BATCHES_UPDATE_URL, __FILE__, array(
            'version'   => WPLMS_BATCHES_VERSION,
            'license'   => $license_key,
            'item_name' => 'WPLMS Batches',
            'item_id'   => WPLMS_BATCHES_ITEM_ID,
            'author'    => 'VibeThemes'
        )
    );
}
add_action( 'admin_init', 'Wplms_Batches_Plugin_updater', 0 );
