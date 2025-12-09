<?php
if (!defined('ABSPATH')) exit;

function mrp_register_properties_cpt() {
    $labels = [
        'name' => 'Properties',
        'singular_name' => 'Property',
        'add_new_item' => 'Add New Property',
        'edit_item' => 'Edit Property',
        'all_items' => 'All Properties'
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => ['title','editor','thumbnail','custom-fields'],
        'rewrite' => ['slug' => 'properties'],
        'show_in_rest' => true,
    ];

    register_post_type('property', $args);
}
add_action('init', 'mrp_register_properties_cpt');
