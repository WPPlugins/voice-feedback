<?php
/*
Plugin Name: Voice Feedback
Description: Send Voice feedback to the site admin on the go. User can embed the voice feedback form in the contact form by shortcode.
Version: 1.0
Author: bPlugins
License:           GPL v2 or later
Text Domain:       voice-feedback
License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
*/

if (! defined('ABSPATH')) exit; // Exit if accessed directly

define('VOICE_FEEDBACK_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('VOICE_FEEDBACK_PLUGIN_URL', plugin_dir_url(__FILE__));
define('VOICE_FEEDBACK_PLUGIN_VERSION', time());

// Register scripts and styles
add_action('wp_enqueue_scripts', function () {
    wp_register_script('wavesurfer', VOICE_FEEDBACK_PLUGIN_URL . 'assets/js/wavesurfer.min.js', [], '7.9.4', true);
    wp_register_script('voice-feedback', plugin_dir_url(__FILE__) . 'voice-recorder.js', ['wavesurfer'], VOICE_FEEDBACK_PLUGIN_VERSION, true);
    wp_register_style('voice-feedback-css', plugin_dir_url(__FILE__) . 'voice-recorder.css', [], VOICE_FEEDBACK_PLUGIN_VERSION);

    wp_localize_script('voice-feedback', 'voiceRecorder', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('voice_feedback_nonce')
    ]);
});

add_shortcode('voice_feedback', function () {
    wp_enqueue_script('voice-feedback');
    wp_enqueue_style('voice-feedback-css');
    return '
<div id="voice-feedback-wrapper">
    <div id="waveform"></div>
    <div class="feedback-buttons">
        <button id="startBtn" class="rec-btn">🎙️ Tap to Record</button>
        <button id="stopBtn" class="rec-btn" disabled>⏹️ Stop</button>
        <button id="playBtn" class="rec-btn" disabled>▶️ Play</button>
        <button id="sendBtn" class="rec-btn" disabled>📤 Send</button>
    </div>
    <audio id="audioPlayback" controls style="display:none;"></audio>
</div>
';
});

// Handle audio upload via AJAX
add_action('wp_ajax_nopriv_save_audio', 'voice_feedback_handle_upload');
add_action('wp_ajax_save_audio', 'voice_feedback_handle_upload');

function voice_feedback_handle_upload()
{
    if (
        !isset($_POST['nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'voice_feedback_nonce')
    ) {
        wp_send_json_error('Invalid nonce.');
    }

    if (!isset($_FILES['audio']) || !isset($_FILES['audio']['error']) || $_FILES['audio']['error'] !== UPLOAD_ERR_OK) {
        wp_send_json_error('No audio file uploaded or file error.'); // Send JSON error response and exit the functio
    }

    // Include WordPress file handling functions
    require_once ABSPATH . 'wp-admin/includes/file.php';




    $file = [
        'name'     => isset($_FILES['audio']['name']) ? sanitize_file_name($_FILES['audio']['name']) : '',
        'type'     => isset($_FILES['audio']['type']) ? sanitize_text_field($_FILES['audio']['type']) : '',
        'tmp_name' => isset($_FILES['audio']['tmp_name']) ? sanitize_text_field($_FILES['audio']['tmp_name']) : '',
        'error'    => isset($_FILES['audio']['error']) ? sanitize_text_field($_FILES['audio']['error']) : '',
        'size'     => isset($_FILES['audio']['size']) ? (int) $_FILES['audio']['size'] : 0,
    ];


    // Validate MIME type (optional for added security)
    $allowed_types = array('audio/mpeg', 'audio/wav', 'audio/mp3', 'audio/x-wav', 'video/webm', 'audio/webm');
    $file_type     = mime_content_type($file['tmp_name']);

    // wp_send_json_error([$file, $file_type]);

    if (!in_array($file_type, $allowed_types, true)) {
        wp_send_json_error('Invalid audio file type.');
    }

    // Handle upload using WordPress API
    $upload_overrides = array(
        'test_form' => false,
        'mimes'     => array(
            'webm' => 'video/webm'
        ),
    );

    $uploaded = wp_handle_upload($file, $upload_overrides);

    if (isset($uploaded['file'])) {
        $file_url = esc_url($uploaded['url']);

        // User info
        if (is_user_logged_in()) {
            $current_user = wp_get_current_user();
            $user_info = sprintf(
                "Username: %s\nEmail: %s\nUser ID: %d\nDisplay Name: %s",
                $current_user->user_login,
                $current_user->user_email,
                $current_user->ID,
                $current_user->display_name
            );
        } else {
            $user_info = sprintf(
                "Guest IP: %s\nUser Agent: %s",
                sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? 'N/A')),
                sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'] ?? 'N/A'))
            );
        }

        // Insert custom post
        $post_id = wp_insert_post(array(
            'post_title'  => 'Voice Recording - ' . current_time('mysql'),
            'post_type'   => 'voice_recording',
            'post_status' => 'publish',
        ));

        if (!is_wp_error($post_id)) {
            update_post_meta($post_id, 'voice_file_url', $file_url);
            update_post_meta($post_id, 'voice_user_info', sanitize_textarea_field($user_info));
            wp_send_json_success('Audio saved and added to voice library.');
        } else {
            wp_send_json_error($post_id->get_error_message());
        }
    } else {
        wp_send_json_error('Failed to upload audio.');
    }

    wp_die();
}

// Register custom post type
add_action('init', function () {
    register_post_type('voice_recording', [
        'labels' => [
            'name' => 'Voice Library',
            'singular_name' => 'Voice Recording'
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-microphone',
        'supports' => ['title'],
    ]);
});

// Backend metaboxes
add_action('add_meta_boxes', function () {
    add_meta_box('voice_recording_metabox', 'Voice Playback', 'voice_recording_metabox_callback', 'voice_recording', 'normal', 'default');
    add_meta_box('voice_recording_userinfo', 'User Info', 'voice_recording_userinfo_callback', 'voice_recording', 'side', 'default');
});



function voice_recording_metabox_callback($post)
{
    $audio_url = get_post_meta($post->ID, 'voice_file_url', true);
    if ($audio_url) {
        echo '<audio controls style="width: 100%;"><source src="' . esc_url($audio_url) . '" type="audio/webm"></audio>';
    } else {
        echo '<p>No audio recording found for this entry.</p>';
    }
}

function voice_recording_userinfo_callback($post)
{
    $info = get_post_meta($post->ID, 'voice_user_info', true);
    echo '<pre style="white-space: pre-wrap; word-wrap: break-word;">' . esc_html($info ?: 'No user info available.') . '</pre>';
}
