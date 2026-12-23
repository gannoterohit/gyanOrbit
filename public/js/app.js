document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // Mobile navigation drawer
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Header language icon dropdown
    const langMenu = document.querySelector('[data-lang-menu]');
    const langToggle = document.querySelector('[data-lang-menu-toggle]');
    const langPanel = document.querySelector('[data-lang-menu-panel]');

    if (langMenu && langToggle && langPanel) {
        const closeLangMenu = () => {
            langPanel.classList.add('hidden');
            langToggle.setAttribute('aria-expanded', 'false');
        };

        langToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = langPanel.classList.toggle('hidden') === false;
            langToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        document.addEventListener('click', (e) => {
            if (!langMenu.contains(e.target)) {
                closeLangMenu();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeLangMenu();
            }
        });
    }

    // Article reading progress bar
    const progress = document.querySelector('[data-reading-progress]');
    if (progress) {
        const update = () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
            progress.style.width = `${pct}%`;
        };
        window.addEventListener('scroll', update, { passive: true });
        update();
    }

    // Auto-generated Table of Contents from h2/h3 inside article body
    const articleBody = document.querySelector('[data-article-body]');
    const tocBox = document.querySelector('[data-article-toc]');
    const tocList = document.querySelector('[data-article-toc-list]');

    if (articleBody && tocBox && tocList) {
        const headings = articleBody.querySelectorAll('h2, h3');
        if (headings.length >= 2) {
            headings.forEach((heading, idx) => {
                if (!heading.id) {
                    heading.id = `section-${idx + 1}`;
                }
                const li = document.createElement('li');
                li.className = 'flex items-center gap-2.5';
                const badge = document.createElement('span');
                badge.textContent = String(idx + 1);
                badge.className = heading.tagName === 'H3'
                    ? 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-200 text-[10px] font-bold text-navy'
                    : 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand text-[10px] font-bold text-white';
                const a = document.createElement('a');
                a.href = `#${heading.id}`;
                a.textContent = heading.textContent.trim();
                a.className = heading.tagName === 'H3'
                    ? 'block text-xs text-ink/70 hover:text-brand'
                    : 'block text-sm font-medium text-navy hover:text-brand';
                li.appendChild(badge);
                li.appendChild(a);
                tocList.appendChild(li);
            });
            tocBox.classList.remove('hidden');
        }
    }

    // Font size controls (A- / A / A+)
    const fontButtons = document.querySelectorAll('[data-font-size]');
    if (articleBody && fontButtons.length) {
        const sizes = { sm: '0.98rem', md: '1.1rem', lg: '1.25rem' };
        fontButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.getAttribute('data-font-size');
                articleBody.style.fontSize = sizes[key] || sizes.md;
                fontButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-navy', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('text-navy', !active);
                });
            });
        });
    }

    // Complete Cookie Consent Management System (CMP) + Google Consent Mode v2
    const cmpCfg = window.GyanOrbitCMPConfig || {};
    const banner = document.querySelector('[data-cookie-banner]');
    const modal = document.querySelector('[data-cookie-modal]');
    const storageKey = 'gyanorbit_cmp_v1';
    const visitorKey = 'gyanorbit_visitor_id';
    let gaLoaded = false;
    let adsenseLoaded = false;

    const getVisitorId = () => {
        try {
            let id = localStorage.getItem(visitorKey);
            if (!id) {
                id = (window.crypto && crypto.randomUUID)
                    ? crypto.randomUUID()
                    : `go-${Date.now()}-${Math.random().toString(36).slice(2, 10)}`;
                localStorage.setItem(visitorKey, id);
            }
            return id;
        } catch (e) {
            return `go-${Date.now()}`;
        }
    };

    const readConsent = () => {
        try {
            const raw = localStorage.getItem(storageKey);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            if (!parsed || parsed.version !== (cmpCfg.version || '1.0')) return null;
            if (parsed.expiresAt && Date.now() > parsed.expiresAt) return null;
            return parsed;
        } catch (e) {
            return null;
        }
    };

    const loadScriptOnce = (src, attrs = {}) => {
        const script = document.createElement('script');
        script.async = true;
        script.src = src;
        Object.entries(attrs).forEach(([k, v]) => script.setAttribute(k, v));
        document.head.appendChild(script);
    };

    const applyConsent = (consent) => {
        const c = consent || { analytics: false, functional: false, advertising: false, performance: false };
        if (typeof window.gtag === 'function') {
            window.gtag('consent', 'update', {
                analytics_storage: c.analytics ? 'granted' : 'denied',
                ad_storage: c.advertising ? 'granted' : 'denied',
                ad_user_data: c.advertising ? 'granted' : 'denied',
                ad_personalization: c.advertising ? 'granted' : 'denied',
                functionality_storage: c.functional ? 'granted' : 'denied',
                personalization_storage: c.functional ? 'granted' : 'denied',
            });
        }

        if (c.analytics && cmpCfg.gaId && !gaLoaded) {
            gaLoaded = true;
            loadScriptOnce(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(cmpCfg.gaId)}`);
            window.gtag('js', new Date());
            window.gtag('config', cmpCfg.gaId);
        }

        if (c.advertising && cmpCfg.adsenseId && !adsenseLoaded) {
            adsenseLoaded = true;
            loadScriptOnce(`https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=${encodeURIComponent(cmpCfg.adsenseId)}`, { crossorigin: 'anonymous' });
        }
    };

    const syncModalToggles = (consent) => {
        if (!modal) return;
        const c = consent || { analytics: false, functional: false, advertising: false, performance: false };
        modal.querySelectorAll('[data-cookie-cat]').forEach((input) => {
            const cat = input.getAttribute('data-cookie-cat');
            input.checked = Boolean(c[cat]);
        });
    };

    const openPrefs = () => {
        if (!modal) return;
        syncModalToggles(readConsent());
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const closePrefs = () => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    const persistConsent = (categories) => {
        const visitorId = getVisitorId();
        const expiryDays = Number(cmpCfg.expiryDays) > 0 ? Number(cmpCfg.expiryDays) : 180;
        const payload = {
            version: cmpCfg.version || '1.0',
            analytics: Boolean(categories.analytics),
            functional: Boolean(categories.functional),
            advertising: Boolean(categories.advertising),
            performance: Boolean(categories.performance),
            consentedAt: new Date().toISOString(),
            expiresAt: Date.now() + expiryDays * 24 * 60 * 60 * 1000,
        };

        try {
            localStorage.setItem(storageKey, JSON.stringify(payload));
            document.cookie = `gyanorbit_cmp_v=${encodeURIComponent(payload.version)}; max-age=${expiryDays * 86400}; path=/; SameSite=Lax`;
        } catch (e) {
            // Ignore storage errors.
        }

        banner?.classList.add('hidden');
        closePrefs();
        applyConsent(payload);

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (cmpCfg.endpoint && csrf) {
            fetch(cmpCfg.endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    visitor_id: visitorId,
                    analytics: payload.analytics,
                    functional: payload.functional,
                    advertising: payload.advertising,
                    performance: payload.performance,
                }),
            }).catch(() => {});
        }
    };

    const existingConsent = readConsent();
    if (existingConsent) {
        applyConsent(existingConsent);
    } else if (cmpCfg.enabled && banner) {
        banner.classList.remove('hidden');
    }

    document.querySelectorAll('[data-cookie-open-prefs]').forEach((btn) => btn.addEventListener('click', openPrefs));
    document.querySelectorAll('[data-cookie-close]').forEach((btn) => btn.addEventListener('click', closePrefs));
    document.querySelectorAll('[data-cookie-dismiss-banner]').forEach((btn) => {
        btn.addEventListener('click', () => {
            banner?.classList.add('hidden');
        });
    });

    document.querySelectorAll('[data-cookie-accept-all]').forEach((btn) => {
        btn.addEventListener('click', () => persistConsent({ analytics: true, functional: true, advertising: true, performance: true }));
    });

    document.querySelectorAll('[data-cookie-essential]').forEach((btn) => {
        btn.addEventListener('click', () => persistConsent({ analytics: false, functional: false, advertising: false, performance: false }));
    });

    document.querySelectorAll('[data-cookie-save]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = { analytics: false, functional: false, advertising: false, performance: false };
            modal?.querySelectorAll('[data-cookie-cat]').forEach((input) => {
                next[input.getAttribute('data-cookie-cat')] = input.checked;
            });
            persistConsent(next);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closePrefs();
        }
    });
});
