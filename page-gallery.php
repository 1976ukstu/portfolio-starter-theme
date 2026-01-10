<?php
/*
Template Name: Gallery Page
Description: Gallery template with beautiful header styling
*/

get_header(); ?>

<?php get_template_part('template-parts/site', 'header'); ?>

<div class="page-header">
    <div class="page-header-content">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-description">Discover a curated collection of stunning visual artworks and photography</p>
    </div>
</div>

<div class="page-content">
    <div class="container">
        
        <!-- Gallery Grid -->
        <?php 
        $wordpress_gallery_displayed = false;
        
        // First check for WordPress Gallery content (prioritize what we actually have)
        if (strpos(get_post()->post_content, 'wp:gallery') !== false || has_shortcode(get_post()->post_content, 'gallery')) {
            // WordPress native gallery handling - let WordPress render the content
            echo '<div class="wordpress-native-gallery">';
            the_content();
            echo '</div>';
            
            $wordpress_gallery_displayed = true;
            $gallery_images = false; // Prevent further processing
        }
        // Check if Meta Box plugin is active and has gallery field (secondary)
        elseif (function_exists('rwmb_meta')) {
            $gallery_images = rwmb_meta('gallery_images');
        } 
        // Manual fallback for testing
        else {
            $gallery_images = false;
        }
        
        // Only show Meta Box gallery or fallback message if WordPress gallery wasn't shown
        if (!$wordpress_gallery_displayed) :
        
        if ($gallery_images && !empty($gallery_images)) : ?>
            <section class="gallery-section">
                <div class="gallery-grid">
                    <?php foreach ($gallery_images as $image) :
                        // Meta Box provides full image data
                        $image_id = is_array($image) ? $image['ID'] : $image;
                        $image_url = is_array($image) ? $image['url'] : wp_get_attachment_image_url($image, 'full');
                        $image_src = is_array($image) ? $image['sizes']['medium'] : wp_get_attachment_image_url($image, 'medium');
                        $image_title = is_array($image) ? $image['title'] : get_the_title($image);
                        $image_alt = is_array($image) ? $image['alt'] : get_post_meta($image, '_wp_attachment_image_alt', true);
                        $image_caption = is_array($image) ? $image['caption'] : wp_get_attachment_caption($image);
                    ?>
                        
                        <div class="gallery-item" data-id="<?php echo esc_attr($image_id); ?>">
                            <a href="<?php echo esc_url($image_url); ?>" class="lightbox-trigger" data-lightbox="gallery">
                                <img src="<?php echo esc_url($image_src); ?>" 
                                     alt="<?php echo esc_attr($image_alt ?: $image_title); ?>"
                                     loading="lazy">
                            </a>
                            
                            <?php if ($image_title || $image_caption) : ?>
                                <div class="gallery-item-info">
                                    <?php if ($image_title) : ?>
                                        <h3 class="image-title"><?php echo esc_html($image_title); ?></h3>
                                    <?php endif; ?>
                                    
                                    <?php if ($image_caption) : ?>
                                        <p class="image-caption"><?php echo esc_html($image_caption); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                    <?php endforeach; ?>
                </div>
            </section>
        <?php else : ?>
            <div class="no-gallery">
                <h2>No Gallery Images Yet</h2>
                <p>Please add images using the gallery field in the page editor, or use a WordPress gallery shortcode.</p>
                
                <?php if (current_user_can('edit_post', get_the_ID())) : ?>
                    <p><a href="<?php echo get_edit_post_link(); ?>" class="btn btn-primary">Edit This Page</a></p>
                <?php endif; ?>
            </div>
        <?php endif; 
        
        endif; // End of !$wordpress_gallery_displayed check ?>
        
    </div>
</div>

<?php get_footer(); ?>