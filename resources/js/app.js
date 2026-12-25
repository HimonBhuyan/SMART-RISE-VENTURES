// Progressive enhancement for browsers without native Popover API.
if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
    import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js');
}

/**
 * Responsive site navigation following Modern Web Guidance:
 * - Single semantic <nav> landmark across narrow (popover) and wide (inline) modes.
 * - Submenu is an inline disclosure when narrow and an anchored popover when wide.
 */
function initSiteNavbar() {
    const header = document.querySelector('.site-header');
    const inner = header?.querySelector('.header-inner');
    const menu = document.getElementById('site-menu');
    const trigger = header?.querySelector('.dropdown-trigger');
    const submenu = document.getElementById('services-menu');
    const parentLi = trigger?.closest('li');

    if (!header || !inner || !menu) return;

    let isWide = false;
    let lastMeasuredWidth = 0;
    let hoverPreview = false;

    const positionWideSubmenuFallback = () => {
        if (!trigger || !submenu || CSS.supports('position-area', 'block-end')) return;
        const tRect = trigger.getBoundingClientRect();
        const sRect = submenu.getBoundingClientRect();
        let top = tRect.bottom + 8;
        if (top + sRect.height > window.innerHeight && tRect.top - sRect.height - 8 > 0) {
            top = tRect.top - sRect.height - 8;
        }
        const left = Math.max(8, Math.min(tRect.left, window.innerWidth - sRect.width - 8));
        submenu.style.top = `${top}px`;
        submenu.style.left = `${left}px`;
    };

    const syncLayout = (forceMeasure = false) => {
        const currentWidth = header.clientWidth;
        if (!forceMeasure && !isWide && currentWidth <= lastMeasuredWidth) {
            return;
        }
        lastMeasuredWidth = currentWidth;

        const wasMenuOpen = !isWide && menu.matches(':popover-open');

        header.classList.add('is-measuring');
        header.classList.add('is-wide');
        menu.removeAttribute('popover');

        if (submenu) {
            submenu.removeAttribute('popover');
            submenu.hidden = true;
        }

        const fitsInline = inner.scrollWidth <= inner.clientWidth + 2;
        isWide = fitsInline;

        if (fitsInline) {
            if (submenu) {
                submenu.setAttribute('popover', 'auto');
                submenu.hidden = false;
            }
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        } else {
            header.classList.remove('is-wide');
            menu.setAttribute('popover', 'auto');
            if (submenu) {
                submenu.removeAttribute('popover');
                submenu.hidden = true;
            }
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            if (wasMenuOpen) {
                try {
                    menu.showPopover();
                } catch {
                    // Ignore if polyfill not yet initialized
                }
            }
        }

        requestAnimationFrame(() => {
            header.classList.remove('is-measuring');
        });
    };

    if (trigger && submenu) {
        trigger.addEventListener('click', (event) => {
            if (isWide) {
                if (hoverPreview) {
                    hoverPreview = false;
                    event.preventDefault();
                }
                return;
            }
            event.preventDefault();
            const willOpen = submenu.hidden;
            submenu.hidden = !willOpen;
            trigger.setAttribute('aria-expanded', String(willOpen));
        });

        submenu.addEventListener('toggle', (event) => {
            if (!isWide) return;
            const open = event.newState === 'open';
            trigger.setAttribute('aria-expanded', String(open));
            if (open) {
                positionWideSubmenuFallback();
            } else {
                hoverPreview = false;
            }
        });

        if (parentLi) {
            parentLi.addEventListener('pointerenter', (event) => {
                if (!isWide || event.pointerType === 'touch') return;
                if (!window.matchMedia('(hover: hover)').matches) return;
                if (!submenu.matches(':popover-open')) {
                    hoverPreview = true;
                    try {
                        submenu.showPopover({ source: trigger });
                    } catch {
                        // Ignore
                    }
                }
            });

            parentLi.addEventListener('pointerleave', (event) => {
                if (!isWide || event.pointerType === 'touch') return;
                if (hoverPreview && submenu.matches(':popover-open')) {
                    hoverPreview = false;
                    try {
                        submenu.hidePopover();
                    } catch {
                        // Ignore
                    }
                }
            });

            parentLi.addEventListener('focusout', (event) => {
                if (!isWide) return;
                if (event.relatedTarget && !parentLi.contains(event.relatedTarget)) {
                    if (submenu.matches(':popover-open')) {
                        try {
                            submenu.hidePopover();
                        } catch {
                            // Ignore
                        }
                    }
                }
            });
        }
    }

    syncLayout(true);

    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(() => syncLayout(false));
        ro.observe(header);
        ro.observe(menu);
    }
}

