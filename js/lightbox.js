/**
 * Lightbox JavaScript for Portfolio Starter Theme
 * Handles image gallery lightbox functionality (Artist-Approved Design)
 */

document.addEventListener('DOMContentLoaded', function() {
    const lightboxTriggers = document.querySelectorAll('.lightbox-trigger');
    
    if (lightboxTriggers.length === 0) return;

    // Create lightbox overlay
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

    // Initialize gallery images array
    function initializeGallery() {
        galleryImages = Array.from(lightboxTriggers).map(trigger => {
            const img = trigger.querySelector('img');
            const itemInfo = trigger.closest('.gallery-item').querySelector('.gallery-item-info');
            
            return {
                src: trigger.href,
                thumb: img.src,
                title: itemInfo ? itemInfo.querySelector('.image-title')?.textContent || '' : '',
                caption: itemInfo ? itemInfo.querySelector('.image-caption')?.textContent || '' : '',
                alt: img.alt
            };
        });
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

    // Event listeners
    lightboxTriggers.forEach((trigger, index) => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            initializeGallery();
            openLightbox(index);
        });
    });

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