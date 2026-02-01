<?php
/**
 * Plugin Name: Captchacat
 * Plugin URI: https://captchacat.com
 * Description: Captchacat integration for WordPress - bot detection for your forms.
 * Version: 1.0.0
 * Author: Captchacat
 * License: MIT
 * Text Domain: captchacat
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CAPTCHACAT_VERSION', '1.0.0');
define('CAPTCHACAT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CAPTCHACAT_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load dependencies
require_once CAPTCHACAT_PLUGIN_DIR . 'includes/class-captchacat-validator.php';
require_once CAPTCHACAT_PLUGIN_DIR . 'includes/class-captchacat.php';

if (is_admin()) {
    require_once CAPTCHACAT_PLUGIN_DIR . 'admin/class-captchacat-admin.php';
}

require_once CAPTCHACAT_PLUGIN_DIR . 'public/class-captchacat-public.php';

/**
 * Initialize the plugin.
 */
function captchacat_init() {
    $plugin = new Captchacat();
    $plugin->run();
}
add_action('plugins_loaded', 'captchacat_init');

/**
 * Activation hook - set default options.
 */
function captchacat_activate() {
    add_option('captchacat_base_url', 'https://challenge.captchacat.com');
    add_option('captchacat_api_key', '');
    add_option('captchacat_site_key', '');
    add_option('captchacat_enable_login', '0');
    add_option('captchacat_enable_register', '0');
    add_option('captchacat_enable_comments', '0');
}
register_activation_hook(__FILE__, 'captchacat_activate');

/**
 * Validate captcha for WordPress login form.
 */
function captchacat_validate_login($user, $username, $password) {
    if (get_option('captchacat_enable_login') !== '1') {
        return $user;
    }

    $token = $_POST['captchacat-token'] ?? '';
    if (empty($token)) {
        return new WP_Error('captcha_missing', __('Please complete the CAPTCHA.', 'captchacat'));
    }

    $result = Captchacat_Validator::validate($token);
    if (!$result['valid']) {
        return new WP_Error('captcha_failed', __('CAPTCHA validation failed.', 'captchacat'));
    }

    return $user;
}
add_filter('authenticate', 'captchacat_validate_login', 30, 3);

/**
 * Add captcha to WordPress login form.
 */
function captchacat_login_form() {
    if (get_option('captchacat_enable_login') !== '1') {
        return;
    }

    $site_key = get_option('captchacat_site_key', '');

    if (empty($site_key)) {
        return;
    }

    echo '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '" style="margin-bottom: 16px;"></div>';
    echo '<script src="https://challenge.captchacat.com/widget.js"></script>';
}
add_action('login_form', 'captchacat_login_form');

/**
 * Validate captcha for WordPress registration form.
 */
function captchacat_validate_registration($errors, $sanitized_user_login, $user_email) {
    if (get_option('captchacat_enable_register') !== '1') {
        return $errors;
    }

    $token = $_POST['captchacat-token'] ?? '';
    if (empty($token)) {
        $errors->add('captcha_missing', __('Please complete the CAPTCHA.', 'captchacat'));
        return $errors;
    }

    $result = Captchacat_Validator::validate($token);
    if (!$result['valid']) {
        $errors->add('captcha_failed', __('CAPTCHA validation failed.', 'captchacat'));
    }

    return $errors;
}
add_filter('registration_errors', 'captchacat_validate_registration', 10, 3);

/**
 * Add captcha to WordPress registration form.
 */
function captchacat_register_form() {
    if (get_option('captchacat_enable_register') !== '1') {
        return;
    }

    $site_key = get_option('captchacat_site_key', '');

    if (empty($site_key)) {
        return;
    }

    echo '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '" style="margin-bottom: 16px;"></div>';
    echo '<script src="https://challenge.captchacat.com/widget.js"></script>';
}
add_action('register_form', 'captchacat_register_form');

/**
 * Validate captcha for comment forms.
 */
function captchacat_validate_comment($commentdata) {
    if (get_option('captchacat_enable_comments') !== '1') {
        return $commentdata;
    }

    // Skip validation for logged-in users if they have capability
    if (is_user_logged_in() && current_user_can('moderate_comments')) {
        return $commentdata;
    }

    $token = $_POST['captchacat-token'] ?? '';
    if (empty($token)) {
        wp_die(__('Please complete the CAPTCHA.', 'captchacat'), __('CAPTCHA Required', 'captchacat'), array('back_link' => true));
    }

    $result = Captchacat_Validator::validate($token);
    if (!$result['valid']) {
        wp_die(__('CAPTCHA validation failed.', 'captchacat'), __('CAPTCHA Failed', 'captchacat'), array('back_link' => true));
    }

    return $commentdata;
}
add_filter('preprocess_comment', 'captchacat_validate_comment');

/**
 * Add captcha to comment form.
 */
function captchacat_comment_form() {
    if (get_option('captchacat_enable_comments') !== '1') {
        return;
    }

    // Skip for logged-in users with moderation capability
    if (is_user_logged_in() && current_user_can('moderate_comments')) {
        return;
    }

    $site_key = get_option('captchacat_site_key', '');

    if (empty($site_key)) {
        return;
    }

    echo '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '" style="margin: 16px 0;"></div>';
    echo '<script src="https://challenge.captchacat.com/widget.js"></script>';
}
add_action('comment_form_after_fields', 'captchacat_comment_form');
add_action('comment_form_logged_in_after', 'captchacat_comment_form');

/**
 * Helper function to render the captcha widget.
 */
function captchacat_render() {
    echo Captchacat_Public::render_widget();
}
