<?php get_header(); ?>

<?php get_template_part('template-parts/site', 'header'); ?>

<main class="main-content front-page">
    <div class="hero-container">
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Welcome to My Creative World</h1>
                <p class="hero-subtitle">Artist • Creator • Storyteller</p>
                <p class="hero-description">
                    Discover a curated collection of my latest works, artistic journey, and creative process. 
                    Each piece tells a story, captures a moment, and invites you into a world where imagination meets reality.
                </p>
                
                <div class="hero-actions">
                    <a href="<?php echo home_url('/galleries'); ?>" class="btn btn-primary">
                        <span>Explore Gallery</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                    <a href="<?php echo home_url('/contact'); ?>" class="btn btn-secondary">Get In Touch</a>
                </div>
            </div>
            
            <div class="hero-decoration">
                <div class="decoration-circle circle-1"></div>
                <div class="decoration-circle circle-2"></div>
                <div class="decoration-circle circle-3"></div>
            </div>
        </section>
        
        <!-- Optional: Featured works preview -->
        <section class="featured-preview">
            <div class="container">
                <h2 class="section-title">Latest Works</h2>
                <p class="section-subtitle">A glimpse into my recent creative endeavors</p>
                
                <div class="preview-grid">
                    <div class="preview-card">
                        <div class="preview-placeholder">
                            <span>Gallery Preview</span>
                        </div>
                        <p>Add your featured images through the WordPress admin to create an engaging preview of your work.</p>
                    </div>
                    
                    <div class="preview-card">
                        <div class="preview-placeholder">
                            <span>Commission Work</span>
                        </div>
                        <p>Showcase your commission pieces and invite visitors to explore your custom work opportunities.</p>
                    </div>
                    
                    <div class="preview-card">
                        <div class="preview-placeholder">
                            <span>Latest Collection</span>
                        </div>
                        <p>Highlight your newest collection or artistic series to keep visitors engaged with fresh content.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>