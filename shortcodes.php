<?php
if (!defined('ABSPATH')) exit;

// Property List Shortcode
function mrp_property_list_shortcode($atts) {
    $atts = shortcode_atts(['posts_per_page' => 6], $atts, 'property_list');

    $query = new WP_Query(['post_type'=>'property','posts_per_page'=>$atts['posts_per_page']]);

    ob_start();

    if ($query->have_posts()) {
        echo '<div class="mrp-properties">';
        while ($query->have_posts()) {
            $query->the_post();
            $price = get_post_meta(get_the_ID(), '_mrp_price', true);
            $bedrooms = get_post_meta(get_the_ID(), '_mrp_bedrooms', true);
            $bathrooms = get_post_meta(get_the_ID(), '_mrp_bathrooms', true);
            $location = get_post_meta(get_the_ID(), '_mrp_location', true);

            echo '<div class="mrp-property">';
            echo '<a href="'.get_permalink().'">'.get_the_title().'</a>';
            echo '<p>Price: '.$price.'</p>';
            echo '<p>Bedrooms: '.$bedrooms.', Bathrooms: '.$bathrooms.'</p>';
            echo '<p>Location: '.$location.'</p>';
            echo '</div>';
        }
        echo '</div>';
    } else { echo '<p>No properties found.</p>'; }

    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('property_list','mrp_property_list_shortcode');

// Property Filter Shortcode
function mrp_property_filter_shortcode() {
    ob_start(); ?>
    <form id="mrp-filter-form">
        <select name="property_type">
            <option value="">All Types</option>
            <?php foreach(get_terms(['taxonomy'=>'property_type','hide_empty'=>true]) as $type){
                echo '<option value="'.$type->term_id.'">'.esc_html($type->name).'</option>';
            } ?>
        </select>

        <select name="property_status">
            <option value="">All Status</option>
            <?php foreach(get_terms(['taxonomy'=>'property_status','hide_empty'=>true]) as $status){
                echo '<option value="'.$status->term_id.'">'.esc_html($status->name).'</option>';
            } ?>
        </select>

        <input type="number" name="bedrooms" placeholder="Bedrooms">
        <input type="number" name="bathrooms" placeholder="Bathrooms">
        <input type="number" name="min_price" placeholder="Min Price">
        <input type="number" name="max_price" placeholder="Max Price">

        <button type="submit">Filter</button>
    </form>

    <div id="mrp-filter-results"></div>

    <script>
    jQuery(document).ready(function($){
        $('#mrp-filter-form').on('submit', function(e){
            e.preventDefault();
            var data = $(this).serialize();
            $.ajax({
                url: "<?php echo admin_url('admin-ajax.php'); ?>",
                type: "POST",
                data: data + '&action=mrp_filter_properties',
                success: function(response){ $('#mrp-filter-results').html(response); }
            });
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('property_filter','mrp_property_filter_shortcode');

// AJAX callback
function mrp_filter_properties_callback() {
    $args=['post_type'=>'property','posts_per_page'=>-1];

    if(!empty($_POST['property_type'])) $args['tax_query'][]=[
        'taxonomy'=>'property_type',
        'field'=>'term_id',
        'terms'=>intval($_POST['property_type'])
    ];

    if(!empty($_POST['property_status'])) $args['tax_query'][]=[
        'taxonomy'=>'property_status',
        'field'=>'term_id',
        'terms'=>intval($_POST['property_status'])
    ];

    $meta_query=[];
    if(!empty($_POST['bedrooms'])) $meta_query[]=['key'=>'_mrp_bedrooms','value'=>intval($_POST['bedrooms']),'compare'=>'>='];
    if(!empty($_POST['bathrooms'])) $meta_query[]=['key'=>'_mrp_bathrooms','value'=>intval($_POST['bathrooms']),'compare'=>'>='];
    if(!empty($_POST['min_price'])) $meta_query[]=['key'=>'_mrp_price','value'=>intval($_POST['min_price']),'compare'=>'>=','type'=>'NUMERIC'];
    if(!empty($_POST['max_price'])) $meta_query[]=['key'=>'_mrp_price','value'=>intval($_POST['max_price']),'compare'=>'<=','type'=>'NUMERIC'];

    if($meta_query) $args['meta_query']=$meta_query;

    $query=new WP_Query($args);

    if($query->have_posts()){
        while($query->have_posts()): $query->the_post();
            $price = get_post_meta(get_the_ID(), '_mrp_price', true);
            echo '<div class="mrp-property">';
            echo '<a href="'.get_permalink().'">'.get_the_title().'</a>';
            echo '<p>Price: '.$price.'</p>';
            echo '</div>';
        endwhile;
    } else { echo '<p>No properties found.</p>'; }

    wp_reset_postdata();
    wp_die();
}
add_action('wp_ajax_mrp_filter_properties','mrp_filter_properties_callback');
add_action('wp_ajax_nopriv_mrp_filter_properties','mrp_filter_properties_callback');
