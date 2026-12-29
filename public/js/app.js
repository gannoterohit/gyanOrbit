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

    // Article reading progress bar (rAF-throttled to avoid forced synchronous reflow)
    const progress = document.querySelector('[data-reading-progress]');
    if (progress) {
        let rafPending = false;
        const update = () => {
            rafPending = false;
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
            progress.style.width = `${pct}%`;
        };
        const scheduleUpdate = () => {
            if (!rafPending) {
                rafPending = true;
                window.requestAnimationFrame(update);
            }
        };
        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        scheduleUpdate();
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
            if (!document.querySelector('script[src*="pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"]')) {
                adsenseLoaded = true;
                loadScriptOnce(`https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=${encodeURIComponent(cmpCfg.adsenseId)}`, { crossorigin: 'anonymous' });
            } else {
                adsenseLoaded = true;
            }
        }

        if (c.advertising) {
            document.querySelectorAll('[data-consent-ad-box]').forEach((box) => {
                box.classList.remove('hidden');
            });
            document.querySelectorAll('ins[data-consent-adsense-unit]:not([data-ad-pushed])').forEach((ins) => {
                ins.setAttribute('data-ad-pushed', '1');
                try {
                    (window.adsbygoogle = window.adsbygoogle || []).push({});
                } catch (e) {}
            });
            document.querySelectorAll('template[data-consent-ad-template]:not([data-ad-mounted])').forEach((tpl) => {
                tpl.setAttribute('data-ad-mounted', '1');
                const parent = tpl.parentNode;
                if (!parent) return;
                const clone = tpl.content.cloneNode(true);
                clone.querySelectorAll('script').forEach((oldScript) => {
                    const s = document.createElement('script');
                    Array.from(oldScript.attributes).forEach((attr) => s.setAttribute(attr.name, attr.value));
                    s.textContent = oldScript.textContent;
                    oldScript.replaceWith(s);
                });
                parent.appendChild(clone);
            });
        }

        if (c.functional && cmpCfg.onesignalAppId && !window.__goOneSignalLoaded) {
            window.__goOneSignalLoaded = true;
            window.OneSignalDeferred = window.OneSignalDeferred || [];
            window.OneSignalDeferred.push(async function (OneSignal) {
                const initOpts = {
                    appId: cmpCfg.onesignalAppId,
                    notifyButton: { enable: true },
                };
                if (cmpCfg.onesignalSafariId) {
                    initOpts.safari_web_id = cmpCfg.onesignalSafariId;
                }
                await OneSignal.init(initOpts);
                if (!OneSignal.User.PushSubscription.optedIn) {
                    setTimeout(() => OneSignal.Slidedown.promptPush(), 2500);
                }
            });
            loadScriptOnce('https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js', { defer: '' });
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

    const escapeHtml = (val) => String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    const safeUrl = (val) => {
        const s = String(val ?? '').trim();
        if (s === '') return '#';
        if (s.startsWith('/') && !s.startsWith('//')) return s;
        try {
            const parsed = new URL(s, window.location.origin);
            return (parsed.protocol === 'http:' || parsed.protocol === 'https:') ? parsed.href : '#';
        } catch (e) {
            return '#';
        }
    };

    // Live Instant Search Dropdown
    const liveSearchForm = document.querySelector('[data-live-search]');
    if (liveSearchForm) {
        const input = liveSearchForm.querySelector('input[name="q"]');
        const box = liveSearchForm.querySelector('[data-live-search-results]');
        const suggestUrl = liveSearchForm.getAttribute('data-suggest-url');
        let timer = null;

        input?.addEventListener('input', () => {
            const q = input.value.trim();
            clearTimeout(timer);
            if (q.length < 2) {
                box?.classList.add('hidden');
                return;
            }
            timer = setTimeout(async () => {
                try {
                    const res = await fetch(`${suggestUrl}?q=${encodeURIComponent(q)}`, { headers: { Accept: 'application/json' } });
                    const data = await res.json();
                    const items = data.items || [];
                    if (!box) return;
                    if (!items.length) {
                        box.innerHTML = '<p class="px-4 py-3 text-xs text-slate-500">No matching articles.</p>';
                    } else {
                        box.innerHTML = items.map((item) => `
                            <a href="${escapeHtml(safeUrl(item.url))}" class="flex items-center gap-3 border-b border-slate-100 px-3 py-2.5 text-left transition last:border-0 hover:bg-paper">
                                ${item.image ? `<img src="${escapeHtml(safeUrl(item.image))}" alt="" class="h-10 w-14 shrink-0 object-cover">` : ''}
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-semibold text-navy">${escapeHtml(item.title)}</span>
                                    ${item.category ? `<span class="block text-[10px] font-bold uppercase text-[#B85100]">${escapeHtml(item.category)}</span>` : ''}
                                </span>
                            </a>
                        `).join('');
                    }
                    box.classList.remove('hidden');
                } catch (e) {}
            }, 220);
        });

        document.addEventListener('click', (e) => {
            if (!liveSearchForm.contains(e.target)) {
                box?.classList.add('hidden');
            }
        });
    }

    // Bookmarks / Save for Later (localStorage)
    const bmKey = 'gyanorbit_saved_articles';
    const readBookmarks = () => {
        try { return JSON.parse(localStorage.getItem(bmKey) || '[]') || []; } catch (e) { return []; }
    };
    const saveBookmarks = (list) => {
        try { localStorage.setItem(bmKey, JSON.stringify(list)); } catch (e) {}
    };
    const updateSavedUI = () => {
        const list = readBookmarks();
        const badge = document.querySelector('[data-saved-count]');
        if (badge) {
            badge.textContent = String(list.length);
            badge.classList.toggle('hidden', list.length === 0);
        }
        const listEl = document.querySelector('[data-saved-list]');
        if (listEl) {
            if (!list.length) {
                listEl.innerHTML = '<p class="py-10 text-center text-xs text-slate-500">No saved articles yet. Click <strong>Save</strong> on any article to read later.</p>';
            } else {
                listEl.innerHTML = list.map((b, i) => `
                    <div class="flex items-start justify-between gap-2 py-3">
                        <a href="${escapeHtml(safeUrl(b.url))}" class="min-w-0 flex-1 hover:text-brand">
                            <span class="block text-sm font-semibold leading-snug text-navy">${escapeHtml(b.title || '')}</span>
                            ${b.cat ? `<span class="mt-0.5 block text-[10px] font-bold uppercase text-[#B85100]">${escapeHtml(b.cat)}</span>` : ''}
                        </a>
                        <button type="button" data-bm-remove="${i}" class="shrink-0 border border-slate-200 px-2 py-1 text-[10px] font-bold text-slate-500 hover:border-red-400 hover:text-red-700">×</button>
                    </div>
                `).join('');
                listEl.querySelectorAll('[data-bm-remove]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const next = readBookmarks();
                        next.splice(Number(btn.getAttribute('data-bm-remove')), 1);
                        saveBookmarks(next);
                        updateSavedUI();
                    });
                });
            }
        }
        const bmBtn = document.querySelector('[data-bookmark-btn]');
        if (bmBtn) {
            const url = bmBtn.getAttribute('data-bm-url');
            const isSaved = list.some((x) => x.url === url);
            const label = bmBtn.querySelector('[data-bm-label]');
            if (label) label.textContent = isSaved ? 'Saved' : 'Save';
            bmBtn.classList.toggle('bg-brand', isSaved);
            bmBtn.classList.toggle('text-white', isSaved);
            bmBtn.classList.toggle('border-brand', isSaved);
        }
    };
    updateSavedUI();

    const bmBtn = document.querySelector('[data-bookmark-btn]');
    bmBtn?.addEventListener('click', () => {
        const url = bmBtn.getAttribute('data-bm-url');
        const list = readBookmarks();
        const idx = list.findIndex((x) => x.url === url);
        if (idx >= 0) {
            list.splice(idx, 1);
        } else {
            list.unshift({
                url,
                title: bmBtn.getAttribute('data-bm-title') || '',
                cat: bmBtn.getAttribute('data-bm-cat') || '',
            });
        }
        saveBookmarks(list);
        updateSavedUI();
    });

    const savedDrawer = document.querySelector('[data-saved-drawer]');
    document.querySelector('[data-saved-open]')?.addEventListener('click', () => {
        updateSavedUI();
        savedDrawer?.classList.remove('hidden');
        savedDrawer?.classList.add('flex');
    });
    document.querySelector('[data-saved-close]')?.addEventListener('click', () => {
        savedDrawer?.classList.add('hidden');
        savedDrawer?.classList.remove('flex');
    });
    document.querySelector('[data-saved-clear]')?.addEventListener('click', () => {
        saveBookmarks([]);
        updateSavedUI();
    });

    // Listen to Article (Web Speech API — zero cost)
    const listenBtn = document.querySelector('[data-listen-btn]');
    if (listenBtn && articleBody && 'speechSynthesis' in window) {
        let speaking = false;
        listenBtn.addEventListener('click', () => {
            const label = listenBtn.querySelector('[data-listen-label]');
            if (speaking) {
                window.speechSynthesis.cancel();
                speaking = false;
                if (label) label.textContent = 'Listen';
                return;
            }
            const text = articleBody.innerText.trim().slice(0, 6000);
            if (!text) return;
            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = listenBtn.getAttribute('data-listen-lang') || 'en-IN';
            utter.onend = () => {
                speaking = false;
                if (label) label.textContent = 'Listen';
            };
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(utter);
            speaking = true;
            if (label) label.textContent = 'Stop';
        });
    } else if (listenBtn) {
        listenBtn.classList.add('hidden');
    }

    // Reading Comfort Theme (Light / Sepia / Dark)
    const themeButtons = document.querySelectorAll('[data-read-theme]');
    if (articleBody && themeButtons.length) {
        const applyTheme = (mode) => {
            articleBody.classList.remove('read-theme-sepia', 'read-theme-dark');
            if (mode === 'sepia') articleBody.classList.add('read-theme-sepia');
            if (mode === 'dark') articleBody.classList.add('read-theme-dark');
            themeButtons.forEach((b) => {
                const active = b.getAttribute('data-read-theme') === mode;
                b.classList.toggle('bg-navy', active);
                b.classList.toggle('text-white', active);
            });
            try { localStorage.setItem('gyanorbit_read_theme', mode); } catch (e) {}
        };
        let savedMode = 'light';
        try { savedMode = localStorage.getItem('gyanorbit_read_theme') || 'light'; } catch (e) {}
        applyTheme(savedMode);
        themeButtons.forEach((btn) => btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-read-theme') || 'light')));
    }

    // Helpful Feedback Widget (👍 / 👎)
    const fbBox = document.querySelector('[data-feedback-box]');
    if (fbBox) {
        const fbUrl = fbBox.getAttribute('data-feedback-url');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        fbBox.querySelectorAll('[data-feedback-vote]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                try {
                    const res = await fetch(fbUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf || '' },
                        body: JSON.stringify({ vote: btn.getAttribute('data-feedback-vote') }),
                    });
                    const data = await res.json();
                    const yesEl = fbBox.querySelector('[data-fb-yes]');
                    const noEl = fbBox.querySelector('[data-fb-no]');
                    const msgEl = fbBox.querySelector('[data-fb-msg]');
                    if (yesEl) yesEl.textContent = `(${data.yes})`;
                    if (noEl) noEl.textContent = `(${data.no})`;
                    if (msgEl) msgEl.textContent = data.message || '';
                } catch (e) {}
            });
        });
    }

    // Comment likes
    document.querySelectorAll('[data-comment-like]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const commentId = btn.getAttribute('data-comment-like');
            const countEl = document.querySelector(`[data-comment-like-count="${commentId}"]`);
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const likeUrl = btn.getAttribute('data-like-url') || ('/comments/' + encodeURIComponent(commentId) + '/like');
            try {
                const res = await fetch(likeUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf || '' },
                    body: JSON.stringify({ vote: 'like' }),
                });
                const data = await res.json();
                if (countEl) countEl.textContent = String(data.likes ?? countEl.textContent);
                btn.classList.toggle('text-emerald-700', data.liked);
                btn.classList.toggle('border-emerald-600', data.liked);
            } catch (e) {}
        });
    });

    // Comment reply: scroll to form and set parent
    const commentForm = document.getElementById('comment-form');
    const parentInput = document.getElementById('comment-parent-id');
    const cancelBtn = document.getElementById('comment-cancel-reply');
    document.querySelectorAll('[data-comment-reply]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const commentId = btn.getAttribute('data-comment-reply');
            if (parentInput) { parentInput.value = commentId; }
            if (cancelBtn) cancelBtn.classList.remove('hidden');
            if (commentForm) commentForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
    if (cancelBtn && commentForm) {
        cancelBtn.addEventListener('click', () => {
            if (parentInput) parentInput.value = '';
            cancelBtn.classList.add('hidden');
        });
    }

    // Exit-intent popup (lead magnet) — shows once per session
    const exitPopup = document.querySelector('[data-exit-intent]');
    const exitClose = document.querySelector('[data-exit-close]');
    const closeExit = () => {
        exitPopup?.classList.add('hidden');
        exitPopup?.classList.remove('flex');
    };
    if (exitPopup && exitClose && !sessionStorage.getItem('gyanorbit_exit_seen')) {
        let shown = false;
        const showExit = () => {
            if (shown) return;
            shown = true;
            sessionStorage.setItem('gyanorbit_exit_seen', '1');
            exitPopup.classList.remove('hidden');
            exitPopup.classList.add('flex');
        };
        document.addEventListener('mouseleave', (e) => {
            if (e.clientY < 10 && !shown) {
                setTimeout(showExit, 200);
            }
        }, { once: true });
        exitClose.addEventListener('click', closeExit);
        exitPopup.addEventListener('click', (e) => {
            if (e.target === exitPopup) closeExit();
        });
    }

    // Safe copy-link button handler (no inline JS URL interpolation)
    document.querySelectorAll('[data-copy-url]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const url = btn.getAttribute('data-copy-url') || window.location.href;
            navigator.clipboard?.writeText(url).then(() => {
                btn.textContent = 'Copied!';
                setTimeout(() => { btn.textContent = 'Copy Link'; }, 1500);
            }).catch(() => {});
        });
    });

    // Global Escape handler for saved drawer & exit popup
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (exitPopup && !exitPopup.classList.contains('hidden')) closeExit();
            if (savedDrawer && !savedDrawer.classList.contains('hidden')) savedDrawer.classList.add('hidden');
        }
    });
    savedDrawer?.addEventListener('click', (e) => {
        if (e.target === savedDrawer) savedDrawer.classList.add('hidden');
    });

    // Dark / Light mode toggle
    const themeBtn = document.querySelector('[data-theme-toggle]');
    const htmlEl = document.documentElement;
    if (themeBtn) {
        const applyTheme = (mode) => {
            if (mode === 'dark') {
                htmlEl.setAttribute('data-theme', 'dark');
                document.body.classList.add('dark-mode');
            } else {
                htmlEl.removeAttribute('data-theme');
                document.body.classList.remove('dark-mode');
            }
            try { localStorage.setItem('gyanorbit_theme', mode); } catch (e) {}
        };
        const saved = localStorage.getItem('gyanorbit_theme') || 'light';
        applyTheme(saved);
        themeBtn.addEventListener('click', () => {
            const isDark = document.body.classList.contains('dark-mode');
            applyTheme(isDark ? 'light' : 'dark');
        });
    }
});
