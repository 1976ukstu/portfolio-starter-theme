<?php
/*
Template Name: Contact Page
Description: Contact page with beautiful header styling and enhanced form
*/

get_header(); ?>

<?php get_template_part('template-parts/site', 'header'); ?>

<div class="page-header">
    <div class="page-header-content">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="page-description">Let's start a conversation and create something amazing together</p>
    </div>
</div>

<div class="page-content">
    <div class="container">
        
        <div class="contact-form-section">
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p>I'd love to hear from you about potential projects, commissions, or collaborations.</p>
            </div>
            
            <?php if (isset($_POST['portfolio_contact_form_submitted'])) : ?>
                <div class="form-message success">
                    <p>Thank you for your message! I'll get back to you soon.</p>
                </div>
            <?php endif; ?>
            
            <form class="artist-contact-form" method="post" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject">
                    </div>
                    
                    <div class="form-group">
                        <label for="project-type">Project Type</label>
                        <select id="project-type" name="project-type">
                            <option value="">Select...</option>
                            <option value="commission">Commission</option>
                            <option value="collaboration">Collaboration</option>
                            <option value="inquiry">General Inquiry</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Send Message</button>
                <input type="hidden" name="portfolio_contact_form_submitted" value="1">
            </form>
        </div>
        
    </div>
</div>

<?php get_footer(); ?>