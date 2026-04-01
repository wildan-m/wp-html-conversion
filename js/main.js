/**
 * Tavola Theme — Front-end JavaScript
 *
 * Handles:
 *  - Mobile navigation toggle (hamburger menu)
 *  - Parallax scroll effect on the hero / divider sections
 *  - Menu category filtering (client-side, no AJAX)
 *  - Testimonials carousel
 *  - Reservation form AJAX submission
 *  - Newsletter form AJAX submission
 *  - Sticky header on scroll
 *
 * No external dependencies — vanilla ES6.
 *
 * @package Tavola
 */

(function () {
    'use strict';

    /* ==================================================================
       Utility: safe element selector
       ================================================================== */
    const $ = (sel, ctx = document) => ctx.querySelector(sel);
    const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

    /* ==================================================================
       Mobile Navigation Toggle
       ================================================================== */
    function initMobileNav() {
        const toggle = $('#menu-toggle');
        const nav = $('#site-nav');
        const header = $('#site-header');

        if (!toggle || !nav) return;

        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            nav.classList.toggle('site-nav--open');
            header.classList.toggle('site-header--nav-open');
            document.body.classList.toggle('nav-open');
        });

        /* Close mobile nav when a link is clicked */
        $$('.site-nav__list a', nav).forEach(link => {
            link.addEventListener('click', () => {
                toggle.setAttribute('aria-expanded', 'false');
                nav.classList.remove('site-nav--open');
                header.classList.remove('site-header--nav-open');
                document.body.classList.remove('nav-open');
            });
        });
    }

    /* ==================================================================
       Sticky Header
       ================================================================== */
    function initStickyHeader() {
        const header = $('#site-header');
        if (!header) return;

        let lastScrollY = 0;
        const threshold = 80;

        window.addEventListener('scroll', () => {
            const currentY = window.scrollY;

            if (currentY > threshold) {
                header.classList.add('site-header--scrolled');
            } else {
                header.classList.remove('site-header--scrolled');
            }

            /* Hide header on scroll down, show on scroll up */
            if (currentY > lastScrollY && currentY > 300) {
                header.classList.add('site-header--hidden');
            } else {
                header.classList.remove('site-header--hidden');
            }

            lastScrollY = currentY;
        }, { passive: true });
    }

    /* ==================================================================
       Parallax Scroll
       ================================================================== */
    function initParallax() {
        const elements = $$('[data-parallax]');
        if (!elements.length) return;

        function update() {
            const scrollY = window.scrollY;
            elements.forEach(el => {
                const rect = el.getBoundingClientRect();
                const inView = rect.bottom > 0 && rect.top < window.innerHeight;
                if (inView) {
                    const offset = (scrollY - el.offsetTop) * 0.4;
                    el.style.backgroundPositionY = `${offset}px`;
                }
            });
        }

        window.addEventListener('scroll', update, { passive: true });
        update();
    }

    /* ==================================================================
       Menu Category Filter
       ================================================================== */
    function initMenuFilter() {
        const filterContainer = $('#menu-filters');
        const grid = $('#menu-grid');

        if (!filterContainer || !grid) return;

        const buttons = $$('.menu-filters__btn', filterContainer);
        const cards = $$('.menu-item-card', grid);

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                /* Update active button */
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                /* Show / hide cards with a fade transition */
                cards.forEach(card => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    if (match) {
                        card.style.display = '';
                        requestAnimationFrame(() => {
                            card.classList.remove('card--hidden');
                        });
                    } else {
                        card.classList.add('card--hidden');
                        /* Wait for the CSS transition before hiding */
                        setTimeout(() => {
                            if (card.classList.contains('card--hidden')) {
                                card.style.display = 'none';
                            }
                        }, 300);
                    }
                });
            });
        });
    }

    /* ==================================================================
       Testimonials Carousel
       ================================================================== */
    function initCarousel() {
        const carousel = $('#testimonials-carousel');
        if (!carousel) return;

        const track = $('.testimonials-carousel__track', carousel);
        const slides = $$('.testimonial-card', track);
        const dotsContainer = $('#carousel-dots');
        const prevBtn = $('[data-carousel="prev"]', carousel);
        const nextBtn = $('[data-carousel="next"]', carousel);

        if (!slides.length) return;

        let currentIndex = 0;
        let autoplayTimer;

        /* Build dot indicators */
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = 'testimonials-carousel__dot' + (i === 0 ? ' active' : '');
            dot.setAttribute('aria-label', `Go to testimonial ${i + 1}`);
            dot.addEventListener('click', () => goTo(i));
            dotsContainer.appendChild(dot);
        });

        const dots = $$('.testimonials-carousel__dot', dotsContainer);

        function goTo(index) {
            currentIndex = ((index % slides.length) + slides.length) % slides.length;
            track.style.transform = `translateX(-${currentIndex * 100}%)`;

            dots.forEach((d, i) => d.classList.toggle('active', i === currentIndex));
            resetAutoplay();
        }

        function next() {
            goTo(currentIndex + 1);
        }

        function prev() {
            goTo(currentIndex - 1);
        }

        function resetAutoplay() {
            clearInterval(autoplayTimer);
            autoplayTimer = setInterval(next, 6000);
        }

        if (prevBtn) prevBtn.addEventListener('click', prev);
        if (nextBtn) nextBtn.addEventListener('click', next);

        /* Swipe support for touch devices */
        let touchStartX = 0;
        track.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        track.addEventListener('touchend', e => {
            const diff = touchStartX - e.changedTouches[0].screenX;
            if (Math.abs(diff) > 50) {
                diff > 0 ? next() : prev();
            }
        }, { passive: true });

        resetAutoplay();
    }

    /* ==================================================================
       Reservation Form — AJAX submission
       ================================================================== */
    function initReservationForm() {
        const form = $('#reservation-form');
        if (!form) return;

        const statusEl = $('#reservation-status');
        const submitBtn = $('#reservation-submit');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            /* Client-side validation */
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            /* Disable button during submission */
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            statusEl.className = 'form-status';
            statusEl.textContent = '';

            const formData = new FormData(form);
            formData.append('action', 'tavola_reservation');
            formData.append('nonce', window.tavolaData?.nonce || '');

            try {
                const response = await fetch(window.tavolaData?.ajaxUrl || '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    body: formData,
                });

                const result = await response.json();

                if (result.success) {
                    statusEl.className = 'form-status form-status--success';
                    statusEl.textContent = result.data.message;
                    form.reset();
                } else {
                    statusEl.className = 'form-status form-status--error';
                    statusEl.textContent = result.data?.message || 'Something went wrong. Please try again.';
                }
            } catch (err) {
                statusEl.className = 'form-status form-status--error';
                statusEl.textContent = 'Network error. Please check your connection and try again.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Request Reservation';
            }
        });
    }

    /* ==================================================================
       Newsletter Form — lightweight AJAX stub
       ================================================================== */
    function initNewsletter() {
        const form = $('#newsletter-form');
        if (!form) return;

        const statusEl = $('#newsletter-status');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = $('input[type="email"]', form)?.value;
            if (!email) return;

            statusEl.className = 'form-status';
            statusEl.textContent = '';

            try {
                /*
                 * In production this would POST to a Mailchimp, ConvertKit,
                 * or CRM endpoint. The integration follows the same pattern
                 * as the reservation webhook in inc/crm-integration.php.
                 */
                const formData = new FormData();
                formData.append('action', 'tavola_newsletter');
                formData.append('email', email);

                const response = await fetch(window.tavolaData?.ajaxUrl || '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    body: formData,
                });

                if (response.ok) {
                    statusEl.className = 'form-status form-status--success';
                    statusEl.textContent = 'Thank you! You\'ve been added to our list.';
                    form.reset();
                } else {
                    throw new Error('Server error');
                }
            } catch {
                statusEl.className = 'form-status form-status--error';
                statusEl.textContent = 'Could not subscribe. Please try again later.';
            }
        });
    }

    /* ==================================================================
       Smooth Scroll for Anchor Links
       ================================================================== */
    function initSmoothScroll() {
        $$('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const targetId = link.getAttribute('href');
                if (targetId === '#') return;

                const target = $(targetId);
                if (!target) return;

                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    }

    /* ==================================================================
       Initialize all modules on DOMContentLoaded
       ================================================================== */
    document.addEventListener('DOMContentLoaded', () => {
        initMobileNav();
        initStickyHeader();
        initParallax();
        initMenuFilter();
        initCarousel();
        initReservationForm();
        initNewsletter();
        initSmoothScroll();
    });

})();
