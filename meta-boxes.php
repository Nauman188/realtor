<?php
if (!defined('ABSPATH')) exit;

function mrp_add_meta_boxes() {
    add_meta_box('mrp_property_details', 'Property Details', 'mrp_property_details_callback', 'property', 'normal', 'high');
}

function mrp_property_details_callback($post) {
    wp_nonce_field('mrp_save_meta', 'mrp_meta_nonce');

    $price = get_post_meta($post->ID, '_mrp_price', true);
    $bedrooms = get_post_meta($post->ID, '_mrp_bedrooms', true);
    $bathrooms = get_post_meta($post->ID, '_mrp_bathrooms', true);
    $location = get_post_meta($post->ID, '_mrp_location', true);

    echo '<p><label>Price:</label> <input type="text" name="mrp_price" value="'.esc_attr($price).'" /></p>';
    echo '<p><label>Bedrooms:</label> <input type="number" name="mrp_bedrooms" value="'.esc_attr($bedrooms).'" /></p>';
    echo '<p><label>Bathrooms:</label> <input type="number" name="mrp_bathrooms" value="'.esc_attr($bathrooms).'" /></p>';
    echo '<p><label>Location:</label> <input type="text" name="mrp_location" value="'.esc_attr($location).'" /></p>';
}

function mrp_save_meta_boxes($post_id) {
    if (!isset($_POST['mrp_meta_nonce']) || !wp_verify_nonce($_POST['mrp_meta_nonce'], 'mrp_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    update_post_meta($post_id, '_mrp_price', sanitize_text_field($_POST['mrp_price']));
    update_post_meta($post_id, '_mrp_bedrooms', intval($_POST['mrp_bedrooms']));
    update_post_meta($post_id, '_mrp_bathrooms', intval($_POST['mrp_bathrooms']));
    update_post_meta($post_id, '_mrp_location', sanitize_text_field($_POST['mrp_location']));
}

add_action('add_meta_boxes', 'mrp_add_meta_boxes');
add_action('save_post', 'mrp_save_meta_boxes');
