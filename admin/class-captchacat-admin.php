<?php
/**
 * Admin settings class.
 */

if (!defined('ABSPATH')) {
    exit;
}

class Captchacat_Admin {

    /**
     * Initialize admin hooks.
     */
    public function init() {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    /**
     * Add settings page to admin menu.
     */
    public function add_settings_page() {
        add_options_page(
            'Captchacat Settings',
            'Captchacat',
            'manage_options',
            'captchacat',
            array($this, 'render_settings_page')
        );
    }

    /**
     * Register plugin settings.
     */
    public function register_settings() {
        // API Settings
        register_setting('captchacat_settings', 'captchacat_base_url', array(
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => 'https://challenge.captchacat.com',
        ));

        register_setting('captchacat_settings', 'captchacat_api_key', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ));

        register_setting('captchacat_settings', 'captchacat_site_key', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '',
        ));

        // Integration toggles
        register_setting('captchacat_settings', 'captchacat_enable_login', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '0',
        ));

        register_setting('captchacat_settings', 'captchacat_enable_register', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '0',
        ));

        register_setting('captchacat_settings', 'captchacat_enable_comments', array(
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => '0',
        ));

        // API Section
        add_settings_section(
            'captchacat_api',
            'API Configuration',
            array($this, 'render_api_section'),
            'captchacat'
        );

        add_settings_field(
            'captchacat_api_key',
            'API Key',
            array($this, 'render_api_key_field'),
            'captchacat',
            'captchacat_api'
        );

        add_settings_field(
            'captchacat_site_key',
            'Site Key',
            array($this, 'render_site_key_field'),
            'captchacat',
            'captchacat_api'
        );

        // Integrations Section
        add_settings_section(
            'captchacat_integrations',
            'Enable CAPTCHA On',
            array($this, 'render_integrations_section'),
            'captchacat'
        );

        add_settings_field(
            'captchacat_enable_login',
            'Login Form',
            array($this, 'render_login_field'),
            'captchacat',
            'captchacat_integrations'
        );

        add_settings_field(
            'captchacat_enable_register',
            'Registration Form',
            array($this, 'render_register_field'),
            'captchacat',
            'captchacat_integrations'
        );

        add_settings_field(
            'captchacat_enable_comments',
            'Comment Form',
            array($this, 'render_comments_field'),
            'captchacat',
            'captchacat_integrations'
        );
    }

    /**
     * Render API section description.
     */
    public function render_api_section() {
        echo '<p>Enter your Captchacat credentials. Get these from your Captchacat dashboard.</p>';
    }

    /**
     * Render integrations section description.
     */
    public function render_integrations_section() {
        echo '<p>Select which forms should be protected with Captchacat.</p>';
    }

    /**
     * Render API key field.
     */
    public function render_api_key_field() {
        $value = get_option('captchacat_api_key', '');
        echo '<input type="text" name="captchacat_api_key" value="' . esc_attr($value) . '" class="regular-text" placeholder="Your API key">';
        echo '<p class="description">Server-side API key for token validation.</p>';
    }

    /**
     * Render site key field.
     */
    public function render_site_key_field() {
        $value = get_option('captchacat_site_key', '');
        echo '<input type="text" name="captchacat_site_key" value="' . esc_attr($value) . '" class="regular-text" placeholder="Your site key">';
        echo '<p class="description">Client-side site key for the widget.</p>';
    }

    /**
     * Render login toggle field.
     */
    public function render_login_field() {
        $value = get_option('captchacat_enable_login', '0');
        echo '<label>';
        echo '<input type="checkbox" name="captchacat_enable_login" value="1" ' . checked($value, '1', false) . '>';
        echo ' Add CAPTCHA to WordPress login form';
        echo '</label>';
    }

    /**
     * Render register toggle field.
     */
    public function render_register_field() {
        $value = get_option('captchacat_enable_register', '0');
        echo '<label>';
        echo '<input type="checkbox" name="captchacat_enable_register" value="1" ' . checked($value, '1', false) . '>';
        echo ' Add CAPTCHA to WordPress registration form';
        echo '</label>';
    }

    /**
     * Render comments toggle field.
     */
    public function render_comments_field() {
        $value = get_option('captchacat_enable_comments', '0');
        echo '<label>';
        echo '<input type="checkbox" name="captchacat_enable_comments" value="1" ' . checked($value, '1', false) . '>';
        echo ' Add CAPTCHA to comment forms (skipped for moderators)';
        echo '</label>';
    }

    /**
     * Render settings page.
     */
    public function render_settings_page() {
        include CAPTCHACAT_PLUGIN_DIR . 'admin/views/settings-page.php';
    }
}
