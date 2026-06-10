/**
 * WowGallery – Vanilla JavaScript for all layout modes.
 *
 * Handles:
 * - Justified layout row-height calculation
 * - PhotoSwipe v5 lightbox initialisation
 * - "Load more" / infinite scroll
 * - Lazy loading with IntersectionObserver
 * - Keyboard navigation
 * - Slider arrow / dot navigation
 *
 * @copyright
 * Patrick Manneck · IT-Service-Harpstedt
 * Celler Ring 5, 27243 Harpstedt, Deutschland
 */

(function () {
    'use strict';

    /* ======================================================================
       1. Constants & Helpers
       ====================================================================== */

    const SELECTORS = {
        gallery:      '.wowgallery',
        items:        '.wowgallery-items',
        item:         '.wowgallery-item',
        img:          '.wowgallery-img',
        link:         '.wowgallery-link',
        loadMoreBtn:  '.wowgallery-loadmore-btn',
        sliderTrack:  '.wowgallery-slider-track',
        sliderPrev:   '[data-wowgallery-slider-prev]',
        sliderNext:   '[data-wowgallery-slider-next]',
        sliderDot:    '.wowgallery-slider-dot',
    };

    /**
     * Parse a data attribute as integer, with fallback.
     */
    function dataInt(el, attr, fallback) {
        const val = el.dataset[attr];
        if (val === undefined || val === '') return fallback;
        const num = parseInt(val, 10);
        return isNaN(num) ? fallback : num;
    }

    /**
     * Debounce helper.
     */
    function debounce(fn, delay) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    /**
     * Get scroll behavior based on user preference.
     */
    function getScrollBehavior() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    }

    /* ======================================================================
       2. Justified Layout Engine (Handled purely by CSS flexbox)
       ====================================================================== */

    /* ======================================================================
       3. PhotoSwipe v5 Lightbox Initialisation
       ====================================================================== */

    function initLightbox(gallery) {
        if (dataInt(gallery, 'wowgalleryLightbox', 0) !== 1) return;

        const effect = gallery.getAttribute('data-wowgallery-effect') || 'zoom';

        // PhotoSwipe must be loaded separately; check availability
        function tryInit() {
            if (typeof window.PhotoSwipeLightbox === 'undefined') {
                // Try the ESM module import
                const moduleUrl = document.querySelector('script[src*="photoswipe-lightbox"]');
                if (!moduleUrl) return;

                import(moduleUrl.src).then((module) => {
                    const Lightbox = module.default || module.PhotoSwipeLightbox;
                    if (Lightbox) setupPhotoSwipe(gallery, Lightbox, effect);
                }).catch(() => {
                    // PhotoSwipe not available – links will work as normal hrefs
                });
                return;
            }

            setupPhotoSwipe(gallery, window.PhotoSwipeLightbox, effect);
        }

        tryInit();
    }

    function setupPhotoSwipe(gallery, Lightbox, effect) {
        const duration = dataInt(gallery, 'wowgalleryDuration', 333);

        let psEffect = 'zoom';
        let mainClass = 'wowgallery-pswp-' + effect;
        if (effect === 'fade') {
            psEffect = 'fade';
        } else if (effect === 'slide') {
            psEffect = 'fade'; // Slide uses fade internally for opacity
            mainClass = 'wowgallery-pswp-effect-slide';
        } else if (effect === 'blossom') {
            psEffect = 'fade';
            mainClass = 'wowgallery-pswp-effect-blossom';
        } else if (effect === 'none') {
            psEffect = 'none';
        }

        const options = {
            gallery: '#' + gallery.id,
            children: SELECTORS.link,
            pswpModule: () => {
                // Try to dynamically import PhotoSwipe core
                const base = document.querySelector('script[src*="photoswipe"]');
                if (base) {
                    const coreSrc = base.src.replace('photoswipe-lightbox.esm.min.js', 'photoswipe.esm.min.js');
                    return import(coreSrc);
                }
                return import('photoswipe');
            },
            padding: { top: 40, bottom: 40, left: 40, right: 40 },
            showHideAnimationType: psEffect,
            showAnimationDuration: duration,
            hideAnimationDuration: duration,
            zoomAnimationDuration: duration,
            mainClass: mainClass
        };

        // Download button
        if (dataInt(gallery, 'wowgalleryDownload', 0) === 1) {
            options.paddedBottom = true;
        }

        const lightbox = new Lightbox(options);

        // Add download button if enabled
        if (dataInt(gallery, 'wowgalleryDownload', 0) === 1) {
            lightbox.on('uiRegister', function () {
                lightbox.pswp.ui.registerElement({
                    name: 'download-button',
                    order: 15,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('download', '');
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Herunterladen');

                        pswp.on('change', function () {
                            const currItem = pswp.currSlide;
                            if (currItem && currItem.data && currItem.data.element) {
                                const downloadUrl = currItem.data.element.dataset.wowgalleryDownload;
                                el.href = downloadUrl || currItem.data.src || '';
                            }
                        });
                    },
                });
            });
        }

        // Add individual Social Share buttons if enabled
        if (dataInt(gallery, 'wowgalleryShare', 0) === 1) {
            lightbox.on('uiRegister', function () {
                
                // WhatsApp
                lightbox.pswp.ui.registerElement({
                    name: 'share-whatsapp',
                    order: 16,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Auf WhatsApp teilen');
                        pswp.on('change', function () {
                            el.href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(window.location.href);
                        });
                    }
                });

                // Facebook
                lightbox.pswp.ui.registerElement({
                    name: 'share-facebook',
                    order: 17,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Auf Facebook teilen');
                        pswp.on('change', function () {
                            el.href = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href);
                        });
                    }
                });

                // Twitter / X
                lightbox.pswp.ui.registerElement({
                    name: 'share-twitter',
                    order: 18,
                    isButton: true,
                    tagName: 'a',
                    html: '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>',
                    onInit: function (el, pswp) {
                        el.setAttribute('target', '_blank');
                        el.setAttribute('rel', 'noopener');
                        el.setAttribute('title', 'Auf X/Twitter teilen');
                        pswp.on('change', function () {
                            el.href = 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(window.location.href);
                        });
                    }
                });

            });
        }

        lightbox.init();

        // Dynamically calculate scale to counter-scale border-radius visually
        lightbox.on('firstUpdate', () => {
            const pswp = lightbox.pswp;
            const updateScale = () => {
                if (!pswp || !pswp.isOpen) return;
                if (pswp.currSlide && pswp.currSlide.currZoomLevel) {
                    const scale = pswp.currSlide.currZoomLevel;
                    if (scale > 0 && scale !== pswp._lastScale) {
                        pswp.element.style.setProperty('--pswp-scale', scale);
                        pswp._lastScale = scale;
                    }
                }
                requestAnimationFrame(updateScale);
            };
            requestAnimationFrame(updateScale);
        });

        // Store reference for cleanup
        gallery._wowgalleryLightbox = lightbox;
    }

    /* ======================================================================
       4. Load More / Infinite Scroll
       ====================================================================== */

    function initLoadMore(gallery) {
        const btn = gallery.querySelector(SELECTORS.loadMoreBtn);
        if (!btn) return;

        const mode = gallery.dataset.wowgalleryPagination;
        const albumId = gallery.dataset.wowgalleryAlbumId;
        const layout = gallery.dataset.wowgalleryLayout;
        let isLoading = false;

        // Initialize cursor based on currently displayed items
        if (!gallery.dataset.wowgalleryCursor) {
            const items = gallery.querySelectorAll(SELECTORS.item);
            let maxId = 0;
            // The cursor is based on ordering/ID. If ordering is used, we need the last ID.
            // But wait, the JS doesn't know the ID unless we expose it.
            // The simplest way to track cursor is to let the initial load set it on the gallery,
            // or we just use an offset. Wait, we use ID. So we must put the max ID somewhere.
            // Since we didn't add data-wowgallery-id to items yet, we will just use 
            // the count of items as the cursor for offset if needed, OR we must update 
            // the PHP to output data-wowgallery-cursor on the gallery wrapper.
        }

        async function revealMore() {
            if (isLoading) return;

            // Handle legacy hidden items (from first page load if step is used without AJAX)
            const hiddenItems = gallery.querySelectorAll('[data-wowgallery-hidden="1"]');
            if (hiddenItems.length > 0) {
                const step = dataInt(btn, 'wowgalleryStep', 12);
                let shown = 0;
                hiddenItems.forEach(function (item) {
                    if (shown >= step) return;
                    item.style.display = '';
                    item.removeAttribute('data-wowgallery-hidden');
                    shown++;
                });

                const remaining = gallery.querySelectorAll('[data-wowgallery-hidden="1"]');
                if (remaining.length === 0) {
                    btn.disabled = true;
                    btn.textContent = 'Alle Bilder geladen';
                    if (mode === 'infinite') btn.style.display = 'none';
                }
                return;
            }

            // AJAX fetching
            const cursor = gallery.dataset.wowgalleryCursor;
            if (!albumId || !cursor || cursor === '0') {
                btn.disabled = true;
                btn.textContent = 'Alle Bilder geladen';
                if (mode === 'infinite') btn.style.display = 'none';
                return;
            }

            isLoading = true;
            const originalText = btn.textContent;
            btn.textContent = 'Lade...';
            btn.disabled = true;

            try {
                const url = new URL(window.location.href);
                url.searchParams.set('option', 'com_wowgallery');
                url.searchParams.set('view', 'album');
                url.searchParams.set('format', 'json');
                url.searchParams.set('id', albumId);
                url.searchParams.set('cursor', cursor);

                const response = await fetch(url);
                const data = await response.json();

                if (data.success && data.html) {
                    const itemsContainer = gallery.querySelector(SELECTORS.items);
                    if (itemsContainer) {
                        itemsContainer.insertAdjacentHTML('beforeend', data.html);

                        // Re-initialize lazy loading and lightbox for new items
                        const newImages = itemsContainer.querySelectorAll(SELECTORS.img + ':not(.wowgallery-loaded):not([data-wowgallery-loading])');
                        if (newImages.length > 0 && 'IntersectionObserver' in window) {
                            const observer = new IntersectionObserver(function (entries) {
                                entries.forEach(function (entry) {
                                    if (entry.isIntersecting) {
                                        const img = entry.target;
                                        if (img.dataset.src) {
                                            img.src = img.dataset.src;
                                            img.removeAttribute('data-src');
                                        }
                                        observer.unobserve(img);
                                    }
                                });
                            }, { rootMargin: '200px 0px', threshold: 0.01 });

                            newImages.forEach(img => {
                                img.dataset.wowgalleryLoading = 'true';
                                img.addEventListener('load', function () {
                                    img.classList.add('wowgallery-loaded');
                                    delete img.dataset.wowgalleryLoading;
                                }, { once: true });
                                observer.observe(img);
                            });
                        }

                        // Update lightbox with new items
                        if (gallery._wowgalleryLightbox) {
                            gallery._wowgalleryLightbox.init(); // Refresh or rely on DOM parsing
                        }
                    }

                    gallery.dataset.wowgalleryCursor = data.cursor || '0';

                    if (!data.hasMore) {
                        btn.disabled = true;
                        btn.textContent = 'Alle Bilder geladen';
                        if (mode === 'infinite') btn.style.display = 'none';
                    } else {
                        btn.disabled = false;
                        btn.textContent = originalText;
                    }
                } else {
                    btn.disabled = true;
                    btn.textContent = 'Keine weiteren Bilder';
                }
            } catch (e) {
                console.error('WowGallery Load Error:', e);
                btn.disabled = false;
                btn.textContent = 'Fehler aufgetreten. Erneut versuchen';
            } finally {
                isLoading = false;
            }
        }

        btn.addEventListener('click', revealMore);

        if (mode === 'infinite' && 'IntersectionObserver' in window) {
            btn.style.opacity = '0';
            btn.style.pointerEvents = 'none';
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && !btn.disabled && !isLoading) {
                        revealMore();
                    }
                });
            }, { rootMargin: '300px 0px' });
            observer.observe(btn);
        }
    }

    /* ======================================================================
       5. Lazy Loading via IntersectionObserver
       ====================================================================== */

    function initLazyLoading(gallery) {
        if (!('IntersectionObserver' in window)) return;

        const images = gallery.querySelectorAll(SELECTORS.img);

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;

                        // If data-src is used for deferred loading
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }

                        observer.unobserve(img);
                    }
                });
            },
            {
                rootMargin: '200px 0px',
                threshold: 0.01,
            }
        );

        images.forEach(function (img) {
            // If image is already loaded (e.g. from cache), apply loaded state immediately
            if (img.complete && img.naturalHeight > 0) {
                img.classList.add('wowgallery-loaded');
                delete img.dataset.wowgalleryLoading;
            } else {
                // Otherwise mark it as loading and wait for load event
                img.dataset.wowgalleryLoading = 'true';
                img.addEventListener('load', function () {
                    img.classList.add('wowgallery-loaded');
                    delete img.dataset.wowgalleryLoading;
                }, { once: true });
            }

            observer.observe(img);
        });
    }

    /* ======================================================================
       6. Keyboard Navigation
       ====================================================================== */

    function initKeyboard(gallery) {
        if (dataInt(gallery, 'wowgalleryKeyboard', 0) !== 1) return;

        const layout = gallery.dataset.wowgalleryLayout;

        gallery.addEventListener('keydown', function (e) {
            if (layout === 'slider') {
                handleSliderKeyboard(gallery, e);
            }
        });
    }

    function handleSliderKeyboard(gallery, e) {
        const track = gallery.querySelector(SELECTORS.sliderTrack);
        if (!track) return;

        switch (e.key) {
            case 'ArrowLeft':
                e.preventDefault();
                scrollSlider(gallery, track, -1);
                break;
            case 'ArrowRight':
                e.preventDefault();
                scrollSlider(gallery, track, 1);
                break;
            case 'Home':
                e.preventDefault();
                track.scrollTo({ left: 0, behavior: getScrollBehavior() });
                updateSliderDots(gallery, 0);
                break;
            case 'End':
                e.preventDefault();
                track.scrollTo({ left: track.scrollWidth, behavior: getScrollBehavior() });
                updateSliderDots(gallery, track.children.length - 1);
                break;
        }
    }

    /* ======================================================================
       7. Slider Navigation
       ====================================================================== */

    function initSlider(gallery) {
        if (gallery.dataset.wowgalleryLayout !== 'slider') return;

        const track = gallery.querySelector(SELECTORS.sliderTrack);
        if (!track) return;

        // Previous button
        const prevBtn = gallery.querySelector(SELECTORS.sliderPrev);
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                scrollSlider(gallery, track, -1);
            });
        }

        // Next button
        const nextBtn = gallery.querySelector(SELECTORS.sliderNext);
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                scrollSlider(gallery, track, 1);
            });
        }

        // Dot navigation
        const dots = gallery.querySelectorAll(SELECTORS.sliderDot);
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                const index = parseInt(dot.dataset.wowgallerySliderDot, 10);
                scrollToSlide(gallery, track, index);
            });
        });

        // Update dots on scroll
        track.addEventListener('scroll', debounce(function () {
            const items = track.querySelectorAll(SELECTORS.item);
            if (items.length === 0) return;

            const trackRect = track.getBoundingClientRect();
            const trackCenter = trackRect.left + trackRect.width / 2;
            let closestIndex = 0;
            let closestDist = Infinity;

            items.forEach(function (item, i) {
                const rect = item.getBoundingClientRect();
                const itemCenter = rect.left + rect.width / 2;
                const dist = Math.abs(itemCenter - trackCenter);

                if (dist < closestDist) {
                    closestDist = dist;
                    closestIndex = i;
                }
            });

            updateSliderDots(gallery, closestIndex);
        }, 100), { passive: true });
    }

    function scrollSlider(gallery, track, direction) {
        const items = track.querySelectorAll(SELECTORS.item);
        if (items.length === 0) return;

        // Find the currently centred item
        const trackRect = track.getBoundingClientRect();
        const trackCenter = trackRect.left + trackRect.width / 2;
        let currentIndex = 0;
        let closestDist = Infinity;

        items.forEach(function (item, i) {
            const rect = item.getBoundingClientRect();
            const itemCenter = rect.left + rect.width / 2;
            const dist = Math.abs(itemCenter - trackCenter);

            if (dist < closestDist) {
                closestDist = dist;
                currentIndex = i;
            }
        });

        const nextIndex = Math.max(0, Math.min(items.length - 1, currentIndex + direction));
        scrollToSlide(gallery, track, nextIndex);
    }

    function scrollToSlide(gallery, track, index) {
        const items = track.querySelectorAll(SELECTORS.item);
        if (index < 0 || index >= items.length) return;

        const item = items[index];
        const trackRect = track.getBoundingClientRect();
        const itemRect = item.getBoundingClientRect();

        const scrollLeft = track.scrollLeft + (itemRect.left - trackRect.left) - (trackRect.width / 2) + (itemRect.width / 2);
        track.scrollTo({ left: scrollLeft, behavior: getScrollBehavior() });

        updateSliderDots(gallery, index);
    }

    function updateSliderDots(gallery, activeIndex) {
        const dots = gallery.querySelectorAll(SELECTORS.sliderDot);
        dots.forEach(function (dot, i) {
            const isActive = i === activeIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
    }

    /* ======================================================================
       8. Initialisation
       ====================================================================== */

    function initGallery(gallery) {
        const layout = gallery.dataset.wowgalleryLayout;

        // Layout-specific init
        if (layout === 'slider') {
            initSlider(gallery);
        }

        // Common features
        initLazyLoading(gallery);
        initLoadMore(gallery);
        initLightbox(gallery);
        initKeyboard(gallery);

        // Mark as initialised
        gallery.dataset.wowgalleryInit = '1';
    }

    function initAll() {
        const galleries = document.querySelectorAll(SELECTORS.gallery + ':not([data-wowgallery-init="1"])');
        galleries.forEach(initGallery);
    }

    // DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Re-init for dynamically added galleries (e.g. AJAX content)
    if ('MutationObserver' in window) {
        const bodyObserver = new MutationObserver(debounce(function () {
            const uninitialised = document.querySelectorAll(SELECTORS.gallery + ':not([data-wowgallery-init="1"])');
            if (uninitialised.length > 0) {
                uninitialised.forEach(initGallery);
            }
        }, 300));

        if (document.body) {
            bodyObserver.observe(document.body, { childList: true, subtree: true });
        } else {
            document.addEventListener('DOMContentLoaded', function () {
                bodyObserver.observe(document.body, { childList: true, subtree: true });
            });
        }
    }

    // Expose public API
    window.WowGallery = {
        init: initAll,
        initGallery: initGallery,
    };

})();

// Simple polling for generating placeholders
document.addEventListener('DOMContentLoaded', () => {
    const pendingImages = document.querySelectorAll('img[src*="generating_placeholder.png"]');
    if (pendingImages.length > 0) {
        setTimeout(() => {
            window.location.reload();
        }, 5000);
    }
});
