<?php
/**
 * Plugin Name: Byebot
 * Plugin URI: https://byebot.de
 * Description: Byebot integration for WordPress - bot detection for your forms.
 * Version: 1.0.0
 * Author: Byebot
 * License: MIT
 * Text Domain: byebot
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BYEBOT_VERSION', '1.0.0');
define('BYEBOT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BYEBOT_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load dependencies
require_once BYEBOT_PLUGIN_DIR . 'includes/class-byebot-validator.php';
require_once BYEBOT_PLUGIN_DIR . 'includes/class-byebot.php';

if (is_admin()) {
    require_once BYEBOT_PLUGIN_DIR . 'admin/class-byebot-admin.php';
}

require_once BYEBOT_PLUGIN_DIR . 'public/class-byebot-public.php';

/**
 * Initialize the plugin.
 */
function byebot_init() {
    $plugin = new Byebot();
    $plugin->run();
}
add_action('plugins_loaded', 'byebot_init');

/**
 * Activation hook - set default options.
 */
function byebot_activate() {
    add_option('byebot_base_url', 'https://challenge.byebot.de');
    add_option('byebot_api_key', '');
    add_option('byebot_site_key', '');
    add_option('byebot_enable_login', '0');
    add_option('byebot_enable_register', '0');
    add_option('byebot_enable_comments', '0');
}
register_activation_hook(__FILE__, 'byebot_activate');

/**
 * Validate captcha for WordPress login form.
 */
function byebot_validate_login($user, $username, $password) {
    if (get_option('byebot_enable_login') !== '1') {
        return $user;
    }

    $token = $_POST['byebot-token'] ?? '';
    if (empty($token)) {
        return new WP_Error('captcha_missing', __('Please complete the CAPTCHA.', 'byebot'));
    }

    $result = Byebot_Validator::validate($token);
    if (!$result['valid']) {
        return new WP_Error('captcha_failed', __('CAPTCHA validation failed.', 'byebot'));
    }

    return $user;
}
add_filter('authenticate', 'byebot_validate_login', 30, 3);

/**
 * Add captcha to WordPress login form.
 */
function byebot_login_form() {
    if (get_option('byebot_enable_login') !== '1') {
        return;
    }

    $site_key = get_option('byebot_site_key', '');

    if (empty($site_key)) {
        return;
    }

    echo '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '" style="margin-bottom: 16px;"></div>';
    echo '<script src="https://challenge.byebot.de/ray/widget.js"></script>';
}
add_action('login_form', 'byebot_login_form');

/**
 * Validate captcha for WordPress registration form.
 */
function byebot_validate_registration($errors, $sanitized_user_login, $user_email) {
    if (get_option('byebot_enable_register') !== '1') {
        return $errors;
    }

    $token = $_POST['byebot-token'] ?? '';
    if (empty($token)) {
        $errors->add('captcha_missing', __('Please complete the CAPTCHA.', 'byebot'));
        return $errors;
    }

    $result = Byebot_Validator::validate($token);
    if (!$result['valid']) {
        $errors->add('captcha_failed', __('CAPTCHA validation failed.', 'byebot'));
    }

    return $errors;
}
add_filter('registration_errors', 'byebot_validate_registration', 10, 3);

/**
 * Add captcha to WordPress registration form.
 */
function byebot_register_form() {
    if (get_option('byebot_enable_register') !== '1') {
        return;
    }

    $site_key = get_option('byebot_site_key', '');

    if (empty($site_key)) {
        return;
    }

    echo '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '" style="margin-bottom: 16px;"></div>';
    echo '<script src="https://challenge.byebot.de/ray/widget.js"></script>';
}
add_action('register_form', 'byebot_register_form');

/**
 * Validate captcha for comment forms.
 */
function byebot_validate_comment($commentdata) {
    if (get_option('byebot_enable_comments') !== '1') {
        return $commentdata;
    }

    // Skip validation for logged-in users if they have capability
    if (is_user_logged_in() && current_user_can('moderate_comments')) {
        return $commentdata;
    }

    $token = $_POST['byebot-token'] ?? '';
    if (empty($token)) {
        wp_die(__('Please complete the CAPTCHA.', 'byebot'), __('CAPTCHA Required', 'byebot'), array('back_link' => true));
    }

    $result = Byebot_Validator::validate($token);
    if (!$result['valid']) {
        wp_die(__('CAPTCHA validation failed.', 'byebot'), __('CAPTCHA Failed', 'byebot'), array('back_link' => true));
    }

    return $commentdata;
}
add_filter('preprocess_comment', 'byebot_validate_comment');

/**
 * Add captcha to comment form.
 */
function byebot_comment_form() {
    if (get_option('byebot_enable_comments') !== '1') {
        return;
    }

    // Skip for logged-in users with moderation capability
    if (is_user_logged_in() && current_user_can('moderate_comments')) {
        return;
    }

    $site_key = get_option('byebot_site_key', '');

    if (empty($site_key)) {
        return;
    }

    echo '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '" style="margin: 16px 0;"></div>';
    echo '<script src="https://challenge.byebot.de/ray/widget.js"></script>';
}
add_action('comment_form_after_fields', 'byebot_comment_form');
add_action('comment_form_logged_in_after', 'byebot_comment_form');

/**
 * Helper function to render the captcha widget.
 */
function byebot_render() {
    echo Byebot_Public::render_widget();
}
