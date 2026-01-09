/**
 * Navigation JavaScript for Portfolio Starter Theme
 * Handles hamburger menu and side panel functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const sidePanel = document.querySelector('.side-panel');
    const body = document.body;

    if (hamburger && sidePanel) {
        hamburger.addEventListener('click', function() {
            // Toggle the open class on the side panel
            sidePanel.classList.toggle('open');
            
            // Optional: Add class to body to prevent scrolling when menu is open
            body.classList.toggle('menu-open');
            
            // Toggle hamburger animation
            hamburger.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (sidePanel.classList.contains('open')) {
                if (!sidePanel.contains(e.target) && !hamburger.contains(e.target)) {
                    sidePanel.classList.remove('open');
                    body.classList.remove('menu-open');
                    hamburger.classList.remove('active');
                }
            }
        });

        // Close menu when pressing escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidePanel.classList.contains('open')) {
                sidePanel.classList.remove('open');
                body.classList.remove('menu-open');
                hamburger.classList.remove('active');
            }
        });
    }
});