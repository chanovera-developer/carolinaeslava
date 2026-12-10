document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('atmeetly');

    if (!container || document.querySelector('script[src="https://atmeetly.com/widget.js"]')) {
        return;
    }

    const script = document.createElement('script');
    script.src = 'https://atmeetly.com/widget.js';
    script.dataset.user = 'chanovera';
    script.dataset.baseUrl = 'https://atmeetly.com';
    script.dataset.containerId = container.id;
    script.async = true;
    script.addEventListener('error', () => {
        console.error('Unable to load the Atmeetly widget.');
    });

    document.body.appendChild(script);
});

document.addEventListener('DOMContentLoaded', () => {
    const numbers = document.querySelector('[data-stat-cube]');

    if (!numbers) {
        return;
    }

    const scene = numbers.querySelector('.stats-cube-scene');
    const cube = numbers.querySelector('.stats-cube');
    const faces = cube?.querySelectorAll('[data-cube-face]');
    const isEnglish = document.querySelector('main[data-language]')?.dataset.language === 'en';

    if (!scene || !cube || faces.length !== 6) {
        return;
    }

    let rotationX = 0;
    let rotationY = -18;
    let drag = null;
    let resumeTimer = null;

    const normalizeAngle = (angle) => ((angle + 180) % 360 + 360) % 360 - 180;
    const renderRotation = () => {
        cube.style.transform = `rotateX(${rotationX}deg) rotateY(${rotationY}deg)`;
    };
    const pauseAutoRotation = () => {
        numbers.classList.add('is-auto-paused');
        window.clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(() => {
            numbers.classList.remove('is-auto-paused');
            resumeTimer = null;
        }, 1400);
    };

    scene.tabIndex = 0;
    scene.setAttribute('role', 'group');
    scene.setAttribute(
        'aria-label',
        isEnglish
            ? 'Interactive six-sided data cube. Use the arrow keys to rotate it.'
            : 'Cubo interactivo con seis datos. Usa las flechas del teclado para girarlo.'
    );
    renderRotation();
    numbers.classList.add('is-cube');

    scene.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }

        window.clearTimeout(resumeTimer);
        resumeTimer = null;
        numbers.classList.remove('is-auto-paused');
        drag = {
            pointerId: event.pointerId,
            startX: event.clientX,
            startY: event.clientY,
            rotationX,
            rotationY,
        };
        numbers.classList.add('is-dragging');
        scene.setPointerCapture(event.pointerId);
    });

    scene.addEventListener('pointermove', (event) => {
        if (!drag || event.pointerId !== drag.pointerId) {
            return;
        }

        rotationY = normalizeAngle(drag.rotationY + (event.clientX - drag.startX) * .7);
        rotationX = normalizeAngle(drag.rotationX - (event.clientY - drag.startY) * .7);
        renderRotation();
    });

    const stopDragging = (event) => {
        if (!drag || event.pointerId !== drag.pointerId) {
            return;
        }

        drag = null;
        numbers.classList.remove('is-dragging');
        pauseAutoRotation();
    };

    scene.addEventListener('pointerup', stopDragging);
    scene.addEventListener('pointercancel', stopDragging);
    scene.addEventListener('lostpointercapture', stopDragging);

    scene.addEventListener('keydown', (event) => {
        const step = 15;

        switch (event.key) {
            case 'ArrowLeft':
                rotationY -= step;
                break;
            case 'ArrowRight':
                rotationY += step;
                break;
            case 'ArrowUp':
                rotationX += step;
                break;
            case 'ArrowDown':
                rotationX -= step;
                break;
            case 'Home':
                rotationX = 0;
                rotationY = -18;
                break;
            default:
                return;
        }

        event.preventDefault();
        rotationX = normalizeAngle(rotationX);
        rotationY = normalizeAngle(rotationY);
        renderRotation();
        pauseAutoRotation();
    });
});

