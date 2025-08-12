<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class BPLVFAdminMenu {

    public function __construct() {
        add_action('init', [__CLASS__, 'register_post_type']);
        add_action('add_meta_boxes', [__CLASS__, 'meta_boxes']);
        add_filter('manage_voice_feedback_posts_columns', [$this, 'bplvf_voiceFeedbackManageColumns'], 10);
	    add_action('manage_voice_feedback_posts_custom_column', [$this, 'bplvf_voiceFeedbackManageCustomColumns'], 10, 2);
    }
    
    public static function register_post_type() {
        register_post_type('voice_recording', [
            'labels' => [
                'name' => 'Voice Library',
                'singular_name' => 'Voice Recording',
                'add_new' => '',
                'add_new_item' => '',
            ],
            'public' => false,
            'show_ui' => true,
            'menu_icon' => 'dashicons-microphone',
            'supports' => ['title'],
            'capability_type' => 'post',
            'capabilities' => [
                'create_posts' => 'do_not_allow'
            ],
            'map_meta_cap' => true,
        ]);

        register_post_type('voice_feedback', [
            'labels' => [
                'name' => 'Shortcodes',
                'singular_name' => 'Voice Feedback',
                'add_new' => 'Add New',
                'add_new_item' => 'Add New Voice Feedback Button',
                'edit_item' => 'Edit Voice Feedback',
                'not_found' => 'There was no tour please add one',
                'search_items' => 'Search Voice Feedback',
                'view_item' => 'View Voice Feedback',
                'not_found_in_trash' => 'No Voice Feedback found in trash',
                'item_updated' => 'Voice Feedback updated',
            ],
            'public' => true,
            'has_archive' => true,
            "show_in_rest" => true,
            "template_lock" => "all",
            "template" => [["bplvf/voice-feedback"]],
            'show_in_menu' => 'edit.php?post_type=voice_recording',
        ]);
    }

    public static function meta_boxes() {
        add_meta_box('voice_recording_audio', 'Audio', [__CLASS__, 'audio_meta_box'], 'voice_recording', 'normal', 'high');
        add_meta_box('voice_recording_userinfo', 'User Info', [__CLASS__, 'userinfo_callback'], 'voice_recording', 'side', 'default');
    }

    public static function audio_meta_box($post) {
        $audio_url = get_post_meta($post->ID, 'voice_file_url', true);
        if ($audio_url) {
            echo '<audio controls style="width: 100%;"><source src="' . esc_url($audio_url) . '" type="audio/webm"></audio>';
        } else {
            echo '<p>No audio recording found for this entry.</p>';
        }
    }
    
    public static function userinfo_callback($post) {
        $info = get_post_meta($post->ID, 'voice_user_info', true);
        echo '<pre style="white-space: pre-wrap; word-wrap: break-word;">' . esc_html($info ?: 'No user info available.') . '</pre>';
    }

    function bplvf_voiceFeedbackManageColumns($defaults){
        unset($defaults['date']);
        $defaults['shortcode'] = 'ShortCode';
        $defaults['date'] = 'Date';
        return $defaults;
    }

    function bplvf_voiceFeedbackManageCustomColumns($column_name, $post_ID){
        if ($column_name == 'shortcode') {
            echo '<div class="bPlAdminShortcode" id="bPlAdminShortcode-' . esc_attr($post_ID) . '">
                    <input value="[voice_feedback id=' . esc_attr($post_ID) . ']" onclick="copyBPlAdminShortcode(\'' . esc_attr($post_ID) . '\')" readonly>
                    <span class="tooltip">Copy To Clipboard</span>
                  </div>';
        }
    }

}


new BPLVFAdminMenu();
