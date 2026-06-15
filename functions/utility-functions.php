<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function ekvalues_get_value($key, $bypass_cache = false) {
    $key = (string) $key;
    $is_cache_enabled = defined('EKVALUES_ENABLE_CACHE') ? EKVALUES_ENABLE_CACHE : false;
    $cache_duration = defined('EKVALUES_CACHE_DURATION') ? EKVALUES_CACHE_DURATION : 15;
    $cache_key = 'ekvalues_value_' . md5($key);
    $found = false;

    if ($is_cache_enabled && wp_using_ext_object_cache() && !$bypass_cache) {
        $cached_value = wp_cache_get($cache_key, 'ekvalues_values', false, $found);
        if ($found) {
            return $cached_value;
        }
    }

    global $ekvalues_options_cache;
    if (!isset($ekvalues_options_cache)) {
        $ekvalues_options_cache = get_option('ekvalues_options', array());
    }

    $value = null;
    if (is_array($ekvalues_options_cache)) {
        foreach ($ekvalues_options_cache as $pair) {
            if (is_array($pair) && isset($pair['key']) && (string) $pair['key'] === $key) {
                $value = isset($pair['value']) ? $pair['value'] : null;
                break;
            }
        }
    }

    if ($is_cache_enabled && wp_using_ext_object_cache() && !$bypass_cache) {
        wp_cache_set($cache_key, $value, 'ekvalues_values', $cache_duration);
    }

    return $value;
}

function ekvalues_array_find($array, $callback) {
    foreach ($array as $key => $value) {
        if ($callback($value, $key)) {
            return $value;
        }
    }
    return false;
}
