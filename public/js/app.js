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
});
