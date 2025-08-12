<?php

class BPLVFVoiceFeedback {
    protected static $shortcode_used = false;

    public function __construct() {
        add_action('plugins_loaded', [__CLASS__, 'load_dependencies']);
        add_filter('the_posts', [__CLASS__, 'detect_shortcode_usage']);
        add_shortcode('voice_feedback', [__CLASS__, 'bplvf_shortcode']);
        add_shortcode('global_voice_feedback', [__CLASS__, 'bplvf_global_shortcode']);
        add_action('admin_menu', [__CLASS__, 'add_help_pages']);
        add_action('wp_ajax_nopriv_save_audio', [__CLASS__, 'voice_feedback_handle_upload']);
        add_action('wp_ajax_save_audio', [__CLASS__, 'voice_feedback_handle_upload']);
        add_action('template_redirect', [__CLASS__, 'conditionally_add_footer_render']);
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

        $settings = bPlvf_get_settings('settings-dashboard', []);
        $isDrawerGlobally = $settings('isDrawerGlobally', 1) === 0 ? false : true;

        // Only render in footer if isDrawerGlobally is true AND shortcode not already used
        // if ($isDrawerGlobally && !self::$shortcode_used) {
        if ($isDrawerGlobally) {
            add_action('wp_footer', [__CLASS__, 'render_global_voice_block']);
        }
    }

    public static function render_global_voice_block() {
        echo self::bplvf_global_shortcode();
    }

    public static function load_dependencies() {
        require_once BPLVF_DIR_PATH . 'includes/class-bplvfAdminMenu.php';
        require_once BPLVF_DIR_PATH . 'bplvf-block.php';
        require_once BPLVF_DIR_PATH . 'includes/admin/admin.php';
        require_once BPLVF_DIR_PATH . 'includes/admin/Settings.php';
        require_once BPLVF_DIR_PATH . 'includes/functions.php';
    }


    public static function voice_feedback_handle_upload() {
        if ( !isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'voice_feedback_nonce')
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
        <div id="bPlvfSettingsDashboard" data-version="<?php echo esc_attr( BPLVF_VERSION ); ?>" data-is-premium="<?php echo esc_attr( bplvfIsPremium() ); ?>"></div>
        <?php
    }

    public static function bplvf_shortcode($atts = []) {
        self::$shortcode_used = true;

        if (isset($atts['id'])) {
            $post = get_post($atts['id']);
        
            if ($post) {
                $blocks = parse_blocks($post->post_content);
        
                foreach ($blocks as $block) {
                    if ($block['blockName'] === 'bplvf/voice-feedback') {
                        return render_block($block);
                    }
                }
            } else {
                return 'Post not found or invalid post type.';
            }
        }
    }

