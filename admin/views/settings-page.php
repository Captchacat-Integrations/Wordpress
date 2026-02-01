<?php
/**
 * Settings page template.
 */

if (!defined('ABSPATH')) {
    exit;
}

$api_key = get_option('captchacat_api_key', '');
$site_key = get_option('captchacat_site_key', '');
$is_configured = !empty($api_key) && !empty($site_key);
?>
<div class="wrap">
    <h1>Captchacat Settings</h1>

    <?php if (!$is_configured): ?>
    <div class="notice notice-warning">
        <p><strong>Setup required:</strong> Please enter your API Key and Site Key to enable Captchacat.</p>
    </div>
    <?php endif; ?>

    <form method="post" action="options.php">
        <?php
        settings_fields('captchacat_settings');
        do_settings_sections('captchacat');
        submit_button();
        ?>
    </form>

    <?php if ($is_configured): ?>
    <hr>
    <h2>Custom Integration</h2>
    <p>For custom forms, you can add the CAPTCHA manually:</p>

    <h3>Shortcode</h3>
    <code>[captchacat]</code>

    <h3>PHP</h3>
    <code>&lt;?php captchacat_render(); ?&gt;</code>

    <h3>Validation</h3>
    <pre style="background: #f0f0f0; padding: 12px; border-radius: 4px;"><code>$token = $_POST['captchacat-token'] ?? '';
$result = Captchacat_Validator::validate($token);

if ($result['valid']) {
    // Process form
} else {
    // Error: $result['message']
}</code></pre>
    <?php endif; ?>
</div>
