<?php
if(!defined('ABSPATH')) exit;

get_header();

if(have_posts()): while(have_posts()): the_post();

$price = get_post_meta(get_the_ID(), '_mrp_price', true);
$bedrooms = get_post_meta(get_the_ID(), '_mrp_bedrooms', true);
$bathrooms = get_post_meta(get_the_ID(), '_mrp_bathrooms', true);
$location = get_post_meta(get_the_ID(), '_mrp_location', true);
$type = get_the_terms(get_the_ID(),'property_type');
$status = get_the_terms(get_the_ID(),'property_status');
?>

<div class="mrp-single-property">
    <h1><?php the_title(); ?></h1>
    <p><strong>Price:</strong> <?php echo esc_html($price); ?></p>
    <p><strong>Bedrooms:</strong> <?php echo esc_html($bedrooms); ?></p>
    <p><strong>Bathrooms:</strong> <?php echo esc_html($bathrooms); ?></p>
    <p><strong>Location:</strong> <?php echo esc_html($location); ?></p>
    <p><strong>Type:</strong> <?php echo $type ? esc_html($type[0]->name) : '-'; ?></p>
    <p><strong>Status:</strong> <?php echo $status ? esc_html($status[0]->name) : '-'; ?></p>

    <?php if(has_post_thumbnail()): ?>
        <div class="mrp-property-image"><?php the_post_thumbnail('large'); ?></div>
    <?php endif; ?>

    <div class="mrp-property-content"><?php the_content(); ?></div>
</div>

<?php
endwhile; endif;
get_footer();
