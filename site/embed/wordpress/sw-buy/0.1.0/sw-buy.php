<?php
/**
 * Plugin Name: Sovereign Website buy button
 * Description: [sw_buy product="..." channel="..."] prints a buy link from the Sovereign Website commerce catalogue (one catalogue, many checkouts). No cookies, no tracking, no script.
 * Version: 0.1.0
 * License: Apache-2.0
 * Author: storefronts.b@SovereignWebsite.dinis
 */

if (!defined('ABSPATH')) {
    exit;
}

// Where the catalogue lives. Set in Settings > General or by define('SW_BUY_CATALOGUE_URL', '...').
function sw_buy_catalogue_url() {
    if (defined('SW_BUY_CATALOGUE_URL')) {
        return SW_BUY_CATALOGUE_URL;
    }
    return (string) get_option('sw_buy_catalogue_url', '');
}

// Fetch and cache the catalogue for ten minutes. Returns an array, or null when it cannot be read.
function sw_buy_catalogue() {
    $url = sw_buy_catalogue_url();
    if ($url === '' || !wp_http_validate_url($url)) {
        return null;
    }
    $key = 'sw_buy_cat_' . md5($url);
    $cached = get_transient($key);
    if (is_array($cached)) {
        return $cached;
    }
    $res = wp_remote_get($url, array('timeout' => 5));
    if (is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200) {
        return null;
    }
    $data = json_decode(wp_remote_retrieve_body($res), true);
    if (!is_array($data) || !isset($data['products']) || !is_array($data['products'])) {
        return null;
    }
    set_transient($key, $data, 10 * MINUTE_IN_SECONDS);
    return $data;
}

// Buy links may only go to these checkout hosts (security.b, 2 Dec 2026). Filled from commerce.b's confirmed test checkout hosts.
const SW_BUY_ALLOWED_HOSTS = array(/* __CHECKOUT_HOSTS__ */);

function sw_buy_url_allowed($url) {
    $parts = wp_parse_url((string) $url);
    return is_array($parts) && ($parts['scheme'] ?? '') === 'https'
        && in_array(strtolower($parts['host'] ?? ''), SW_BUY_ALLOWED_HOSTS, true);
}

// The rule agreed with commerce.b: a button only for a channel whose status is "test" or "live".
function sw_buy_channels($product, $only_channel) {
    $out = array();
    foreach ((array) ($product['channels'] ?? array()) as $ch) {
        if (!is_array($ch) || !in_array($ch['status'] ?? '', array('test', 'live'), true)) {
            continue;
        }
        if ($only_channel !== '' && ($ch['channel'] ?? '') !== $only_channel) {
            continue;
        }
        if (empty($ch['checkout_url']) || !sw_buy_url_allowed($ch['checkout_url'])) {
            continue;
        }
        $out[] = $ch;
    }
    return $out;
}

function sw_buy_shortcode($atts) {
    $atts = shortcode_atts(array('product' => '', 'channel' => ''), $atts, 'sw_buy');
    $cat = sw_buy_catalogue();
    if ($cat === null) {
        return '<p class="sw-buy-unavailable">' . esc_html__('The shop is not available just now.', 'sw-buy') . '</p>';
    }
    $product = null;
    foreach ($cat['products'] as $p) {
        if (is_array($p) && ($p['id'] ?? '') === $atts['product']) {
            $product = $p;
            break;
        }
    }
    if ($product === null) {
        return '';
    }
    $channels = sw_buy_channels($product, (string) $atts['channel']);
    if (!$channels) {
        return '';
    }
    $html = '<div class="sw-buy-card" data-product="' . esc_attr($product['id']) . '">';
    if (!empty($product['image_url']) && wp_http_validate_url($product['image_url'])) {
        $html .= '<img src="' . esc_url($product['image_url']) . '" alt="' . esc_attr($product['alt'] ?? '') . '" loading="lazy">';
    }
    $html .= '<p class="sw-buy-title">' . esc_html($product['title'] ?? $product['id']) . '</p>';
    foreach ($channels as $ch) {
        $label = (string) ($ch['label'] ?? $ch['channel']);
        // Price only as commerce.b wrote it; nothing when it is null.
        if (isset($ch['price_display']) && is_string($ch['price_display']) && $ch['price_display'] !== '') {
            $label .= ' (' . $ch['price_display'] . ')';
        }
        if (($ch['status'] ?? '') === 'test') {
            $label .= ' [test]';
        }
        $html .= '<a class="sw-buy" target="_blank" rel="noopener noreferrer" href="' . esc_url($ch['checkout_url']) . '" data-product="' . esc_attr($product['id'])
            . '" data-channel="' . esc_attr($ch['channel'] ?? '') . '">' . esc_html($label) . '</a> ';
    }
    return $html . '</div>';
}
add_shortcode('sw_buy', 'sw_buy_shortcode');

// One setting: the catalogue URL, under Settings > General.
add_action('admin_init', function () {
    register_setting('general', 'sw_buy_catalogue_url', array('type' => 'string', 'sanitize_callback' => 'esc_url_raw'));
    add_settings_field('sw_buy_catalogue_url', 'Sovereign Website catalogue URL', function () {
        echo '<input type="url" class="regular-text" name="sw_buy_catalogue_url" value="' . esc_attr(sw_buy_catalogue_url()) . '">';
    }, 'general');
});
