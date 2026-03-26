# Byebot for WordPress

WordPress plugin for Byebot bot detection. Protects login, registration, and comment forms.

## Installation

### Option 1: Download from GitHub

1. Download this repository as a ZIP file (Code → Download ZIP)
2. Extract the ZIP file
3. Rename the extracted folder to `byebot`
4. Upload the `byebot` folder to your WordPress `wp-content/plugins/` directory
5. Activate the plugin in **Plugins → Installed Plugins**

### Option 2: Git Clone

```bash
cd /path/to/wordpress/wp-content/plugins
git clone https://github.com/ByeBot-Integrations/Wordpress.git byebot
```

Then activate the plugin in **Plugins → Installed Plugins**.

### Option 3: Upload via WordPress Admin

1. Download this repository as a ZIP file
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**
3. Select the ZIP file and click **Install Now**
4. Activate the plugin

## Configuration

After activation, go to **Settings → Byebot** and enter your credentials:

| Setting  | Description                                                                 |
| -------- | --------------------------------------------------------------------------- |
| API Key  | Server-side key for token validation (from your Byebot dashboard)       |
| Site Key | Client-side key displayed in the widget (from your Byebot dashboard)    |

## Usage

### Built-in Protection

Enable protection for WordPress forms using the checkboxes in **Settings → Byebot**:

- **Login Form** - Adds CAPTCHA to `/wp-login.php`
- **Registration Form** - Adds CAPTCHA to the user registration form
- **Comment Form** - Adds CAPTCHA to blog comment forms (automatically skipped for users with moderation capabilities)

### Custom Forms

For custom forms, you can add the CAPTCHA widget manually.

**Shortcode (for posts, pages, or page builders):**

```
[byebot]
```

**PHP (for theme templates):**

```php
<?php byebot_render(); ?>
```

**Server-side validation:**

```php
$token = $_POST['byebot-token'] ?? '';
$result = Byebot_Validator::validate($token);

if ($result['valid']) {
    // CAPTCHA passed - process the form
} else {
    // CAPTCHA failed - show error
    echo 'Error: ' . $result['message'];
}
```

## How It Works

1. The plugin loads the Byebot widget script from `https://challenge.byebot.de/ray/widget.js`
2. When a user interacts with the form, the widget generates a token
3. The token is submitted with the form in a hidden field named `byebot-token`
4. On form submission, the plugin validates the token against the Byebot API
5. If validation passes, the form is processed normally; otherwise, an error is shown

## File Structure

```
byebot/
├── byebot.php              # Main plugin file
├── includes/
│   ├── class-byebot.php           # Main plugin class
│   └── class-byebot-validator.php # Token validation class
├── admin/
│   ├── class-byebot-admin.php     # Admin settings
│   └── views/
│       └── settings-page.php          # Settings page template
├── public/
│   └── class-byebot-public.php    # Frontend/shortcode handling
└── README.md
```

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher

## Testing

1. Go to **Settings → Byebot** and enter your API Key and Site Key
2. Enable "Login Form" protection
3. Log out of WordPress
4. Visit `/wp-login.php`
5. The CAPTCHA widget should appear on the login form
6. Complete the CAPTCHA and log in to verify it works
