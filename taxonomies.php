<?php
if (!defined('ABSPATH')) exit;

function mrp_register_property_taxonomies() {
    register_taxonomy('property_type', 'property', [
        'label' => 'Property Type',
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'property-type']
    ]);

    register_taxonomy('property_status', 'property', [
        'label' => 'Property Status',
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'property-status']
    ]);
}
add_action('init', 'mrp_register_property_taxonomies');
