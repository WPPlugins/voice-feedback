<?php

/**
 * Plugin Name:   Voice Feedback 
 * Description:   Send Voice feedback to the site admin on the go. User can embed the voice feedback form in the contact form by shortcode. 
 * Version:       1.0.2
 * Author:        bPlugins
 * Author URI:    https://bplugins.com
 * License:       GPLv3
 * License URI:   https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain:   voice-feedback
 * @fs_free_only, bsdk_config.json, /bplugins_sdk
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
// Exit if accessed directly
if ( function_exists( 'vf_fs' ) ) {
    register_activation_hook( __FILE__, function () {
        if ( is_plugin_active( 'voice_feedback/voice_feedback.php' ) ) {
            deactivate_plugins( 'voice_feedback/voice_feedback.php' );
        }
        if ( is_plugin_active( 'voice_feedback-pro/voice_feedback.php' ) ) {
            deactivate_plugins( 'voice_feedback-pro/voice_feedback.php' );
        }
    } );
} else {
    define( 'BPLVF_DIR_PATH', plugin_dir_path( __FILE__ ) );
    define( 'BPLVF_DIR_URL', plugin_dir_url( __FILE__ ) );
    define( 'BPLVF_VERSION', "1.0.2" );
    define( 'BPLVF_HAS_FREE', 'voice-feedback/voice-feedback.php' === plugin_basename( __FILE__ ) );
    define( 'BPLVF_HAS_PRO', 'voice-feedback-pro/voice-feedback.php' === plugin_basename( __FILE__ ) );
    if ( !function_exists( 'vf_fs' ) ) {
        // Create a helper function for easy SDK access.
        function vf_fs() {
            global $vf_fs;
            if ( !isset( $vf_fs ) ) {
                $fsStartPath = dirname( __FILE__ ) . '/freemius/start.php';
                $bSDKInitPath = dirname( __FILE__ ) . '/bplugins_sdk/init.php';
                if ( BPLVF_HAS_PRO && file_exists( $fsStartPath ) ) {
                    require_once $fsStartPath;
                } else {
                    if ( BPLVF_HAS_FREE && file_exists( $bSDKInitPath ) ) {
                        require_once $bSDKInitPath;
                    }
                }
                $bplvfConfig = [
                    'id'                  => '19712',
                    'slug'                => 'voice-feedback',
                    'premium_slug'        => 'voice-feedback-pro',
                    'type'                => 'plugin',
                    'public_key'          => 'pk_e2acd90aa2e40812def1d0880deae',
                    'is_premium'          => true,
                    'premium_suffix'      => 'Pro',
                    'has_premium_version' => true,
                    'has_addons'          => false,
                    'has_paid_plans'      => true,
                    'trial'               => array(
                        'days'               => 7,
                        'is_require_payment' => false,
                    ),
                    'menu'                => array(
                        'slug'       => 'edit.php?post_type=voice_recording',
                        'first-path' => 'edit.php?post_type=voice_recording&page=dashboard#/welcome',
                        'support'    => false,
                    ),
                ];
                $vf_fs = ( BPLVF_HAS_PRO && file_exists( $fsStartPath ) ? fs_dynamic_init( $bplvfConfig ) : fs_lite_dynamic_init( $bplvfConfig ) );
            }
            return $vf_fs;
        }

        // Init Freemius.
        vf_fs();
        // Signal that SDK was initiated.
        do_action( 'vf_fs_loaded' );
    }
    // Load Main Plugin Class
    require_once BPLVF_DIR_PATH . 'includes/class-bplvfVoiceFeedback.php';
    // Initialize the plugin
    new BPLVFVoiceFeedback();
}