<?php
/*
Plugin Name: My Realtor Plugin
Description: Realtor plugin with properties, categories, frontend display and filter form.
Version: 1.0
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

// Include plugin files
require_once plugin_dir_path(__FILE__) . 'includes/cpt-properties.php';
require_once plugin_dir_path(__FILE__) . 'includes/taxonomies.php';
require_once plugin_dir_path(__FILE__) . 'includes/meta-boxes.php';
require_once plugin_dir_path(__FILE__) . 'includes/shortcodes.php';

// Enqueue assets
function mrp_enqueue_assets() {
    wp_enqueue_style('mrp-style', plugin_dir_url(__FILE__) . 'assets/css/style.css');
    wp_enqueue_script('mrp-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', ['jquery'], null, true);
}
add_action('wp_enqueue_scripts', 'mrp_enqueue_assets');
