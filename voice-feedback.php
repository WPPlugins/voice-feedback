<?php
/**
 * Plugin Name:       Voice Feedback – Collect Anonymous Voice Messages & Real User Insights Instantly
 * Description:       Let visitors record and send voice feedback to the site admin. Add the recorder site-wide, with a block, or with a shortcode.
 * Version:           2.2.6
 * Requires at least: 6.5
 * Requires PHP:      7.1
 * Author:            bPlugins
 * Author URI:        https://bplugins.com
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain:       voice-feedback
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( function_exists( 'bplvf' ) ) {
	bplvf()->set_basename( true, __FILE__ );
} else {
	define( 'BPLVF_DIR_PATH', plugin_dir_path( __FILE__ ) );
	define( 'BPLVF_DIR_URL', plugin_dir_url( __FILE__ ) );
	define( 'BPLVF_VERSION', '2.2.6' );

	/*
	 * Make sure every file the plugin needs is present before loading anything,
	 * so an incomplete upload shows an admin notice instead of a fatal error.
	 */
	$bplvf_required_files = [
		'vendor/freemius/start.php',
		'includes/class-bplvf-main.php',
	];
	$bplvf_missing_files  = [];
	foreach ( $bplvf_required_files as $bplvf_file ) {
		if ( ! file_exists( BPLVF_DIR_PATH . $bplvf_file ) ) {
			$bplvf_missing_files[] = $bplvf_file;
		}
	}

	if ( ! empty( $bplvf_missing_files ) ) {
		add_action(
			'admin_notices',
			function () use ( $bplvf_missing_files ) {
				if ( ! current_user_can( 'activate_plugins' ) ) {
					return;
				}
				printf(
					'<div class="notice notice-error"><p>%s <code>%s</code></p></div>',
					esc_html__( 'Voice Feedback could not start because some plugin files are missing. Please reinstall the plugin. Missing:', 'voice-feedback' ),
					esc_html( implode( ', ', $bplvf_missing_files ) )
				);
			}
		);
		return;
	}

	if ( ! function_exists( 'bplvf' ) ) {
		/**
		 * Helper function for easy Freemius SDK access.
		 *
		 * Freemius only sends data after the administrator explicitly opts in.
		 */
		function bplvf() {
			global $bplvf;

			if ( ! isset( $bplvf ) ) {
				require_once BPLVF_DIR_PATH . 'vendor/freemius/start.php';

				$bplvf = fs_dynamic_init(
					[
						'id'                  => '19712',
						'slug'                => 'voice-feedback',
						'premium_slug'        => 'voice-feedback-pro',
						'type'                => 'plugin',
						'public_key'          => 'pk_e2acd90aa2e40812def1d0880deae',
						'is_premium'          => false,
						'premium_suffix'      => 'Pro',
						'has_premium_version' => true,
						'has_addons'          => false,
						'has_paid_plans'      => true,
						'has_affiliation'     => 'selected',
						'menu'                => [
							'slug'        => 'voice-feedback',
							'first-path'  => 'admin.php?page=bplvf-dashboard',
							'contact'     => false,
							'support'     => false,
							'affiliation' => false,
						],
					]
				);
			}

			return $bplvf;
		}

		// Init Freemius.
		bplvf();
		// Signal that SDK was initiated.
		do_action( 'bplvf_loaded' );
	}

	// Load main plugin class.
	require_once BPLVF_DIR_PATH . 'includes/class-bplvf-main.php';
	new BPLVF_VoiceFeedback();

	// Remember mail errors so the email notification class can report them.
	add_action(
		'wp_mail_failed',
		function ( $error ) {
			if ( is_wp_error( $error ) && class_exists( 'BPLVF_Handle_Email_Notification' ) ) {
				BPLVF_Handle_Email_Notification::$mail_error = $error->get_error_message();
			}
		}
	);
}
