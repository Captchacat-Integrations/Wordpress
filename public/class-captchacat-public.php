<?php
/**
 * Public/frontend class.
 */

if (!defined('ABSPATH')) {
    exit;
}

class Captchacat_Public {

    /**
     * Initialize public hooks.
     */
    public function init() {
        add_shortcode('captchacat', array($this, 'shortcode'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Enqueue the widget script.
     */
    public function enqueue_scripts() {
        wp_enqueue_script(
            'captchacat-widget',
            'https://challenge.captchacat.com/widget.js',
            array(),
            CAPTCHACAT_VERSION,
            true
        );
    }

    /**
     * Shortcode handler.
     *
     * @param array $atts Shortcode attributes.
     * @return string Widget HTML.
     */
    public function shortcode($atts) {
        return self::render_widget();
    }

    /**
     * Render the captcha widget.
     *
     * @return string Widget HTML.
     */
    public static function render_widget() {
        $site_key = get_option('captchacat_site_key', '');

        if (empty($site_key)) {
            return '<!-- Captchacat: Site key not configured -->';
        }

        return '<div class="captcha-widget" data-sitekey="' . esc_attr($site_key) . '"></div>';
    }
}
