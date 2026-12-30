const menu = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#site-navigation');
const main = document.getElementById('main');

document.querySelector('.skip-link')?.addEventListener('click', () => {
    main?.setAttribute('tabindex', '-1');
    main?.focus({ preventScroll: true });
});

const formFeedback = document.querySelector('[data-form-feedback]');
if (formFeedback) {
    window.addEventListener('pageshow', () => formFeedback.focus(), { once: true });
}

if (menu && navigation) {
    menu.hidden = false;
    navigation.dataset.enhanced = '';

    const setMenu = (open) => {
        menu.setAttribute('aria-expanded', String(open));
        navigation.toggleAttribute('data-open', open);
    };

    menu.addEventListener('click', () => setMenu(!navigation.hasAttribute('data-open')));
    navigation.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link || !navigation.hasAttribute('data-open')) return;

        setMenu(false);
        if (link.hash) {
            const section = document.getElementById(link.hash.slice(1));
            section?.setAttribute('tabindex', '-1');
            section?.focus({ preventScroll: true });
        }
    });

    document.querySelector('.site-header').addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigation.hasAttribute('data-open')) {
            setMenu(false);
            menu.focus();
        }
    });

    window.matchMedia('(max-width: 73rem)').addEventListener('change', (event) => {
        const hadFocus = navigation.contains(document.activeElement);
        setMenu(false);
        if (event.matches && hadFocus) menu.focus();
    });
}

function onSwipe(element, move) {
    let start;
    element.addEventListener('touchstart', (event) => {
        const point = event.touches[0];
        start = event.touches.length === 1 ? [point.clientX, point.clientY] : null;
    }, { passive: true });
    element.addEventListener('touchend', (event) => {
        if (!start) return;

        const point = event.changedTouches[0];
        const horizontal = point.clientX - start[0];
        const vertical = point.clientY - start[1];
        start = null;
        if (Math.abs(horizontal) > 45 && Math.abs(horizontal) > Math.abs(vertical) * 1.5) {
            move(horizontal < 0 ? 1 : -1);
        }
    }, { passive: true });
    element.addEventListener('touchcancel', () => { start = null; });
}

const carousel = document.querySelector('[data-carousel]');

if (carousel && carousel.querySelectorAll('[data-slide]').length > 1) {
    const slides = [...carousel.querySelectorAll('[data-slide]')];
    const title = carousel.querySelector('[data-photo-title]');
    const heading = carousel.querySelector('[data-hero-heading]');
    const defaultHeading = carousel.querySelector('[data-hero-heading-default]');
    const description = carousel.querySelector('[data-hero-description]');
    const button = carousel.querySelector('[data-hero-button]');
    const buttonLabel = carousel.querySelector('[data-hero-button-label]');
    let current = 0;

    const showSlide = (index) => {
        current = (index + slides.length) % slides.length;
        const next = slides[current];
        const image = next.querySelector('img');

        if (image.dataset.src) {
            const source = next.querySelector('source[data-srcset]');
            if (source) {
                source.srcset = source.dataset.srcset;
                delete source.dataset.srcset;
            }
            if (image.dataset.srcset) image.srcset = image.dataset.srcset;
            image.src = image.dataset.src;
            delete image.dataset.srcset;
            delete image.dataset.src;
        }

        slides.forEach((slide) => {
            slide.hidden = slide !== next;
            slide.classList.toggle('is-entering', slide === next);
        });
        title.textContent = next.dataset.caption;
        heading.hidden = !next.dataset.heading;
        defaultHeading.hidden = !heading.hidden;
        heading.textContent = next.dataset.heading;
        description.textContent = next.dataset.description || description.dataset.default;
        button.href = next.dataset.buttonUrl || button.dataset.default;
        buttonLabel.textContent = next.dataset.buttonLabel || 'Explore membership';
    };

    carousel.querySelector('[data-carousel-controls]').hidden = false;
    carousel.querySelector('[data-prev]').addEventListener('click', () => showSlide(current - 1));
    carousel.querySelector('[data-next]').addEventListener('click', () => showSlide(current + 1));
    onSwipe(carousel, (direction) => showSlide(current + direction));
}

document.querySelectorAll('[data-cms-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Move this item to trash? It will be removed from the public site.')) event.preventDefault();
    });
});

const markdown = document.querySelector('[data-markdown]');

if (markdown) {
    const area = markdown.querySelector('textarea');
    const toolbar = markdown.querySelector('.cms-formatting');
    const wrappers = {
        bold: ['**', '**'],
        italic: ['*', '*'],
        heading: ['\n## ', '\n'],
        list: ['\n- ', '\n'],
        link: ['[', '](https://)'],
    };
    toolbar.hidden = false;
    toolbar.addEventListener('click', (event) => {
        const choice = event.target.closest('[data-format]');
        if (!choice) return;
        const [prefix, suffix] = wrappers[choice.dataset.format];
        const start = area.selectionStart;
        const end = area.selectionEnd;
        const middle = area.value.slice(start, end) || 'text';
        area.setRangeText(prefix + middle + suffix, start, end, 'end');
        area.focus();
        area.setSelectionRange(start + prefix.length, start + prefix.length + middle.length);
    });
}

const photoOrder = document.querySelector('[data-photo-order]');

if (photoOrder) {
    let dragged = null;
    photoOrder.addEventListener('dragstart', (event) => {
        if (event.target.tagName !== 'IMG') return;
        dragged = event.target.closest('[data-photo-row]');
        dragged.classList.add('is-dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', 'Reorder photograph');
    });
    photoOrder.addEventListener('dragover', (event) => {
        const row = event.target.closest('[data-photo-row]');
        if (!dragged || !row || row === dragged) return;
        event.preventDefault();
        const bounds = row.getBoundingClientRect();
        if (event.clientY < bounds.top + bounds.height / 2) row.before(dragged);
        else row.after(dragged);
    });
    photoOrder.addEventListener('dragend', () => {
        if (!dragged) return;
        dragged.classList.remove('is-dragging');
        dragged = null;
        photoOrder.querySelectorAll('[data-photo-position]').forEach((position, index) => {
            position.value = (index + 1) * 10;
        });
    });
}

