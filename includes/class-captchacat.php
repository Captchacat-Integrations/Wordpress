<?php
/**
 * Main plugin class.
 */

if (!defined('ABSPATH')) {
    exit;
}

class Byebot {

    /**
     * Run the plugin.
     */
    public function run() {
        // Initialize admin
        if (is_admin()) {
            $admin = new Byebot_Admin();
            $admin->init();
        }

        // Initialize public/frontend
        $public = new Byebot_Public();
        $public->init();
    }
}
