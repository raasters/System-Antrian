<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Development Environment Configuration
|--------------------------------------------------------------------------
|
| This file contains configuration overrides for development environment
|
*/

// Override error reporting for development
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('display_errors', 1);

// Database settings for development
$db['default']['db_debug'] = TRUE;
$db['default']['save_queries'] = TRUE;

// Session settings for development
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = sys_get_temp_dir();
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;

// Security settings for development
$config['csrf_protection'] = FALSE;
$config['csrf_token_name'] = 'csrf_token';
$config['csrf_cookie_name'] = 'csrf_cookie';
$config['csrf_expire'] = 7200;
$config['csrf_regenerate'] = TRUE;
$config['csrf_exclude_uris'] = array();

// Logging for development
$config['log_threshold'] = 4; // Log all messages

// Profiler for development
$config['enable_profiler'] = TRUE;
$config['enable_hooks'] = TRUE;

// Custom application settings
$config['app_name'] = 'Sistem Antrian RSUD R.A. Kartini Jepara';
$config['app_version'] = '1.0.0';
$config['app_environment'] = 'development';

// Helper functions for development
if (!function_exists('dd')) {
    function dd($data) {
        echo '<pre>';
        var_dump($data);
        echo '</pre>';
        die();
    }
}

if (!function_exists('debug')) {
    function debug($data) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }
}
