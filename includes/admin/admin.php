<?php

if( !class_exists('BPLVFAdmin') ){
    class BPLVFAdmin{
        function __construct(){
			add_action( 'admin_enqueue_scripts', [$this, 'adminEnqueueScripts'] );
		}

        function adminEnqueueScripts( $hook ) {
			global $typenow;

			if( "voice_feedback" == $typenow ){
				wp_enqueue_script( 'voice-feedback-post-script', BPLVF_DIR_URL. 'build/post-columns.js', [], BPLVF_VERSION, true );
				wp_enqueue_style( 'voice-feedback-post-style', BPLVF_DIR_URL . 'build/post-columns.css', [], BPLVF_VERSION );
			}
			
			if( str_contains( $hook, 'voice_recording_page_dashboard' ) ){
				wp_enqueue_script( 'voice-feedback-admin-script', BPLVF_DIR_URL . 'build/admin-dashboard.js', [ 'react', 'react-dom',  'wp-components', 'wp-i18n', 'wp-api', 'wp-util' ,'lodash', 'wp-media-utils' ,'wp-data','wp-core-data','wp-api-request' ], BPLVF_VERSION, true );
				wp_enqueue_style( 'voice-feedback-admin-style', BPLVF_DIR_URL . 'build/admin-dashboard.css', [], BPLVF_VERSION );
			}
		}
    }
    new BPLVFAdmin;
}