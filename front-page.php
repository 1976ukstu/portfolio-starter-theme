<?php get_header(); ?>

<?php get_template_part('template-parts/site', 'header'); ?>

<main class="main-content front-page">
    <div class="container">
        <section class="hero-section">
            <h1 class="hero-title">Welcome to My Portfolio</h1>
            <p class="hero-description">
                Discover my latest works and artistic journey. Browse through galleries, learn about commission opportunities, and get in touch.
            </p>
            
            <div class="hero-actions">
                <a href="<?php echo home_url('/galleries'); ?>" class="btn btn-primary">View Galleries</a>
                <a href="<?php echo home_url('/contact'); ?>" class="btn btn-secondary">Get In Touch</a>
            </div>
        </section>
        
        <!-- Optional: Featured works section -->
        <section class="featured-works">
            <h2>Featured Works</h2>
            <div class="featured-grid">
                <!-- This can be populated with recent gallery images -->
                <p>Add your featured works here through the WordPress admin.</p>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>