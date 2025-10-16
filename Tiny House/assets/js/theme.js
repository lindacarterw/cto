'use strict';

(function () {
    const body = document.body;
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');
    const storedTheme = localStorage.getItem('tiny-house-theme');

    function handlePrefersChange(event) {
        setTheme(event.matches ? 'dark' : 'light');
    }
    const toggle = document.querySelector('.theme-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    const menuToggle = document.querySelector('.menu-toggle');
    const progressIndicator = document.querySelector('.progress-bar__indicator');
    const backToTop = document.querySelector('.back-to-top');

    function setTheme(mode) {
        body.dataset.theme = mode;
        localStorage.setItem('tiny-house-theme', mode);
        if (toggle) {
            toggle.setAttribute('aria-pressed', mode === 'light');
        }
    }

    function initTheme() {
        const defaultTheme = storedTheme || (prefersDark.matches ? 'dark' : 'light');
        setTheme(defaultTheme);
    }

    function toggleTheme() {
        const nextTheme = body.dataset.theme === 'dark' ? 'light' : 'dark';
        setTheme(nextTheme);
    }

    function trapFocus(container, state) {
        if (!container) return;
        const focusable = container.querySelectorAll('a[href], button:not([disabled]), input, textarea, select, [tabindex]');
        if (!focusable.length) return;
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        function handleFocus(event) {
            if (event.key !== 'Tab') return;
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            }
            if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }

        if (state) {
            container.addEventListener('keydown', handleFocus);
        } else {
            container.removeEventListener('keydown', handleFocus);
        }
    }

    function toggleMenu() {
        const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', !expanded);
        mobileMenu.dataset.open = (!expanded).toString();
        if (!expanded) {
            mobileMenu.querySelector('input, a, button')?.focus();
        } else {
            menuToggle.focus();
        }
        trapFocus(mobileMenu, !expanded);
    }

    function updateProgress() {
        if (!progressIndicator) return;
        const scrollTop = window.scrollY;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(scrollTop / docHeight, 1) : 0;
        progressIndicator.style.width = `${progress * 100}%`;
    }

    function handleScroll() {
        const scrolled = window.scrollY > 40;
        body.dataset.scrolled = scrolled.toString();
        if (backToTop) {
            backToTop.dataset.visible = (window.scrollY > 320).toString();
        }
        updateProgress();
    }

    function scrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, { threshold: 0.2 });
        document.querySelectorAll('[data-animate]').forEach((node) => observer.observe(node));
    }

    function initCounters() {
        const counters = document.querySelectorAll('[data-component="counter"] .stat');
        if (!counters.length) return;
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const number = el.querySelector('.stat__number');
                const target = parseInt(el.dataset.target, 10) || 0;
                let current = 0;
                const step = Math.ceil(target / 120);
                const update = () => {
                    current += step;
                    if (current >= target) {
                        number.textContent = target.toString();
                        return;
                    }
                    number.textContent = current.toString();
                    requestAnimationFrame(update);
                };
                update();
                obs.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach((counter) => observer.observe(counter));
    }

    function initAccordion() {
        document.querySelectorAll('[data-component="accordion"] .accordion__item').forEach((item) => {
            const trigger = item.querySelector('.accordion__button');
            trigger?.addEventListener('click', () => {
                const expanded = item.dataset.open === 'true';
                item.dataset.open = (!expanded).toString();
                trigger.setAttribute('aria-expanded', (!expanded).toString());
            });
        });
    }

    function initFaqSearch() {
        const input = document.querySelector('[data-component="faq-search"]');
        if (!input) return;
        input.addEventListener('input', () => {
            const query = input.value.toLowerCase();
            document.querySelectorAll('[data-component="accordion"] .accordion__item').forEach((item) => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    function initTOCHighlight() {
        const headings = document.querySelectorAll('article h2[id], article h3[id]');
        const links = document.querySelectorAll('#article-toc a');
        if (!headings.length || !links.length) return;
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.intersectionRatio > 0.25) {
                    links.forEach((link) => link.classList.toggle('is-active', link.hash === `#${entry.target.id}`));
                }
            });
        }, { threshold: 0.25 });
        headings.forEach((heading) => observer.observe(heading));
    }

    function initLightbox() {
        const gallery = document.querySelector('.gallery');
        if (!gallery) return;
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        const image = document.createElement('img');
        lightbox.appendChild(image);
        lightbox.addEventListener('click', () => {
            lightbox.style.display = 'none';
        });
        document.body.appendChild(lightbox);
        gallery.querySelectorAll('img').forEach((img) => {
            img.addEventListener('click', () => {
                image.src = img.src;
                lightbox.style.display = 'flex';
            });
        });
    }

    function initBackToTop() {
        if (!backToTop) return;
        backToTop.addEventListener('click', (event) => {
            event.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    async function fetchPosts(page = 1) {
        const url = new URL(window.location.origin + '/wp-json/wp/v2/posts');
        url.searchParams.set('page', page.toString());
        url.searchParams.set('_embed', '1');
        url.searchParams.set('per_page', '6');
        const response = await fetch(url.toString());
        if (!response.ok) throw new Error('Failed to load posts');
        return response.json();
    }

    function postTemplate(post) {
        const categories = (post._embedded?.['wp:term']?.[0] || []).map((term) => term.slug).join(' ');
        const image = post._embedded?.['wp:featuredmedia']?.[0]?.media_details?.sizes?.['medium_large']?.source_url || '';
        return `
        <div class="filter-item ${categories}">
            <article class="card" data-animate="fade-up">
                ${image ? `<img src="${image}" alt="${post.title.rendered}" loading="lazy" />` : ''}
                <h2 class="card__title"><a href="${post.link}">${post.title.rendered}</a></h2>
                <p class="card__excerpt">${post.excerpt.rendered.replace(/<[^>]+>/g, '').trim()}</p>
                <footer class="card__footer"><a class="button button--secondary" href="${post.link}">${tinyHouseData.labels?.readMore || 'Read more'}</a></footer>
            </article>
        </div>`;
    }

    function initLoadMore() {
        const button = document.querySelector('[data-component="load-more"]');
        const container = document.querySelector('[data-component="infinite-scroll"]');
        if (!button || !container) return;
        let isLoading = false;
        button.addEventListener('click', async () => {
            if (isLoading) return;
            isLoading = true;
            const currentPage = parseInt(button.dataset.page || '1', 10) + 1;
            button.textContent = tinyHouseData.labels?.loading || 'Loading…';
            try {
                const posts = await fetchPosts(currentPage);
                if (!posts.length) {
                    button.setAttribute('disabled', 'disabled');
                    button.textContent = 'End of stories';
                    return;
                }
                const markup = posts.map(postTemplate).join('');
                container.insertAdjacentHTML('beforeend', markup);
                button.dataset.page = currentPage.toString();
                button.textContent = 'Load more';
            } catch (error) {
                console.error(error);
                button.textContent = 'Try again';
            } finally {
                isLoading = false;
            }
        });
    }

    function initFilters() {
        const buttons = document.querySelectorAll('[data-component="filters"] button');
        const items = document.querySelectorAll('.filter-item');
        if (!buttons.length || !items.length) return;
        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                buttons.forEach((btn) => btn.classList.remove('is-active'));
                button.classList.add('is-active');
                const filter = button.dataset.filter;
                items.forEach((item) => {
                    if (!filter || filter === 'all') {
                        item.style.display = '';
                    } else {
                        item.style.display = item.classList.contains(filter) ? '' : 'none';
                    }
                });
            });
        });
    }

    function initAutocomplete() {
        const input = document.querySelector('[data-component="search-autocomplete"]');
        const results = document.querySelector('.search-autocomplete__results');
        if (!input || !results) return;
        let controller;
        input.addEventListener('input', async () => {
            const query = input.value.trim();
            if (!query) {
                results.innerHTML = '';
                return;
            }
            if (controller) controller.abort();
            controller = new AbortController();
            results.textContent = tinyHouseData.labels?.loading || 'Loading…';
            try {
                const response = await fetch(`${tinyHouseData.restUrl}?q=${encodeURIComponent(query)}`, {
                    headers: { 'X-WP-Nonce': tinyHouseData.nonce },
                    signal: controller.signal,
                });
                if (!response.ok) throw new Error('Request failed');
                const data = await response.json();
                results.innerHTML = data
                    .map((item) => `
                        <article class="card">
                            <h3><a href="${item.url}">${item.title}</a></h3>
                            <p>${item.excerpt}</p>
                        </article>`)
                    .join('');
                if (!data.length) results.textContent = 'No matches yet.';
            } catch (error) {
                if (error.name === 'AbortError') return;
                results.textContent = 'Could not fetch suggestions.';
            }
        });
    }

    function registerServiceWorker() {
        if (!('serviceWorker' in navigator) || !tinyHouseData?.serviceWorker) return;
        navigator.serviceWorker.register(tinyHouseData.serviceWorker).catch((error) => {
            console.warn('Service worker registration failed', error);
        });
    }

    function handleNewsletterForms() {
        document.querySelectorAll('[data-component="newsletter"]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                const feedback = form.querySelector('.form-feedback');
                if (feedback) {
                    feedback.hidden = false;
                    feedback.textContent = 'Thanks for subscribing!';
                }
                form.reset();
            });
        });
    }

    function handleContactForm() {
        document.querySelectorAll('[data-component="contact"]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                const feedback = form.querySelector('.form-feedback');
                if (feedback) {
                    feedback.hidden = false;
                    feedback.textContent = 'Message sent! We will respond within 24 hours.';
                }
                form.reset();
            });
        });
    }

    function initArchiveSelects() {
        document.querySelectorAll('.archive-filter__select').forEach((select) => {
            select.addEventListener('change', (event) => {
                const { value } = event.target;
                if (!value || value === '-1') return;
                const url = new URL(window.location.href);
                url.searchParams.set('cat', value);
                window.location.href = url.toString();
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initTheme();
        if (prefersDark?.addEventListener) {
            prefersDark.addEventListener('change', handlePrefersChange);
        } else if (prefersDark?.addListener) {
            prefersDark.addListener(handlePrefersChange);
        }
        toggle?.addEventListener('click', toggleTheme);
        menuToggle?.addEventListener('click', toggleMenu);
        mobileMenu?.addEventListener('click', (event) => {
            if (event.target === mobileMenu) toggleMenu();
        });
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();
        scrollAnimations();
        initCounters();
        initAccordion();
        initFaqSearch();
        initTOCHighlight();
        initLightbox();
        initBackToTop();
        initLoadMore();
        initFilters();
        initAutocomplete();
        handleNewsletterForms();
        handleContactForm();
        initArchiveSelects();
        registerServiceWorker();
    });
})();
