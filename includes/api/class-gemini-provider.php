<?php
/**
 * Google Gemini API Provider
 *
 * @package AI_Featured_Image_Generator
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Class AIFIG_Gemini_Provider
 *
 * Google Gemini implementation on the Gemini Interactions API: Nano Banana 2.1
 * for images (Google shut down Imagen) and Gemini 3.5 Flash-Lite for alt text.
 */
class AIFIG_Gemini_Provider extends AIFIG_API_Interface
{

    /**
     * Gemini Interactions API endpoint, used for image generation and alt text.
     *
     * @var string
     */
    private $api_endpoint = 'https://generativelanguage.googleapis.com/v1beta/interactions';

    /**
     * Image generation model.
     */
    const IMAGE_MODEL = 'gemini-nano-banana-2.1';

    /**
     * Default alt-text (vision) model.
     */
    const VISION_MODEL = 'gemini-3.5-flash-lite';

    /**
     * Get provider name.
     *
     * @return string
     */
    public function get_provider_name()
    {
        return 'Google Gemini (Nano Banana 2.1)';
    }

    /**
     * Generate an image from a prompt.
     *
     * @param string $prompt Image generation prompt.
     * @param int    $width  Image width in pixels.
     * @param int    $height Image height in pixels.
     * @return array|WP_Error Array with 'url' key on success, WP_Error on failure.
     */
    public function generate_image($prompt, $width = 1024, $height = 675)
    {
        $body = array(
            'model'           => self::IMAGE_MODEL,
            'input'           => array(
                array(
                    'type' => 'text',
                    'text' => $prompt,
                ),
            ),
            'response_format' => array(
                'type'         => 'image',
                'aspect_ratio' => $this->get_aspect_ratio($width, $height),
            ),
        );

        $data = $this->post_interaction($body, 120);
        if (is_wp_error($data)) {
            return $data;
        }

        // The image comes back base64-encoded in an "image" block of a model_output step.
        $image_data = '';
        foreach ($this->get_output_blocks($data, 'image') as $block) {
            if (!empty($block['data'])) {
                $image_data = base64_decode($block['data']);
                break;
            }
        }

        if ('' === $image_data || false === $image_data) {
            $status = isset($data['status']) ? (string) $data['status'] : '';
            return new WP_Error(
                'invalid_response',
                '' !== $status && 'completed' !== $status
                    /* translators: %s: Interaction status returned by Gemini, e.g. "failed" or "incomplete". */
                    ? sprintf(__('Invalid API response: No image data found (status: %s)', 'featured-image-creator-ai'), $status)
                    : __('Invalid API response: No image data found', 'featured-image-creator-ai')
            );
        }

        // Create temporary file
        $temp_file = wp_tempnam();
        file_put_contents($temp_file, $image_data);

        return array(
            'url' => $temp_file, // Return temp file path instead of URL
            'is_local_file' => true,
            'revised_prompt' => $prompt,
        );
    }

    /**
     * Whether this provider supports vision (alt-text description).
     *
     * @return bool
     */
    public function supports_vision()
    {
        return true;
    }

    /**
     * Describe an image using a Gemini vision model.
     *
     * @param string $file_path Local image path.
     * @param string $context   Optional grounding hint.
     * @return string|WP_Error
     */
    public function describe_image($file_path, $context = '')
    {
        if (!file_exists($file_path)) {
            return new WP_Error('missing_file', __('Image file not found for description.', 'featured-image-creator-ai'));
        }

        $bytes = file_get_contents($file_path);
        if (false === $bytes) {
            return new WP_Error('read_failed', __('Could not read image for description.', 'featured-image-creator-ai'));
        }

        /** This filter allows overriding the Gemini vision model used for alt text. */
        $vision_model = apply_filters('aifig_gemini_vision_model', self::VISION_MODEL);

        $body = array(
            'model' => $vision_model,
            'input' => array(
                array(
                    'type' => 'text',
                    'text' => $this->build_alt_text_prompt($context),
                ),
                array(
                    'type'      => 'image',
                    'data'      => base64_encode($bytes),
                    'mime_type' => $this->guess_mime($file_path),
                ),
            ),
        );

        // Keep thinking to the minimum for a one-line description. Only sent for
        // the default model, since other models may not accept this setting.
        if (self::VISION_MODEL === $vision_model) {
            $body['generation_config'] = array('thinking_level' => 'minimal');
        }

        $data = $this->post_interaction($body, 45);
        if (is_wp_error($data)) {
            return new WP_Error('vision_error', $data->get_error_message());
        }

        $text = '';
        foreach ($this->get_output_blocks($data, 'text') as $block) {
            if (isset($block['text'])) {
                $text .= ' ' . $block['text'];
            }
        }

        if ('' === trim($text)) {
            return new WP_Error('vision_invalid', __('No description returned.', 'featured-image-creator-ai'));
        }

        $alt = $this->clean_alt_text($text);
        if ('' === $alt) {
            return new WP_Error('vision_empty', __('Empty description returned.', 'featured-image-creator-ai'));
        }

        return $alt;
    }

