<?php

class BPLVoiceFeedback {
    protected static $shortcode_used = false;

    public function __construct() {
        add_filter( 'plugin_row_meta', [$this, 'pluginRowMeta'], 10, 2 );
        add_action('init', ['BPLVF_Settings_API', 'init']);
        add_action('plugins_loaded', [__CLASS__, 'load_dependencies']);
        add_filter('the_posts', [__CLASS__, 'detect_shortcode_usage']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'load_admin_scripts']);
        add_shortcode('voice_feedback', [__CLASS__, 'bplvf_voice_feedbacks_shortcode']);
        add_shortcode('global_voice_feedback', [__CLASS__, 'bplvf_global_shortcode']);
        add_action('admin_menu', [__CLASS__, 'add_help_pages']);
        add_action('wp_ajax_nopriv_save_audio', [__CLASS__, 'voice_feedback_handle_upload']);
        add_action('wp_ajax_save_audio', [__CLASS__, 'voice_feedback_handle_upload']);

        add_action('template_redirect', [__CLASS__, 'conditionally_add_footer_render']);

        // AJAX actions
        add_action('wp_ajax_nopriv_bplvf_save_voice_feedbacks', [$this, 'bplvf_save_voice_feedbacks']);
        add_action('wp_ajax_bplvf_save_voice_feedbacks', [$this, 'bplvf_save_voice_feedbacks']);    
        add_action('wp_ajax_nopriv_bplvf_get_single', [$this, 'bplvf_get_single']);
        add_action('wp_ajax_bplvf_get_single', [$this, 'bplvf_get_single']);
        add_action('wp_ajax_nopriv_bplvf_delete_voice_feedbacks', [$this, 'bplvf_delete_voice_feedbacks']);
        add_action('wp_ajax_bplvf_delete_voice_feedbacks', [$this, 'bplvf_delete_voice_feedbacks']);
        add_action('wp_ajax_nopriv_bplvf_get_all', [$this, 'bplvf_get_all']);
        add_action('wp_ajax_bplvf_get_all', [$this, 'bplvf_get_all']);
    }

    function pluginRowMeta( $plugin_meta, $plugin_file ) {
        if ( strpos( $plugin_file, 'voice-feedback' ) !== false && time() < strtotime( '2025-12-06' ) ) {
            $new_links = array(
                'deal' => "<a href='https://bplugins.com/coupons/?from=plugins.php&plugin=voice-feedback' target='_blank' style='font-weight: 600; color: #146ef5;'>🎉 Black Friday Sale - Get up to 80% OFF Now!</a>"
            );
            
            $plugin_meta = array_merge( $plugin_meta, $new_links );
        }
    
        return $plugin_meta;
    }

    public static function detect_shortcode_usage($posts) {
        if (empty($posts)) return $posts;
    
        foreach ($posts as $post) {
            if (has_shortcode($post->post_content, 'voice_feedback')) {
                self::$shortcode_used = true;
                break;
            }
        }
    
        return $posts;
    }

    public static function conditionally_add_footer_render() {
        if (is_admin() || wp_doing_ajax()) {
            return;
        }
        
        $global_settings = get_option('global_voice_feedback');
        $applyGlobally = isset($global_settings['voiceFeedback']['applyGlobally']) ? $global_settings['voiceFeedback']['applyGlobally'] : true;
        
        if ($applyGlobally) {
            add_action('wp_footer', [__CLASS__, 'render_global_voice_block']);
        }
    }

    public static function render_global_voice_block() {
        echo self::bplvf_global_shortcode();
    }

    public static function load_dependencies() {
        require_once BPLVF_DIR_PATH . 'includes/AdminVoiceFeedback.php';
        require_once BPLVF_DIR_PATH . 'bplvf-block.php';
        require_once BPLVF_DIR_PATH . 'includes/class-SettingsApi.php';
        require_once BPLVF_DIR_PATH . 'includes/functions.php';

    }

    public static function load_admin_scripts($screen) {
        // Common data
        $localize_data = [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('bplvf_nonce')
        ];

        if ("toplevel_page_voice-feedback" === $screen) {
            
            $feedbacks = get_posts([
                'post_type'      => 'voice_recording',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            ]);

            $user_feedbacks = array_map(function($post) {
                return [
                    'id'                    => $post->ID,
                    'source_page_title'     => get_post_meta($post->ID, 'source_page_title', true),
                    'source_page_url'       => get_post_meta($post->ID,'source_page_url', true),
                    'audioUrl'              => get_post_meta($post->ID, 'voice_file_url', true),
                    'resolved'              => (bool) get_post_meta($post->ID, 'isResolve', true),
                    'createdAt'             => get_the_date('Y-m-d', $post),
                ];
            }, $feedbacks);


            wp_enqueue_script('bplvf-users-feedbacks-script', BPLVF_DIR_URL. 'build/users-feedbacks-js.js', ['react','react-dom','wp-components'], BPLVF_VERSION, true);
            wp_enqueue_style('bplvf-users-feedbacks-style', BPLVF_DIR_URL. 'build/users-feedbacks-js.css', [], BPLVF_VERSION);

            wp_localize_script('bplvf-users-feedbacks-script', 'bplvfUsersFeedback', [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('bplvf_voice_feedback_nonce'),
                'feedbacks' => $user_feedbacks,
            ]);
        }

        if ("voice-library_page_all-voice-feedback" === $screen) {
            wp_enqueue_script('bplvf-all-voice-feedback-script', BPLVF_DIR_URL. 'build/all-feedbacks-js.js', ['react','react-dom','wp-components'], BPLVF_VERSION, true);
            wp_enqueue_style('bplvf-all-voice-feedback-style', BPLVF_DIR_URL. 'build/all-feedbacks-js.css', [], BPLVF_VERSION);
    
            wp_localize_script('bplvf-all-voice-feedback-script', 'bplvfSettings', $localize_data);
        }
    
        if ("voice-library_page_global-feedback-settings" === $screen) {
            wp_enqueue_script('bplvf-voice-feedback-settings-script', BPLVF_DIR_URL . 'build/settings-js.js', ['react', 'react-dom','wp-components'], BPLVF_VERSION, true);
            wp_enqueue_style('bplvf-voice-feedback-settings-style', BPLVF_DIR_URL . 'build/settings-js.css', [], BPLVF_VERSION);

            wp_localize_script('bplvf-voice-feedback-settings-script', 'bplvfSettings', $localize_data);
        }

        if ("voice-library_page_bplvf-dashboard" === $screen) {
            wp_enqueue_script('bplvf-dashboard-script', BPLVF_DIR_URL . 'build/admin-dashboard.js', ['react', 'react-dom','wp-components'], BPLVF_VERSION, true);
            wp_enqueue_style('bplvf-dashboard-style', BPLVF_DIR_URL . 'build/admin-dashboard.css', [], BPLVF_VERSION);
        }

    }

    public static function voice_feedback_handle_upload() {
        $page_title = isset($_POST['sourcePage']) ? sanitize_text_field($_POST['sourcePage']) : 'Unknown Page';
        $page_url = isset($_POST['sourceUrl']) ? sanitize_text_field($_POST['sourceUrl']) : 'URL Not Found';

        if ( !isset($_POST['nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'voice_feedback_nonce')
        ) {
            wp_send_json_error('Invalid nonce.');
        }
    
        if (!isset($_FILES['audio']) || !isset($_FILES['audio']['error']) || $_FILES['audio']['error'] !== UPLOAD_ERR_OK) {
            wp_send_json_error('No audio file uploaded or file error.');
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
    
            // Insert custom post with title and current time
            $post_id = wp_insert_post(array(
                'post_title'  => $post_title,
                'post_type'   => 'voice_recording',
                'post_status' => 'publish',
                'post_date'   => current_time('mysql'),
                'post_date_gmt' => current_time('mysql', 1),
            ));
    
            if (!is_wp_error($post_id)) {
                update_post_meta($post_id, 'voice_file_url', $file_url);
                update_post_meta($post_id, 'voice_user_info', sanitize_textarea_field($user_info));
                update_post_meta($post_id, 'isResolve', false);
                update_post_meta($post_id, 'source_page_title', $page_title);
                update_post_meta($post_id, 'source_page_url', $page_url);
    
                wp_send_json_success('Audio saved and added to voice library.');
            } else {
                wp_send_json_error($post_id->get_error_message());
            }
        } else {
            wp_send_json_error('Failed to upload audio.');
        }
    
        wp_die();
    }

    public static function add_help_pages() {
        add_submenu_page(
            'edit.php?post_type=voice_recording',
            'Settings',
            'Settings',
            'manage_options',
            'dashboard',
            [__CLASS__, 'render_dashboard']
        );
    } 

    public static function render_dashboard() {
        ?>
        <style>#wpcontent { padding-left: 0 !important; }</style>
        <div id="bPlvfSettingsDashboard"></div>
        <?php
    }

    public function bplvf_save_voice_feedbacks() {
        check_ajax_referer('bplvf_nonce', 'nonce');
    
        $id       = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $title    = isset($_POST['title']) ? sanitize_text_field($_POST['title']) : 'Untitled';
        $settings = isset($_POST['settings']) ? json_decode(stripslashes($_POST['settings']), true) : [];

        $post_data = [
            'post_title'  => $title,
            'post_type'   => 'voice_feedback',
            'post_status' => 'publish',
        ];
    
        if ($id > 0) {
            $post_data['ID'] = $id;
            $result = wp_update_post($post_data, true);
        } else {
            $result = wp_insert_post($post_data, true);
        }
    
        if (is_wp_error($result)) {
            wp_send_json_error(['message' => $result->get_error_message()]);
        } else {
            update_post_meta($result, 'bplvf_settings', $settings);

            wp_send_json_success([
                'id'       => $result,
                'settings' => $settings,
                'created'  => get_the_date('Y/m/d \a\t g:i a', $result)
            ]);
        }
    }

    public function bplvf_get_single() {
        check_ajax_referer('bplvf_nonce', 'nonce');
        $id = intval($_GET['id'] ?? 0);
    
        if (!$id) {
            wp_send_json_error(['message' => 'Invalid ID']);
        }
    
        $post = get_post($id);
        if (!$post) {
            wp_send_json_error(['message' => 'Post not found']);
        }

        // Get block settings (from post content)
        $blocks = parse_blocks($post->post_content);
        $block_settings = [];

        foreach ($blocks as $block) {
            if (isset($block['blockName']) && $block['blockName'] === 'bplvf/voice-feedback') {
                $block_settings = $block['attrs'];
                break; 
            }
        }

        $meta_settings  = get_post_meta($post->ID, 'bplvf_settings', true);
        $meta_settings  = is_array($meta_settings) ? $meta_settings : [];

        $block_settings = is_array($block_settings) ? $block_settings : [];

        $replace_settings = array_replace_recursive($meta_settings, $block_settings);
        $settings = bplvf_block_settings($replace_settings);
    
        wp_send_json_success([
            'id'       => $id,
            'title'    => $post->post_title,
            'settings' => $settings,
            'created'  => get_the_date('Y/m/d \a\t g:i a', $id)
        ]);
    }

    public function bplvf_get_all() {
        check_ajax_referer('bplvf_nonce', 'nonce');
    
        $query = new WP_Query([
            'post_type'      => 'voice_feedback',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
        ]);
    
        $items = [];
        foreach ($query->posts as $post) {
            // Get block settings (from post content)
            $blocks = parse_blocks($post->post_content);
            $block_settings = [];

            foreach ($blocks as $block) {
                if (isset($block['blockName']) && $block['blockName'] === 'bplvf/voice-feedback') {
                    $block_settings = $block['attrs'];
                    break; 
                }
            }
            $meta_settings  = get_post_meta($post->ID, 'bplvf_settings', true);
            $meta_settings  = is_array($meta_settings) ? $meta_settings : [];

            $block_settings = is_array($block_settings) ? $block_settings : [];

            $replace_settings = array_replace_recursive($meta_settings, $block_settings);
            $settings = bplvf_block_settings($replace_settings);
            
    
            $items[] = [
                'id'       => $post->ID,
                'title'    => $post->post_title,
                'settings' => $settings,
                'created'  => get_the_date('Y/m/d \a\t g:i a', $post)
            ];
        }
    
        wp_send_json_success($items);
    }

    public function bplvf_delete_voice_feedbacks() {
        check_ajax_referer('bplvf_nonce', 'nonce');
       
        $id = intval($_POST['id'] ?? 0);
        if (!$id) {
            wp_send_json_error(['message' => 'Invalid ID']);
        }
        
        wp_delete_post($id, true);
        wp_send_json_success();
    }

    public static function bplvf_voice_feedbacks_shortcode($atts) {
        self::$shortcode_used = true;
        $atts = shortcode_atts(['id' => 0], $atts);
        $id   = (int) $atts['id'];
    
        $post = get_post($id);
        if (!$post || $post->post_type !== 'voice_feedback') {
            return '<p>Voice Feedback not found.</p>';
        }

        // Get block settings (from post content)
        $blocks = parse_blocks($post->post_content);
        $block_settings = [];

        foreach ($blocks as $block) {
            if (isset($block['blockName']) && $block['blockName'] === 'bplvf/voice-feedback') {
                $block_settings = $block['attrs'];
                break; 
            }
        }

        $meta_settings  = get_post_meta($post->ID, 'bplvf_settings', true);
        $meta_settings  = is_array($meta_settings) ? $meta_settings : [];

        $block_settings = is_array($block_settings) ? $block_settings : [];

        $replace_settings = array_replace_recursive($meta_settings, $block_settings);
        $settings = bplvf_block_settings($replace_settings);
        
    
        $block = [
            'blockName'    => 'bplvf/voice-feedback', 
            'attrs'        => $settings, 
            'innerBlocks'  => [],
            'innerHTML'    => '',
            'innerContent' => [],
        ];

        return render_block($block);
    }

    public static function bplvf_global_shortcode() { 
        self::$shortcode_used = true;
        $global_settings = get_option('global_voice_feedback', []);
        $merged  = bplvf_merge_with_defaults($global_settings);

        $block = [
            'blockName'    => 'bplvf/voice-feedback', 
            'attrs'        => $merged, 
            'innerBlocks'  => [],
            'innerHTML'    => '',
            'innerContent' => [],
        ];
        
        return render_block($block);
    }

}