    public static function bplvf_global_shortcode($atts = []) {
        self::$shortcode_used = true;

        $settings = bplvf_get_settings('settings-dashboard', []);

        $containerBorder = $settings('containerBorder', ["unit" => "px", "top" => 2, "right" => 2, "bottom" => 2, "left" => 2, "color" => "#4c05e9", "style" => "solid"]);
        $containerWidth = $settings('containerWidth', ["width" => 400, "unit" => "px"]);
        $btnColors = $settings('buttonColors', ["btnTextColor" => "#ffffff", "btnBgColor" => "#25d366", "hoverBtnBgColor" => "#1da851", "hoverBtnTextColor" => "#ffffff"]);

        $btnTextTypo = $settings('buttonTextTypo', ["font-family" => "Default",
        "font-weight" => 400,
        "subset" => "latin-ext",
        "type" => "google",
        "text-align" => "center",
        "text-transform" => "none",
        "font-size" => "18px",
        "line-height" => 20,
        "letter-spacing" => 0
        ]);

        $drawerHeadlineTypo = $settings('drawerHeadlineTypo', ["font-family" => "Default",
        "font-weight" => 400,
        "subset" => "latin-ext",
        "type" => "google",
        "text-align" => "center",
        "text-transform" => "none",
        "font-size" => "18px",
        "line-height" => 20,
        "letter-spacing" => 0,
        "color" => "#ffffff" ]);

        $block = [
            "blockName" => "bplvf/voice-feedback",
            "attrs" => [
                "alignment" => $settings('alignment', "center"),
                'voiceFeedback' => [
                    'isDrawerForGlobal' => $settings('isDrawerGlobally', 1) === 0 ? false : true,
                    'startRecordingText'    => $settings('startRecordingText', 'Send Voice Feedback'),
                    'stopRecording'     => '⏹️ Stop',
                ],
                "container" => [
                    "bgColor" => $settings('containerBgColor', '#f0fdf4'),
                    "border" => [
                        "color" => $containerBorder['color'],
                        "style" => $containerBorder['style'],
                        "width" => $containerBorder['top'].$containerBorder['unit'],
                    ],
                    "width" => [
                        "desktop" => $containerWidth['width'].$containerWidth['unit'],
                        "tablet" => $containerWidth['width'].$containerWidth['unit'],
                        "mobile" => "100%"
                    ],
                    "borderRadius" => $settings('containerBorderRadius', 10),
                    "padding" => [
                        "side" => 4,
                        "top" => "10px",
                        "right" => "10px",
                        "bottom" => "10px",
                        "left" => "10px"
                    ]
                ],
                "buttons" => [
                    "normal" => [
                        "bgColor" => $btnColors['btnBgColor'],
                        "color" => $btnColors['btnTextColor'],
                    ],
                    "hover" => [
                        "bgColor" => $btnColors['hoverBtnBgColor'],
                        "color" => $btnColors['hoverBtnTextColor'] 
                    ],
                    "borderRadius" => $settings("buttonsBorderRadius", 30) ,
                    "typo" => [
                        "fontSize" => [
                            "desktop" => $btnTextTypo['font-size'],
                            "tablet" => $btnTextTypo['font-size'],
                            "mobile" => $btnTextTypo['font-size']
                        ],
                        "fontFamily" => $btnTextTypo['font-family'],
                        "fontWeight" => $btnTextTypo['font-weight'],
                        "textTransform" => $btnTextTypo['text-transform'],
                        "lineHeight" => $btnTextTypo['line-height'].'px',
                        "letterSpace" => $btnTextTypo['letter-spacing'],
                        "fontStyle" => "normal"
                    ],
                    "padding" => [
                        "side" => 4,
                        "top" => "10px",
                        "right" => "10px",
                        "bottom" => "10px",
                        "left" => "10px"
                    ]
                    ],
                "drawer" => [
                    "bgColor" => $settings('drawerBgColor', '#25d366'),
                    'drawerHeadline'     => $settings('drawerHeadline', 'Voice Feedback'),
                    'drawerHeadlineTypo' => [
                        "fontSize" => [
                            "desktop" => $drawerHeadlineTypo['font-size'],
                            "tablet" => $drawerHeadlineTypo['font-size'],
                            "mobile" => $drawerHeadlineTypo['font-size']
                        ],
                        "fontFamily" => $drawerHeadlineTypo['font-family'],
                        "fontWeight" => $drawerHeadlineTypo['font-weight'],
                        "textTransform" => $drawerHeadlineTypo['text-transform'],
                        "lineHeight" => $drawerHeadlineTypo['line-height'].'px',
                        "letterSpace" => $drawerHeadlineTypo['letter-spacing'],
                        "fontStyle" => "normal",
                        "color" => $drawerHeadlineTypo['color']
                    ],
                    "spaceFromBottom"      =>  $settings('spaceFromBottom', 30),
                    "drawerPosition"    => $settings('drawerPosition', 'right')
                ],
            ],
            "innerBlocks" => [],
            "innerHTML" => "",
            "innerContent" => []
        ];
    
        return render_block($block);
    }

}