document.addEventListener('DOMContentLoaded', () => {
    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
        || !('IntersectionObserver' in window)
    ) {
        return;
    }

    const selectors = [
        '#main-header .site-brand',
        '#main-header .main-navigation li',
        '#main-header .header-actions > *',
        '#main-header .stories-custom-searchform',
        '#hero .presentation > .block-title',
        '#hero .presentation > .subtitle',
        '#hero .buttons > a',
        '#hero .picture-wrapper',
        '#biography .info > *',
        '#biography .numbers',
        '#services .title-wrapper > *',
        '#services .card',
        '#testimonies .title-wrapper > *',
        '#testimonies .testimonial-card',
        '#blog .content > header > *',
        '#blog .content > div > .post',
        '#blog .content > div > .tags',
        '#blog .content > div > .blog-all-posts',
        '#blog .youtube-player',
        '#blog .youtube-video-list > li',
        '#blog .youtube-pagination > *',
        '#blog .youtube-feed-message',
        '#contact .content',
        '#cta .content > div:first-child > *',
        '#cta .ce-contact__details > *',
        '#main-footer .middle-footer .about > :not(.social)',
        '#main-footer .social li',
        '#main-footer .other-links .group-links > .title-section',
        '#main-footer .other-links .group-links nav li',
    ];
    const elements = new Set();

    selectors.forEach((selector) => {
        document.querySelectorAll(selector).forEach((element, index) => {
            if (elements.has(element)) {
                return;
            }

            elements.add(element);
            element.style.setProperty('--ce-entry-delay', `${Math.min(index, 4) * 55}ms`);
        });
    });

    if (!elements.size) {
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-entry-visible');
            currentObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -32px 0px',
    });

    elements.forEach((element) => {
        element.classList.add('ce-entry-reveal');
        observer.observe(element);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const lightbox = document.getElementById('front-page-lightbox');
    if (!lightbox) return;

    document.body.appendChild(lightbox);

    const title = document.getElementById('front-page-lightbox-title');
    const body = lightbox.querySelector('.front-page-lightbox-body');
    const closeButton = lightbox.querySelector('.front-page-lightbox-close');
    const panes = Array.from(lightbox.querySelectorAll('.front-page-lightbox-pane'));
    let previousActiveElement = null;
    let savedScrollY = 0;
    let previousBodyTop = '';
    let previousBodyPaddingRight = '';

    function openLightbox(paneId, trigger) {
        const activePane = panes.find(function (pane) {
            return pane.dataset.pane === paneId;
        });

        if (!activePane || lightbox.classList.contains('active')) return;

        previousActiveElement = trigger || document.activeElement;
        savedScrollY = window.scrollY || window.pageYOffset || 0;
        previousBodyTop = document.body.style.top;
        previousBodyPaddingRight = document.body.style.paddingRight;

        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        if (scrollbarWidth > 0) {
            document.body.style.paddingRight = scrollbarWidth + 'px';
        }

        document.body.style.top = '-' + savedScrollY + 'px';
        document.documentElement.classList.add('front-page-lightbox-open');
        document.body.classList.add('front-page-lightbox-open');

        panes.forEach(function (pane) {
            pane.hidden = pane !== activePane;
        });
        title.textContent = activePane.dataset.title || '';
        lightbox.classList.add('active');
        lightbox.setAttribute('aria-hidden', 'false');
        body.scrollTop = 0;
        closeButton.focus();
    }

    function closeLightbox() {
        if (!lightbox.classList.contains('active')) return;

        lightbox.classList.remove('active');
        lightbox.setAttribute('aria-hidden', 'true');
        document.documentElement.classList.remove('front-page-lightbox-open');
        document.body.classList.remove('front-page-lightbox-open');
        document.body.style.top = previousBodyTop;
        document.body.style.paddingRight = previousBodyPaddingRight;
        window.scrollTo(0, savedScrollY);

        if (previousActiveElement && typeof previousActiveElement.focus === 'function') {
            previousActiveElement.focus();
        }
    }

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-open-lightbox]');
        if (trigger) {
            const paneId = trigger.getAttribute('data-open-lightbox');
            if (panes.some(function (pane) { return pane.dataset.pane === paneId; })) {
                event.preventDefault();
                openLightbox(paneId, trigger);
            }
            return;
        }

        if (event.target.closest('[data-close-lightbox]')) {
            event.preventDefault();
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (!lightbox.classList.contains('active')) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeLightbox();
            return;
        }

        if (event.key !== 'Tab') return;

        const focusableElements = Array.from(lightbox.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter(function (element) {
            return !element.hidden;
        });
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (!firstElement || !lastElement) {
            event.preventDefault();
        } else if (event.shiftKey && document.activeElement === firstElement) {
            event.preventDefault();
            lastElement.focus();
        } else if (!event.shiftKey && document.activeElement === lastElement) {
            event.preventDefault();
            firstElement.focus();
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const browser = document.querySelector('[data-youtube-video-browser]');

    if (!browser) {
        return;
    }

    const player = browser.querySelector('.youtube-player');
    const videoList = browser.querySelector('.youtube-video-list');
    const pagination = browser.querySelector('.youtube-pagination');
    const status = browser.querySelector('.youtube-ajax-status');
    const isEnglish = document.querySelector('main[data-language]')?.dataset.language === 'en';
    const ajaxConfig = {
        ajaxUrl: browser.dataset.ajaxUrl,
        nonce: browser.dataset.ajaxNonce,
        pageId: browser.dataset.pageId,
    };
    const titleTranslations = JSON.parse(browser.dataset.titleTranslations || '{}');

    if (!player || !videoList || !pagination || !status) {
        return;
    }

    let activeRequest = null;
    const translateError = (message) => {
        if (!isEnglish) {
            return message;
        }

        const translations = {
            'La página o el canal de videos no está disponible.': 'The page or video channel is unavailable.',
            'La solicitud de videos expiró. Recarga la página e inténtalo de nuevo.': 'The video request expired. Reload the page and try again.',
            'No se pudieron cargar los videos. Inténtalo de nuevo.': 'Unable to load videos. Please try again.',
        };

        return translations[message] || message;
    };

    const isModifiedClick = (event) => (
        event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
    );

    const getLocalizedTitle = (video) => {
        const translation = titleTranslations[video.id];
        return typeof translation === 'string' && translation.trim() ? translation : video.title;
    };

    const getPageUrl = (page, videoId = '') => {
        const url = new URL(window.location.href);

        url.searchParams.delete('youtube_page');
        url.searchParams.delete('youtube_video');

        if (page > 1) {
            url.searchParams.set('youtube_page', String(page));
        }

        if (videoId) {
            url.searchParams.set('youtube_video', videoId);
        }

        url.hash = 'youtube-videos';
        return url.href;
    };

    const showPoster = (video) => {
        const poster = document.createElement('a');
        poster.className = 'youtube-player-poster is-entering';
        poster.href = video.url;
        poster.target = '_blank';
        poster.rel = 'noopener noreferrer';
        poster.dataset.videoId = video.id;
        poster.dataset.videoTitle = video.title;
        poster.dataset.videoThumbnail = video.thumbnail;
        poster.setAttribute('aria-label', `${isEnglish ? 'Play video: ' : 'Reproducir video: '}${video.title}`);

        const image = document.createElement('img');
        image.src = video.thumbnail;
        image.alt = '';
        image.width = 480;
        image.height = 360;
        image.decoding = 'async';

        const playIcon = document.createElement('span');
        playIcon.className = 'youtube-play-icon';
        playIcon.setAttribute('aria-hidden', 'true');

        poster.append(image, playIcon);
        player.replaceChildren(poster);
    };

    const renderPage = (data) => {
        browser.dataset.currentPage = String(data.page);

        if (!data.videos.length) {
            player.replaceChildren();
            videoList.replaceChildren();
            pagination.replaceChildren();
            pagination.hidden = true;
            status.classList.remove('error');
            status.textContent = isEnglish ? 'No videos are available right now.' : 'No hay videos disponibles en este momento.';
            status.hidden = false;
            return;
        }

        const selectedVideo = data.videos.find((video) => video.id === data.selectedVideoId) || data.videos[0];

        showPoster({
            id: selectedVideo.id,
            title: getLocalizedTitle(selectedVideo),
            url: `https://www.youtube.com/watch?v=${encodeURIComponent(selectedVideo.id)}`,
            thumbnail: selectedVideo.thumbnail,
        });

        const videoItems = data.videos.map((video, index) => {
            const isSelected = video.id === selectedVideo.id;
            const title = getLocalizedTitle(video);
            const item = document.createElement('li');
            item.className = `youtube-video is-entering${isSelected ? ' selected' : ''}`;
            item.style.setProperty('--youtube-entry-delay', `${index * 45}ms`);

            const link = document.createElement('a');
            link.className = 'youtube-video-select';
            link.href = getPageUrl(data.page, video.id);
            link.dataset.videoId = video.id;
            link.dataset.videoTitle = title;
            link.dataset.videoUrl = `https://www.youtube.com/watch?v=${encodeURIComponent(video.id)}`;
            link.dataset.videoThumbnail = video.thumbnail;
            link.textContent = title;

            if (isSelected) {
                link.setAttribute('aria-current', 'true');
            }

            item.append(link);
            return item;
        });

        videoList.replaceChildren(...videoItems);
        pagination.replaceChildren();
        pagination.hidden = data.totalPages <= 1;

        for (let page = 1; page <= data.totalPages; page += 1) {
            if (page === data.page) {
                const currentPage = document.createElement('span');
                currentPage.className = 'youtube-page current';
                currentPage.setAttribute('aria-current', 'page');
                currentPage.tabIndex = -1;
                currentPage.textContent = String(page);
                pagination.append(currentPage);
                continue;
            }

            const pageLink = document.createElement('a');
            pageLink.className = 'youtube-page';
            pageLink.href = getPageUrl(page);
            pageLink.setAttribute('aria-label', isEnglish ? `Go to video page ${page}` : `Ir a la página ${page} de videos`);
            pageLink.textContent = String(page);
            pagination.append(pageLink);
        }

        status.classList.remove('error');
        status.textContent = '';
        status.hidden = true;
    };

    const loadPage = async (page, { updateHistory = true, videoId = '' } = {}) => {
        if (!ajaxConfig?.ajaxUrl || !ajaxConfig?.nonce) {
            return;
        }

        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;

        browser.setAttribute('aria-busy', 'true');
        status.classList.remove('error');
        status.textContent = '';
        status.hidden = true;

        const body = new URLSearchParams({
            action: 'carolinaeslava_youtube_page',
            nonce: ajaxConfig.nonce,
            page_id: ajaxConfig.pageId,
            page: String(page),
            video_id: videoId,
        });

        try {
            const response = await fetch(ajaxConfig.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                },
                body,
                signal: request.signal,
            });
            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(translateError(result.data?.message || 'No se pudieron cargar los videos. Inténtalo de nuevo.'));
            }

            renderPage(result.data);

            if (updateHistory) {
                const url = getPageUrl(result.data.page, result.data.selectedVideoId);
                window.history.pushState({ youtubePage: result.data.page }, '', url);
                pagination.querySelector('.youtube-page.current')?.focus({ preventScroll: true });
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('No se pudo actualizar la paginación de YouTube:', error);
            status.classList.add('error');
            status.textContent = translateError(error.message || 'No se pudieron cargar los videos. Inténtalo de nuevo.');
            status.hidden = false;
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                browser.removeAttribute('aria-busy');
            }
        }
    };

    browser.addEventListener('click', (event) => {
        const titleLink = event.target.closest('.youtube-video-select');

        if (titleLink && browser.contains(titleLink)) {
            if (isModifiedClick(event)) {
                return;
            }

            event.preventDefault();
            activeRequest?.abort();
            activeRequest = null;
            browser.removeAttribute('aria-busy');
            status.hidden = true;

            showPoster({
                id: titleLink.dataset.videoId,
                title: titleLink.dataset.videoTitle,
                url: titleLink.dataset.videoUrl,
                thumbnail: titleLink.dataset.videoThumbnail,
            });

            browser.querySelectorAll('.youtube-video').forEach((item) => {
                const isSelected = item.contains(titleLink);
                const selectedLink = item.querySelector('.youtube-video-select');

                item.classList.toggle('selected', isSelected);

                if (isSelected) {
                    selectedLink.setAttribute('aria-current', 'true');
                } else {
                    selectedLink.removeAttribute('aria-current');
                }
            });

            window.history.replaceState(window.history.state, '', titleLink.href);
            return;
        }

        const poster = event.target.closest('.youtube-player-poster');

        if (poster && browser.contains(poster)) {
            if (isModifiedClick(event)) {
                return;
            }

            event.preventDefault();

            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(poster.dataset.videoId)}?rel=0&autoplay=1`;
            iframe.title = `Video de YouTube: ${poster.dataset.videoTitle}`;
            iframe.loading = 'lazy';
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            iframe.allowFullscreen = true;
            player.replaceChildren(iframe);
            return;
        }

        const paginationLink = event.target.closest('.youtube-page');

        if (
            !paginationLink
            || !browser.contains(paginationLink)
            || paginationLink.tagName !== 'A'
            || isModifiedClick(event)
            || !ajaxConfig?.ajaxUrl
            || !ajaxConfig?.nonce
        ) {
            return;
        }

        event.preventDefault();
        const pageUrl = new URL(paginationLink.href);
        const page = Number(pageUrl.searchParams.get('youtube_page') || 1);
        const videoId = pageUrl.searchParams.get('youtube_video') || '';

        loadPage(page, { videoId });
    });

    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        const page = Number(url.searchParams.get('youtube_page') || 1);
        const videoId = url.searchParams.get('youtube_video') || '';

        loadPage(page, { updateHistory: false, videoId });
    });
});