    /**
     * Send a request to the Gemini Interactions API.
     *
     * @param array $body    Request body.
     * @param int   $timeout Request timeout in seconds.
     * @return array|WP_Error Decoded response on success, WP_Error on failure.
     */
    private function post_interaction($body, $timeout)
    {
        $response = wp_remote_post(
            $this->api_endpoint,
            array(
                'headers' => array(
                    'x-goog-api-key' => $this->api_key,
                    'Content-Type'   => 'application/json',
                    'Api-Revision'   => '2026-05-20',
                ),
                'body'    => wp_json_encode($body),
                'timeout' => $timeout,
            )
        );

        if (is_wp_error($response)) {
            return new WP_Error(
                'api_request_failed',
                sprintf(
                    /* translators: %s: Error message */
                    __('API request failed: %s', 'featured-image-creator-ai'),
                    $response->get_error_message()
                )
            );
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $data = json_decode(wp_remote_retrieve_body($response), true);

        if (200 !== $response_code) {
            $error_message = isset($data['error']['message']) ? $data['error']['message'] : __('Unknown error', 'featured-image-creator-ai');

            return new WP_Error(
                'api_error',
                sprintf(
                    /* translators: 1: HTTP status code, 2: Error message */
                    __('API returned error (HTTP %1$d): %2$s', 'featured-image-creator-ai'),
                    $response_code,
                    $error_message
                )
            );
        }

        return is_array($data) ? $data : array();
    }

    /**
     * Collect the content blocks of one type (e.g. "image" or "text") from the
     * model_output steps of an Interactions API response.
     *
     * @param array  $data Decoded response.
     * @param string $type Block type to collect.
     * @return array[] Matching blocks, in order.
     */
    private function get_output_blocks($data, $type)
    {
        $blocks = array();
        if (empty($data['steps']) || !is_array($data['steps'])) {
            return $blocks;
        }

        foreach ($data['steps'] as $step) {
            if (!is_array($step) || (isset($step['type']) && 'model_output' !== $step['type'])) {
                continue;
            }
            if (empty($step['content']) || !is_array($step['content'])) {
                continue;
            }
            foreach ($step['content'] as $block) {
                if (is_array($block) && isset($block['type']) && $type === $block['type']) {
                    $blocks[] = $block;
                }
            }
        }

        return $blocks;
    }

    /**
     * Validate API key.
     *
     * @return bool|WP_Error True if valid, WP_Error on failure.
     */
    public function validate_api_key()
    {
        // Make a simple API call to validate the key
        $response = wp_remote_get(
            'https://generativelanguage.googleapis.com/v1beta/models?key=' . $this->api_key,
            array(
                'timeout' => 10,
            )
        );

        if (is_wp_error($response)) {
            return $response;
        }

        $response_code = wp_remote_retrieve_response_code($response);

        if (200 === $response_code) {
            return true;
        }

        return new WP_Error(
            'invalid_api_key',
            __('Invalid API key', 'featured-image-creator-ai')
        );
    }

    /**
     * Get the aspect ratio string for Gemini.
     *
     * @param int $width  Desired width.
     * @param int $height Desired height.
     * @return string Aspect ratio string.
     */
    private function get_aspect_ratio($width, $height)
    {
        $ratio = $width / $height;

        // Gemini supports: 1:1, 3:4, 4:3, 9:16, 16:9
        $supported_ratios = array(
            '1:1' => 1.0,
            '3:4' => 0.75,
            '4:3' => 1.333,
            '9:16' => 0.5625,
            '16:9' => 1.777,
        );

        $closest_ratio = '1:1';
        $closest_diff = PHP_FLOAT_MAX;

        foreach ($supported_ratios as $ratio_name => $ratio_value) {
            $diff = abs($ratio - $ratio_value);

            if ($diff < $closest_diff) {
                $closest_diff = $diff;
                $closest_ratio = $ratio_name;
            }
        }

        return $closest_ratio;
    }
}
