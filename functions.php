<?php
/**
 * Portfolio Starter Theme Functions
 * Essential theme setup and functionality
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function portfolio_starter_setup() {
    // Add theme support for essential features
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Register navigation menus
    register_nav_menus(array(
        'side-panel' => __('Side Panel Navigation', 'portfolio-starter'),
        'primary'    => __('Primary Menu', 'portfolio-starter'),
    ));
}
add_action('after_setup_theme', 'portfolio_starter_setup');

// Enqueue styles and scripts
function portfolio_starter_scripts() {
    wp_enqueue_style('portfolio-starter-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('portfolio-starter-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '1.0.0', true);
    wp_enqueue_script('portfolio-starter-lightbox', get_template_directory_uri() . '/js/lightbox.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'portfolio_starter_scripts');

// Enhanced Contact Form Handler with Debugging
add_action('init', function() {
    if (
        isset($_POST['portfolio_contact_form_submitted']) &&
        isset($_POST['name'], $_POST['email'], $_POST['message']) &&
        !empty($_POST['name']) &&
        !empty($_POST['email']) &&
        !empty($_POST['message'])
    ) {
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $subject = sanitize_text_field($_POST['subject'] ?? '');
        $project_type = sanitize_text_field($_POST['project-type'] ?? '');
        $message = sanitize_textarea_field($_POST['message']);
        
        // Log form submission attempt
        error_log('Portfolio contact form submitted by: ' . $name . ' (' . $email . ')');
        
        $to = get_option('admin_email'); // Use site admin email
        $mail_subject = ($subject ? $subject . ' - ' : '') . 'Portfolio Contact Form';
        $body = "Name: $name\nEmail: $email\nProject Type: $project_type\nMessage:\n$message";
        
        // Enhanced headers for better deliverability
        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $name . ' <' . $email . '>',
            'From: ' . get_bloginfo('name') . ' <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>'
        );
        
        if (is_email($email)) {
            error_log('Attempting to send email to: ' . $to);
            
            $success = wp_mail($to, $mail_subject, $body, $headers);
            
            if ($success) {
                error_log('Contact form email sent successfully');
                // You could redirect or show success message here
            } else {
                error_log('Contact form email failed to send');
            }
        } else {
            error_log('Invalid email address in contact form: ' . $email);
        }
    }
});