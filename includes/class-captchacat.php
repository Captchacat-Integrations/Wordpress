<?php
/**
 * Main plugin class.
 */

if (!defined('ABSPATH')) {
    exit;
}

class Captchacat {

    /**
     * Run the plugin.
     */
    public function run() {
        // Initialize admin
        if (is_admin()) {
            $admin = new Captchacat_Admin();
            $admin->init();
        }

        // Initialize public/frontend
        $public = new Captchacat_Public();
        $public->init();
    }
}
