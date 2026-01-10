/**
 * Lightbox JavaScript for Portfolio Starter Theme
 * Handles image gallery lightbox functionality (Artist-Approved Design)
 */

document.addEventListener('DOMContentLoaded', function() {
    // Create lightbox overlay FIRST (before any returns)
    const overlay = document.createElement('div');
    overlay.className = 'lightbox-overlay';
    overlay.innerHTML = `
        <div class="lightbox-content">
            <button class="lightbox-close" aria-label="Close lightbox"></button>
            <img class="lightbox-image" src="" alt="">
            <div class="lightbox-info">
                <h3 class="lightbox-title"></h3>
                <p class="lightbox-subtitle"></p>
                <p class="lightbox-description"></p>
            </div>
            <button class="lightbox-prev lightbox-nav" aria-label="Previous image"></button>
            <button class="lightbox-next lightbox-nav" aria-label="Next image"></button>
            <div class="lightbox-counter"></div>
        </div>
    `;
    
    document.body.appendChild(overlay);

    // Get lightbox elements
    const lightboxContent = overlay.querySelector('.lightbox-content');
    const lightboxImage = overlay.querySelector('.lightbox-image');
    const lightboxTitle = overlay.querySelector('.lightbox-title');
    const lightboxSubtitle = overlay.querySelector('.lightbox-subtitle');
    const lightboxDescription = overlay.querySelector('.lightbox-description');
    const lightboxClose = overlay.querySelector('.lightbox-close');
    const lightboxPrev = overlay.querySelector('.lightbox-prev');
    const lightboxNext = overlay.querySelector('.lightbox-next');
    const lightboxCounter = overlay.querySelector('.lightbox-counter');

    let currentImageIndex = 0;
    let galleryImages = [];

    // Look for WordPress gallery images (no links by default) and custom lightbox triggers
    const wpGalleryImages = document.querySelectorAll('.wp-block-gallery img');
    const customTriggers = document.querySelectorAll('.lightbox-trigger');
    
    // If we have WordPress gallery images but no links, make them clickable!
    if (wpGalleryImages.length > 0) {
        wpGalleryImages.forEach(function(img, index) {
            // Make image clickable
            img.style.cursor = 'pointer';
            img.addEventListener('click', function() {
                initializeWordPressGallery();
                openLightbox(index);
            });
        });
    }
    
    // Also handle custom lightbox triggers if they exist
    const allTriggers = document.querySelectorAll('.lightbox-trigger');
    allTriggers.forEach((trigger, index) => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            initializeCustomGallery();
            openLightbox(index);
        });
    });
    
    if (wpGalleryImages.length === 0 && allTriggers.length === 0) {
        return;
    }

    // Initialize gallery images array for WordPress galleries
    function initializeWordPressGallery() {
        const wpImages = document.querySelectorAll('.wp-block-gallery img');
        galleryImages = Array.from(wpImages).map(img => {
            // Get full-size image URL from srcset or current src
            const fullSizeUrl = getFullSizeImageUrl(img);
            
            return {
                src: fullSizeUrl,
                thumb: img.src,
                title: img.alt || '',
                caption: '',
                alt: img.alt || ''
            };
        });
    }

    // Initialize gallery images array for custom galleries
    function initializeCustomGallery() {
        const lightboxTriggers = document.querySelectorAll('.lightbox-trigger');
        galleryImages = Array.from(lightboxTriggers).map(trigger => {
            const img = trigger.querySelector('img');
            
            // Handle custom gallery items
            let itemInfo = null;
            if (trigger.closest('.gallery-item')) {
                itemInfo = trigger.closest('.gallery-item').querySelector('.gallery-item-info');
            }
            
            return {
                src: trigger.href || trigger.getAttribute('href'),
                thumb: img.src,
                title: itemInfo ? itemInfo.querySelector('.image-title')?.textContent || '' : (img.alt || img.title || ''),
                caption: itemInfo ? itemInfo.querySelector('.image-caption')?.textContent || '' : '',
                alt: img.alt || ''
            };
        });
    }

    // Get full-size image URL from WordPress image
    function getFullSizeImageUrl(img) {
        // Try to get full size from srcset
        const srcset = img.getAttribute('srcset');
        if (srcset) {
            const srcsetArray = srcset.split(',');
            // Get the largest image (last in srcset usually)
            const lastSrc = srcsetArray[srcsetArray.length - 1].trim();
            const fullUrl = lastSrc.split(' ')[0];
            return fullUrl;
        }
        
        // Fallback: try to construct full-size URL by removing size suffix
        let fullUrl = img.src.replace(/-\d+x\d+(\.[^.]+)$/, '$1');
        return fullUrl;
    }

    // Open lightbox
    function openLightbox(index) {
        currentImageIndex = index;
        showImage(currentImageIndex);
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Hide navigation if only one image
        if (galleryImages.length === 1) {
            overlay.classList.add('single-image');
        }
    }

    // Close lightbox
    function closeLightbox() {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
        
        setTimeout(() => {
            overlay.classList.remove('single-image');
        }, 300);
    }

    // Show specific image
    function showImage(index) {
        if (index < 0 || index >= galleryImages.length) return;
        
        const image = galleryImages[index];
        
        lightboxImage.src = image.src;
        lightboxImage.alt = image.alt;
        lightboxTitle.textContent = image.title;
        lightboxSubtitle.textContent = ''; // Could be used for date/medium
        lightboxDescription.textContent = image.caption;
        
        // Update counter
        lightboxCounter.textContent = `${index + 1} / ${galleryImages.length}`;
        
        // Hide info section if no title or caption
        const lightboxInfo = overlay.querySelector('.lightbox-info');
        if (!image.title && !image.caption) {
            lightboxInfo.style.display = 'none';
        } else {
            lightboxInfo.style.display = 'block';
        }
    }

    // Navigate to previous image
    function showPreviousImage() {
        currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
        showImage(currentImageIndex);
    }

    // Navigate to next image
    function showNextImage() {
        currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
        showImage(currentImageIndex);
    }



    lightboxClose.addEventListener('click', closeLightbox);
    lightboxPrev.addEventListener('click', showPreviousImage);
    lightboxNext.addEventListener('click', showNextImage);

    // Close on overlay click (but not on content click)
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            closeLightbox();
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (!overlay.classList.contains('active')) return;
        
        switch(e.key) {
            case 'Escape':
                closeLightbox();
                break;
            case 'ArrowLeft':
                if (galleryImages.length > 1) showPreviousImage();
                break;
            case 'ArrowRight':
                if (galleryImages.length > 1) showNextImage();
                break;
        }
    });
});