/**
 * Interactive category filtering on Home page 9-services showcase.
 */
function initServiceCategoryFilter() {
    const filterGroup = document.querySelector('[data-service-filter-group]');
    const grid = document.querySelector('[data-service-grid]');
    const statusLive = document.getElementById('service-filter-status');

    if (!filterGroup || !grid) return;

    const buttons = Array.from(filterGroup.querySelectorAll('[data-category-filter]'));
    const cards = Array.from(grid.querySelectorAll('[data-service-category]'));

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.categoryFilter || 'all';

            buttons.forEach((b) => {
                const active = b === btn;
                b.setAttribute('aria-pressed', String(active));
                b.classList.toggle('is-active', active);
            });

            let visibleCount = 0;
            cards.forEach((card) => {
                const match = category === 'all' || card.dataset.serviceCategory === category;
                card.hidden = !match;
                if (match) {
                    visibleCount += 1;
                    card.classList.remove('sr-pending');
                    card.classList.add('sr-visible');
                }
            });

            if (statusLive) {
                statusLive.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'service' : 'services'}${category === 'all' ? '' : ` in ${category}`}.`;
            }
        });
    });
}

/**
 * Accessible form validation sync (:user-invalid + aria-invalid + polite live announcer).
 */
function initAccessibleFormValidation() {
    const forms = document.querySelectorAll('form[data-validate-after-interaction]');
    if (!forms.length) return;

    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('visually-hidden');
    document.body.append(announcer);

    let announceTimer;
    let announcedField;
    const flagged = new WeakSet();
    const announced = new WeakSet();
    const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
    const dirtyState = new WeakMap();

    const linkError = (el, shown) => {
        const errorId = el.dataset.error;
        if (!errorId) return;
        const ids = (el.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== errorId);
        if (shown) ids.push(errorId);
        if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
        else el.removeAttribute('aria-describedby');
    };

    const spokenText = (node) => {
        const copy = node.cloneNode(true);
        copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
        copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => n.replaceWith(`${n.getAttribute('aria-label')}: `));
        return copy.textContent.replace(/\s+/g, ' ').trim();
    };

    const announceError = (el) => {
        const error = document.getElementById(el.dataset.error);
        if (!error) return;
        const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
        clearTimeout(announceTimer);
        announcer.textContent = '';
        announcedField = el;
        announceTimer = setTimeout(() => {
            announcer.textContent = label + spokenText(error);
        }, 500);
    };

    const syncAria = (el, announce = false) => {
        if (!el.matches?.('input, select, textarea')) return;
        const invalid = supportsUserInvalid
            ? el.matches(':user-invalid')
            : el.classList.contains('user-invalid-fallback');

        if (invalid) {
            if (announce && !announced.has(el)) {
                announceError(el);
                announced.add(el);
            }
            el.setAttribute('aria-invalid', 'true');
            linkError(el, true);
            flagged.add(el);
        } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
            el.setAttribute('aria-invalid', 'false');
            linkError(el, false);
            flagged.delete(el);
            announced.delete(el);
            if (announcedField === el) {
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        }
    };

    forms.forEach((form) => {
        form.querySelectorAll('input, select, textarea').forEach((el) => syncAria(el));

        form.addEventListener('blur', (e) => {
            const input = e.target;
            if (!supportsUserInvalid && input.checkValidity) {
                const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                state.hasBlurred = true;
                dirtyState.set(input, state);
                if (state.hasInteracted) {
                    const valid = input.validity.valid;
                    input.classList.toggle('user-invalid-fallback', !valid);
                    input.classList.toggle('user-valid-fallback', valid);
                }
            }
            syncAria(input, true);
        }, true);

        form.addEventListener('input', (e) => {
            const input = e.target;
            if (!supportsUserInvalid && input.checkValidity) {
                const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                state.hasInteracted = true;
                dirtyState.set(input, state);
                if (state.hasBlurred) {
                    const valid = input.validity.valid;
                    input.classList.toggle('user-invalid-fallback', !valid);
                    input.classList.toggle('user-valid-fallback', valid);
                }
            }
            if (input.hasAttribute('aria-invalid')) syncAria(input);
        });

        form.addEventListener('change', (e) => syncAria(e.target, true), true);

        form.addEventListener('invalid', (e) => {
            const input = e.target;
            if (!supportsUserInvalid) {
                dirtyState.set(input, { hasInteracted: true, hasBlurred: true });
                input.classList.add('user-invalid-fallback');
                input.classList.remove('user-valid-fallback');
            }
            announced.add(input);
            syncAria(input);
        }, true);

        form.addEventListener('submit', (e) => {
            if (!form.checkValidity()) {
                e.preventDefault();
                const firstInvalid = form.querySelector(':invalid');
                firstInvalid?.focus();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initLandingLoader();
    initPageChangeLoader();
    initSiteNavbar();
    initServiceCategoryFilter();
    initAccessibleFormValidation();
    initScrollRevealFallback();
    initMetricCounters();
    initFaqAccordion();
    initOpsPortalEnhancements();
    initAdminPanel();
});

/**
 * Branded landing loading screen on initial visit or reload of the homepage.
 */
function initLandingLoader() {
    const loader = document.getElementById('landing-loader');
    if (!loader) return;

    try {
        sessionStorage.setItem('srv_landing_seen', '1');
    } catch {
        // Ignore storage errors in restricted contexts
    }

    if (document.documentElement.dataset.srvSkipLoader === '1') {
        loader.hidden = true;
        return;
    }

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const minVisibleMs = prefersReduced ? 120 : 550;
    const maxTimeoutMs = 2200;
    const startedAt = performance.now();
    let dismissed = false;

    const finalizeHide = () => {
        loader.hidden = true;
    };

    const dismiss = () => {
        if (dismissed) return;
        dismissed = true;
        loader.classList.add('is-leaving');

        const animations = typeof loader.getAnimations === 'function' ? loader.getAnimations() : [];
        if (animations.length === 0) {
            finalizeHide();
            return;
        }

        const onEnd = () => {
            loader.removeEventListener('transitionend', onEnd);
            finalizeHide();
        };
        loader.addEventListener('transitionend', onEnd);
        setTimeout(finalizeHide, 450);
    };

    const scheduleDismiss = () => {
        const elapsed = performance.now() - startedAt;
        const remaining = Math.max(0, minVisibleMs - elapsed);
        setTimeout(dismiss, remaining);
    };

    if (document.readyState === 'complete') {
        scheduleDismiss();
    } else {
        window.addEventListener('load', scheduleDismiss, { once: true });
    }

    setTimeout(dismiss, maxTimeoutMs);
}

/**
 * Simple top progress bar + compact pill shown when clicking internal page links or submitting valid forms.
 */
function initPageChangeLoader() {
    const pageLoader = document.getElementById('page-loader');
    if (!pageLoader) return;

    let safetyTimer;

    const showLoader = () => {
        pageLoader.hidden = false;
        clearTimeout(safetyTimer);
        safetyTimer = setTimeout(hideLoader, 10000);
    };

    const hideLoader = () => {
        clearTimeout(safetyTimer);
        pageLoader.hidden = true;
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        const link = event.target.closest?.('a[href]');
        if (!link) return;
        if (link.hasAttribute('download') || link.dataset.noLoader !== undefined) return;
        if (link.target && link.target !== '_self') return;

        const rawHref = link.getAttribute('href') || '';
        if (rawHref === '' || rawHref.startsWith('#')) return;

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.href);
        } catch {
            return;
        }

        if (targetUrl.origin !== window.location.origin) return;
        if (targetUrl.protocol !== 'http:' && targetUrl.protocol !== 'https:') return;

        const isSamePageHash =
            targetUrl.pathname === window.location.pathname &&
            targetUrl.search === window.location.search &&
            targetUrl.hash !== '';
        if (isSamePageHash) return;

        showLoader();
    });

    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.target && form.target !== '_self') return;
        if (form.dataset.noLoader !== undefined) return;
        if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

        showLoader();
    });

    window.addEventListener('pageshow', hideLoader);
    window.addEventListener('pagehide', hideLoader);
}

/**
 * Smoothly animate SLA metric counters once scrolled into view (honoring reduced motion).
 */
function initMetricCounters() {
    const counters = document.querySelectorAll('[data-count-to]');
    if (!counters.length) return;

    const prefersReduced = !window.matchMedia('(prefers-reduced-motion: no-preference)').matches;

    const formatNumber = (val, decimals, suffix, prefix) => {
        const numText = decimals > 0 ? val.toFixed(decimals) : String(Math.round(val));
        return `${prefix}${numText}${suffix}`;
    };

    const runCounter = (el) => {
        const target = Number.parseFloat(el.dataset.countTo || '0');
        const decimals = Number.parseInt(el.dataset.countDecimals || '0', 10);
        const suffix = el.dataset.countSuffix || '';
        const prefix = el.dataset.countPrefix || '';

        if (prefersReduced || Number.isNaN(target)) {
            el.textContent = formatNumber(target, decimals, suffix, prefix);
            return;
        }

        const duration = 900;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - (1 - progress) ** 3;
            el.textContent = formatNumber(target * eased, decimals, suffix, prefix);
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = formatNumber(target, decimals, suffix, prefix);
            }
        };

        requestAnimationFrame(step);
    };

    if (prefersReduced || typeof IntersectionObserver === 'undefined') {
        counters.forEach(runCounter);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            }
        },
        { threshold: 0.3 }
    );

    counters.forEach((el) => observer.observe(el));
}

/**
 * Accessible FAQ disclosure accordion using aria-expanded and hidden panels.
 */
function initFaqAccordion() {
    const triggers = document.querySelectorAll('.faq-trigger[aria-controls]');
    if (!triggers.length) return;

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            const panelId = btn.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            if (!panel) return;

            const willOpen = btn.getAttribute('aria-expanded') !== 'true';
            btn.setAttribute('aria-expanded', String(willOpen));
            panel.hidden = !willOpen;
        });
    });
}

/**
 * Operations Portal enhancements: accessible password toggle & native <dialog> delete confirmation.
 */
function initOpsPortalEnhancements() {
    const toggleBtn = document.querySelector('[data-password-toggle]');
    const passwordInput = document.getElementById('passcode');
    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', () => {
            const willShow = passwordInput.type === 'password';
            passwordInput.type = willShow ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', String(willShow));
            toggleBtn.textContent = willShow ? 'Hide' : 'Show';
            toggleBtn.setAttribute('aria-label', willShow ? 'Hide passcode' : 'Show passcode');
        });
    }

    const deleteDialog = document.getElementById('delete-inquiry-dialog');
    const deleteForm = document.getElementById('delete-inquiry-form');
    const deleteTargetLabel = document.getElementById('delete-inquiry-target');
    const cancelDeleteBtn = document.getElementById('cancel-delete-inquiry');

    if (deleteDialog && deleteForm) {
        document.querySelectorAll('[data-delete-inquiry]').forEach((btn) => {
            btn.addEventListener('click', () => {
                deleteForm.setAttribute('action', btn.dataset.deleteUrl || '');
                if (deleteTargetLabel) {
                    deleteTargetLabel.textContent = btn.dataset.deleteLabel || 'this inquiry';
                }
                deleteDialog.showModal();
            });
        });

        cancelDeleteBtn?.addEventListener('click', () => {
            deleteDialog.close();
        });
    }
}

/**
 * Smooth staggered scroll-down reveal and scroll-progress indicator.
 */
function initScrollRevealFallback() {
    if (!window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
        return;
    }

    const supportsScrollTimeline = CSS.supports('animation-timeline: scroll()');

    if (!supportsScrollTimeline) {
        const progressBar = document.querySelector('.scroll-progress');
        if (progressBar) {
            const updateProgress = () => {
                const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
                const ratio = maxScroll > 0 ? Math.min(1, Math.max(0, window.scrollY / maxScroll)) : 0;
                progressBar.style.transform = `scaleX(${ratio})`;
            };
            updateProgress();
            window.addEventListener('scroll', updateProgress, { passive: true });
            window.addEventListener('resize', updateProgress, { passive: true });
        }
    }

    if (typeof IntersectionObserver === 'undefined') {
        return;
    }

    const targets = document.querySelectorAll(
        '.section-header, .trust-item, .service-card, .showcase-card, .process-step, .faq-item, .info-card, .dark-card, .cta-dark-card, .cta-banner, .table-wrap'
    );

    const revealElement = (el, observer) => {
        el.classList.add('sr-visible');
        el.classList.remove('sr-pending');
        observer.unobserve(el);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    revealElement(entry.target, observer);
                }
            }
        },
        { threshold: 0.08, rootMargin: '0px 0px -60px 0px' }
    );

    const pendingSet = new Set();
    targets.forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top > window.innerHeight * 0.94) {
            el.classList.add('sr-pending');
            pendingSet.add(el);
            observer.observe(el);
        }
    });

    // Also reveal any pending element that was skipped past via fast scrollbar/anchor jumps.
    let scrollTicking = false;
    window.addEventListener(
        'scroll',
        () => {
            if (scrollTicking || pendingSet.size === 0) return;
            scrollTicking = true;
            requestAnimationFrame(() => {
                scrollTicking = false;
                const cutoff = window.innerHeight * 0.94;
                for (const el of pendingSet) {
                    if (el.getBoundingClientRect().top <= cutoff) {
                        revealElement(el, observer);
                        pendingSet.delete(el);
                    }
                }
            });
        },
        { passive: true }
    );
}


/**
 * Full-fledged Admin Panel interactions: mobile sidebar drawer and inquiry bulk actions.
 */
function initAdminPanel() {
    const sidebar = document.getElementById('admin-sidebar');
    const toggleBtn = document.querySelector('[data-admin-sidebar-toggle]');
    const closeBtn = document.querySelector('[data-admin-sidebar-close]');
    const backdrop = document.querySelector('[data-admin-sidebar-backdrop]');

    if (sidebar && toggleBtn) {
        const setSidebar = (open) => {
            sidebar.classList.toggle('is-open', open);
            if (backdrop) backdrop.hidden = !open;
        };

        toggleBtn.addEventListener('click', () => setSidebar(true));
        closeBtn?.addEventListener('click', () => setSidebar(false));
        backdrop?.addEventListener('click', () => setSidebar(false));
    }

    const bulkForm = document.getElementById('bulk-inquiry-form');
    const bulkCountEl = document.querySelector('[data-bulk-count]');
    const selectAll = document.querySelector('[data-bulk-select-all]');
    const checkboxes = Array.from(document.querySelectorAll('[data-bulk-checkbox]'));
    const bulkAction = document.querySelector('[data-bulk-action]');
    const bulkStatus = document.querySelector('[data-bulk-status]');
    const bulkLead = document.querySelector('[data-bulk-lead]');

    if (bulkForm && checkboxes.length > 0) {
        const syncBulkBar = () => {
            const checked = checkboxes.filter((cb) => cb.checked);
            if (bulkCountEl) bulkCountEl.textContent = String(checked.length);
            bulkForm.hidden = checked.length === 0;
            if (selectAll) {
                selectAll.checked = checked.length === checkboxes.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
            }
        };

        selectAll?.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            syncBulkBar();
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', syncBulkBar));

        const syncBulkFields = () => {
            if (!bulkAction) return;
            if (bulkStatus) bulkStatus.hidden = bulkAction.value !== 'status';
            if (bulkLead) bulkLead.hidden = bulkAction.value !== 'lead';
        };

        bulkAction?.addEventListener('change', syncBulkFields);
        syncBulkFields();

        bulkForm.addEventListener('submit', (event) => {
            if (bulkAction?.value === 'delete') {
                const count = checkboxes.filter((cb) => cb.checked).length;
                if (!window.confirm(`Permanently remove ${count} selected inquiry(s)?`)) {
                    event.preventDefault();
                }
            }
        });
    }
}
