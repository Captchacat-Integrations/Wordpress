<?php
/**
 * Token validation class.
 */

if (!defined('ABSPATH')) {
    exit;
}

class Byebot_Validator {

    /**
     * Validate a Byebot token.
     *
     * @param string $token The token to validate.
     * @return array Result with 'valid' boolean and optional 'message'.
     */
    public static function validate($token) {
        if (empty($token)) {
            return array(
                'valid' => false,
                'message' => 'Token is empty',
            );
        }

        $api_key = get_option('byebot_api_key', '');

        $response = wp_remote_post(
            'https://challenge.byebot.de/validate_token',
            array(
                'headers' => array(
                    'Content-Type' => 'application/json',
                ),
                'body' => wp_json_encode(array(
                    'api_key' => $api_key,
                    'token' => $token,
                )),
                'timeout' => 10,
            )
        );

        if (is_wp_error($response)) {
            return array(
                'valid' => false,
                'message' => $response->get_error_message(),
            );
        }

        $code = wp_remote_retrieve_response_code($response);

        if ($code >= 200 && $code < 300) {
            return array('valid' => true);
        }

        return array(
            'valid' => false,
            'message' => 'Server error: ' . $code,
        );
    }
}
