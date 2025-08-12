<?php

if (!function_exists('bplvf_get_settings')) {
    function bplvf_get_settings($key, $default = null) {
        $settings = get_option($key, $default);
        return function ($key, $default = null) use (&$settings) {
            $value = $settings[$key] ?? null;
            if ($value !== "" && $value !== null && $value !== []) {
                return $settings[$key];
            }
            return $default;
        };
    }
}