const bannerOrder = document.querySelector('[data-banner-order]');

if (bannerOrder) {
    document.querySelector('#banner-order').hidden = false;
    bannerOrder.querySelectorAll('.cms-order-controls').forEach((controls) => { controls.hidden = false; });
    let moving = null;

    bannerOrder.addEventListener('click', (event) => {
        const button = event.target.closest('[data-banner-move]');
        if (!button) return;
        const row = button.closest('[data-banner-row]');
        if (button.dataset.bannerMove === 'up') row.previousElementSibling?.before(row);
        else row.nextElementSibling?.after(row);
        button.focus();
    });
    bannerOrder.addEventListener('dragstart', (event) => {
        const handle = event.target.closest('[data-banner-drag]');
        if (!handle) return;
        moving = handle.closest('[data-banner-row]');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', 'Reorder banner');
    });
    bannerOrder.addEventListener('dragover', (event) => {
        const row = event.target.closest('[data-banner-row]');
        if (!moving || !row || row === moving) return;
        event.preventDefault();
        const bounds = row.getBoundingClientRect();
        if (event.clientY < bounds.top + bounds.height / 2) row.before(moving);
        else row.after(moving);
    });
    bannerOrder.addEventListener('dragend', () => { moving = null; });
}

const news = document.querySelector('[data-news]');

if (news) {
    const controls = news.querySelector('[data-news-filters]');
    const buttons = [...controls.querySelectorAll('[data-news-filter]')];
    const cards = [...news.querySelectorAll('[data-news-card]')];
    const grid = news.querySelector('.news-grid');
    const status = news.querySelector('[data-news-status]');

    controls.hidden = false;
    buttons.forEach((button) => button.addEventListener('click', () => {
        const category = button.dataset.newsFilter;
        let visible = 0;
        buttons.forEach((option) => option.setAttribute('aria-pressed', String(option === button)));
        cards.forEach((card) => {
            card.hidden = Boolean(category) && card.dataset.newsCard !== category;
            if (!card.hidden) visible++;
        });
        grid.toggleAttribute('data-filter-active', Boolean(category));
        status.textContent = visible === 1 ? '1 update shown' : `${visible} updates shown`;
    }));
}

if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const reveal = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealing');
            reveal.unobserve(entry.target);
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('[data-reveal]').forEach((section) => reveal.observe(section));
}

const gallery = [...document.querySelectorAll('[data-gallery-item]')];
const lightbox = document.querySelector('.lightbox');

if (gallery.length && typeof lightbox?.showModal === 'function') {
    const image = lightbox.querySelector('[data-gallery-image]');
    const caption = lightbox.querySelector('#gallery-caption');
    const progress = lightbox.querySelector('[data-gallery-progress]');
    const closeButton = lightbox.querySelector('[data-gallery-close]');
    const previousButton = lightbox.querySelector('[data-gallery-prev]');
    const nextButton = lightbox.querySelector('[data-gallery-next]');
    let current = 0;
    let photoRequest = 0;
    let opener;

    previousButton.hidden = nextButton.hidden = gallery.length < 2;

    const showPhoto = (index) => {
        current = (index + gallery.length) % gallery.length;
        const item = gallery[current];
        const thumbnail = item.querySelector('img');
        const requestId = ++photoRequest;
        image.src = item.dataset.thumbnail || thumbnail.currentSrc || thumbnail.src;
        image.alt = item.dataset.photoAlt || thumbnail.alt;
        caption.textContent = item.dataset.caption || image.alt;
        progress.textContent = gallery.length > 1 ? `Photo ${current + 1} of ${gallery.length}` : '';

        if (image.src !== item.href) {
            const original = new Image();
            original.onload = () => {
                if (requestId === photoRequest && lightbox.open) image.src = item.href;
            };
            original.src = item.href;
        }
    };

    gallery.forEach((item, index) => item.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        opener = item;
        lightbox.showModal();
        showPhoto(index);
        closeButton.focus();
    }));

    closeButton.addEventListener('click', () => lightbox.close());
    previousButton.addEventListener('click', () => showPhoto(current - 1));
    nextButton.addEventListener('click', () => showPhoto(current + 1));
    lightbox.addEventListener('close', () => {
        photoRequest++;
        opener?.focus({ preventScroll: true });
    });
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) lightbox.close();
    });
    if (gallery.length > 1) {
        onSwipe(image, (direction) => showPhoto(current + direction));
        lightbox.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
            event.preventDefault();
            showPhoto(current + (event.key === 'ArrowLeft' ? -1 : 1));
        });
    }
}

const copyLink = document.querySelector('[data-copy-link]');

if (copyLink && navigator.clipboard?.writeText) {
    const feedback = document.querySelector('[data-copy-feedback]');
    copyLink.hidden = false;
    copyLink.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(window.location.href.split('#')[0]);
            feedback.textContent = 'Event link copied.';
        } catch {
            feedback.textContent = 'Copy the event link from your browser’s address bar.';
        }
    });
}

const passwordToggle = document.querySelector('[data-password-toggle]');

if (passwordToggle) {
    const password = document.getElementById(passwordToggle.getAttribute('aria-controls'));
    passwordToggle.hidden = false;
    passwordToggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        passwordToggle.textContent = visible ? 'Hide' : 'Show';
        passwordToggle.setAttribute('aria-pressed', String(visible));
    });
}
