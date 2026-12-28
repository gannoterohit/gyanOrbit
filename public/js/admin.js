document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // Admin mobile sidebar drawer with backdrop
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const openButton = document.querySelector('[data-sidebar-toggle]');
    const closeButton = document.querySelector('[data-sidebar-close]');

    if (sidebar && openButton) {
        const setOpen = (open) => {
            sidebar.classList.toggle('hidden', !open);
            backdrop?.classList.toggle('hidden', !open);
            openButton.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);
        };

        openButton.addEventListener('click', () => {
            setOpen(sidebar.classList.contains('hidden'));
        });

        closeButton?.addEventListener('click', () => setOpen(false));
        backdrop?.addEventListener('click', () => setOpen(false));

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                backdrop?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        });
    }

    // 6amMart-style multilingual tabs on article create form
    const tabButtons = document.querySelectorAll('[data-lang-tab]');
    const tabPanels = document.querySelectorAll('[data-lang-panel]');

    if (tabButtons.length && tabPanels.length) {
        const activate = (code) => {
            tabButtons.forEach((btn) => {
                const active = btn.getAttribute('data-lang-tab') === code;
                const isAttachedTab = btn.classList.contains('rounded-t-xl') || btn.classList.contains('rounded-t-lg');
                btn.setAttribute('aria-selected', active ? 'true' : 'false');

                if (isAttachedTab) {
                    btn.classList.toggle('bg-white', active);
                    btn.classList.toggle('text-navy', active);
                    btn.classList.toggle('border-slate-200', active);
                    btn.classList.toggle('border-navy/10', false);
                    btn.classList.toggle('shadow-[0_2px_0_#fff]', active);
                    btn.classList.toggle('border-transparent', !active);
                    btn.classList.toggle('text-ink/60', !active);
                } else {
                    btn.classList.toggle('bg-navy', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('shadow-sm', active);
                    btn.classList.toggle('bg-white', !active);
                    btn.classList.toggle('text-navy', !active);
                    btn.classList.toggle('border', !active);
                    btn.classList.toggle('border-navy/15', !active);
                }
            });

            tabPanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.getAttribute('data-lang-panel') !== code);
            });
        };

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => activate(btn.getAttribute('data-lang-tab')));
        });
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const stepButtons = document.querySelectorAll('[data-step-btn]');
    const stepPanels = document.querySelectorAll('[data-step-panel]');

    if (!stepButtons.length || !stepPanels.length) {
        return;
    }

    const total = stepButtons.length;
    let current = 1;

    const goToStep = (step) => {
        current = Math.max(1, Math.min(total, Number(step)));

        stepPanels.forEach((panel) => {
            const num = Number(panel.getAttribute('data-step-panel'));
            panel.classList.toggle('hidden', num !== current);
        });

        stepButtons.forEach((btn) => {
            const num = Number(btn.getAttribute('data-step-btn'));
            const active = num === current;
            const done = num < current;
            const badge = btn.querySelector('[data-step-badge]');

            btn.setAttribute('aria-current', active ? 'step' : 'false');
            btn.classList.toggle('bg-navy', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('border-navy', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('bg-emerald-50', done);
            btn.classList.toggle('text-emerald-800', done);
            btn.classList.toggle('border-emerald-200', done);
            btn.classList.toggle('bg-white', !active && !done);
            btn.classList.toggle('text-ink/70', !active && !done);
            btn.classList.toggle('border-slate-200', !active && !done);

            if (badge) {
                badge.className = active
                    ? 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand text-[11px] font-bold text-white'
                    : done
                        ? 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-600 text-[11px] font-bold text-white'
                        : 'grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-200 text-[11px] font-bold text-slate-700';
            }
        });

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    stepButtons.forEach((btn) => {
        btn.addEventListener('click', () => goToStep(btn.getAttribute('data-step-btn')));
    });

    document.querySelectorAll('[data-step-next]').forEach((btn) => {
        btn.addEventListener('click', () => goToStep(current + 1));
    });

    document.querySelectorAll('[data-step-prev]').forEach((btn) => {
        btn.addEventListener('click', () => goToStep(current - 1));
    });
});

// Initialize CKEditor 5 Classic rich text editors (zero API key, CDN-loaded)
document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.ClassicEditor === 'undefined') {
        return;
    }

    const uploadUrl = document.body.getAttribute('data-editor-upload-url');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    class GyanOrbitUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }

        upload() {
            return this.loader.file.then((file) => {
                if (!uploadUrl || !csrfToken) {
                    return Promise.reject('Image upload endpoint not configured.');
                }

                const formData = new FormData();
                formData.append('image', file);

                return fetch(uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                })
                    .then((res) => {
                        if (!res.ok) {
                            throw new Error('Upload failed. Please use JPG, PNG, WebP, or GIF under 5 MB.');
                        }
                        return res.json();
                    })
                    .then((data) => ({ default: data.url }));
            });
        }

        abort() {}
    }

    function GyanOrbitUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => new GyanOrbitUploadAdapter(loader);
    }

    const editors = document.querySelectorAll('[data-rich-editor]');
    const instances = [];

    editors.forEach((container) => {
        const targetSelector = container.getAttribute('data-rich-target');
        const textarea = targetSelector ? document.querySelector(targetSelector) : null;
        if (!textarea) {
            return;
        }

        window.ClassicEditor.create(container, {
            extraPlugins: [GyanOrbitUploadAdapterPlugin],
            placeholder: container.getAttribute('data-placeholder') || 'Start writing your article...',
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'link', '|',
                'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                'blockQuote', 'insertTable', 'uploadImage', '|',
                'undo', 'redo',
            ],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2 (Main)', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3 (Sub)', class: 'ck-heading_heading3' },
                ],
            },
            table: {
                contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'],
            },
        })
            .then((editor) => {
                if (textarea.value.trim() !== '') {
                    editor.setData(textarea.value);
                }

                const wrap = container.closest('.rich-editor-wrap');
                const statsWrap = wrap?.querySelector('[data-editor-stats]');
                const tocPreviewWrap = wrap?.querySelector('[data-live-toc-list]');
                const tocEmptyMsg = wrap?.querySelector('[data-live-toc-empty]');
                const tocCountEl = wrap?.querySelector('[data-live-toc-count]');

                const updateLiveToc = () => {
                    if (!tocPreviewWrap) return;
                    const temp = document.createElement('div');
                    temp.innerHTML = editor.getData();
                    const headings = temp.querySelectorAll('h2, h3');
                    tocPreviewWrap.innerHTML = '';
                    if (tocCountEl) tocCountEl.textContent = String(headings.length);
                    if (headings.length < 2) {
                        tocEmptyMsg?.classList.remove('hidden');
                        return;
                    }
                    tocEmptyMsg?.classList.add('hidden');
                    headings.forEach((h, idx) => {
                        const text = (h.textContent || '').trim();
                        if (!text) return;
                        const li = document.createElement('li');
                        li.className = 'flex items-center gap-2 text-xs ' + (h.tagName === 'H3' ? 'pl-4 text-slate-600' : 'font-semibold text-navy');
                        const badge = document.createElement('span');
                        badge.textContent = String(idx + 1);
                        badge.className = h.tagName === 'H3'
                            ? 'grid h-4 w-4 shrink-0 place-items-center rounded-full bg-slate-200 text-[9px] font-bold text-navy'
                            : 'grid h-4 w-4 shrink-0 place-items-center rounded-full bg-brand text-[9px] font-bold text-white';
                        const label = document.createElement('span');
                        label.textContent = text;
                        label.className = 'truncate';
                        const tag = document.createElement('span');
                        tag.textContent = h.tagName;
                        tag.className = 'ml-auto shrink-0 border border-slate-200 bg-white px-1 py-0.5 font-mono text-[9px] text-slate-400';
                        li.appendChild(badge);
                        li.appendChild(label);
                        li.appendChild(tag);
                        tocPreviewWrap.appendChild(li);
                    });
                };

                const updateStats = () => {
                    if (!statsWrap) return;
                    const temp = document.createElement('div');
                    temp.innerHTML = editor.getData();
                    const text = (temp.textContent || '').trim();
                    const words = text === '' ? 0 : text.split(/\s+/u).filter(Boolean).length;
                    const chars = text.length;
                    const mins = Math.max(1, Math.ceil(words / 200));
                    const wEl = statsWrap.querySelector('[data-stat-words]');
                    const cEl = statsWrap.querySelector('[data-stat-chars]');
                    const rEl = statsWrap.querySelector('[data-stat-read]');
                    if (wEl) wEl.textContent = words.toLocaleString();
                    if (cEl) cEl.textContent = chars.toLocaleString();
                    if (rEl) rEl.textContent = `${mins} min`;
                };

                updateStats();
                updateLiveToc();

                editor.model.document.on('change:data', () => {
                    textarea.value = editor.getData();
                    updateStats();
                    updateLiveToc();
                    window.dispatchEvent(new Event('seo-checklist-refresh'));
                });

                instances.push({ editor, textarea });
            })
            .catch(() => {
                // Fallback: show plain textarea if CDN fails to load
                textarea.classList.remove('hidden');
                container.classList.add('hidden');
            });
    });

    // Ensure latest HTML is synced right before form submit
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            instances.forEach(({ editor, textarea }) => {
                if (form.contains(textarea)) {
                    textarea.value = editor.getData();
                }
            });
        });
    });
});

// Unified SaaS Confirmation Modal (replaces browser confirm())
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.querySelector('[data-confirm-modal]');
    const msgEl = document.querySelector('[data-confirm-message]');
    const okBtn = document.querySelector('[data-confirm-ok]');
    const cancelBtns = document.querySelectorAll('[data-confirm-cancel]');

    if (!modal || !msgEl || !okBtn) {
        return;
    }

    let pendingForm = null;

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        pendingForm = null;
    };

    const openModal = (form, message) => {
        pendingForm = form;
        msgEl.textContent = message || 'Are you sure you want to continue? This action cannot be undone easily.';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        okBtn.focus();
    };

    document.querySelectorAll('form[onsubmit*="confirm("], form[data-confirm]').forEach((form) => {
        const raw = form.getAttribute('data-confirm') || form.getAttribute('onsubmit') || '';
        const match = raw.match(/confirm\(['"](.+?)['"]\)/);
        const message = form.getAttribute('data-confirm') || (match ? match[1] : 'Are you sure you want to delete this item?');

        form.removeAttribute('onsubmit');
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }
            e.preventDefault();
            openModal(form, message);
        });
    });

    okBtn.addEventListener('click', () => {
        if (!pendingForm) {
            return;
        }
        const form = pendingForm;
        form.dataset.confirmed = 'true';
        closeModal();
        form.submit();
    });

    cancelBtns.forEach((btn) => btn.addEventListener('click', closeModal));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});

// Bulk Select All + Live Google SEO Snippet Preview
document.addEventListener('DOMContentLoaded', () => {
    const bulkAll = document.querySelector('[data-bulk-all]');
    if (bulkAll) {
        bulkAll.addEventListener('change', () => {
            document.querySelectorAll('[data-bulk-item]').forEach((cb) => {
                cb.checked = bulkAll.checked;
            });
        });
    }

    const previewTitle = document.querySelector('[data-seo-preview-title]');
    const previewDesc = document.querySelector('[data-seo-preview-desc]');
    const previewUrl = document.querySelector('[data-seo-preview-url]');
    if (previewTitle && previewDesc) {
        const titleInput = document.querySelector('#title');
        const seoTitleInput = document.querySelector('#seo_title');
        const excerptInput = document.querySelector('#excerpt');
        const seoDescInput = document.querySelector('#seo_description');
        const slugInput = document.querySelector('#slug');

        const syncPreview = () => {
            const t = (seoTitleInput?.value || titleInput?.value || '').trim();
            const d = (seoDescInput?.value || excerptInput?.value || '').trim();
            if (t) previewTitle.textContent = t;
            if (d) previewDesc.textContent = d;
            if (previewUrl && slugInput?.value.trim()) {
                const base = previewUrl.textContent.replace(/\/[^/]*$/, '');
                previewUrl.textContent = `${base}/${slugInput.value.trim()}`;
            }
        };

        [titleInput, seoTitleInput, excerptInput, seoDescInput, slugInput].forEach((el) => {
            el?.addEventListener('input', syncPreview);
        });
    }

    const checklist = document.querySelector('[data-seo-checklist]');
    if (checklist) {
        const scoreBadge = checklist.querySelector('[data-seo-score]');
        const titleEl = document.querySelector('#title');
        const excerptEl = document.querySelector('#excerpt');
        const seoTitleEl = document.querySelector('#seo_title');
        const seoDescEl = document.querySelector('#seo_description');
        const altEl = document.querySelector('#featured_image_alt');
        const contentEl = document.querySelector('#content');

        const evaluateChecklist = () => {
            const titleVal = (titleEl?.value || '').trim();
            const excerptVal = (excerptEl?.value || '').trim();
            const seoTitleVal = (seoTitleEl?.value || titleVal).trim();
            const seoDescVal = (seoDescEl?.value || excerptVal).trim();
            const altVal = (altEl?.value || '').trim();
            const rawHtml = contentEl?.value || '';
            const plainText = rawHtml.replace(/<[^>]*>/g, ' ').replace(/\s+/gu, ' ').trim();
            const words = plainText === '' ? 0 : plainText.split(/\s+/u).filter(Boolean).length;
            const hasHeading = /<h[23]\b/i.test(rawHtml);

            const rules = {
                title: titleVal.length >= 10,
                excerpt: excerptVal.length >= 20,
                seo_title: seoTitleVal.length >= 30 && seoTitleVal.length <= 65,
                seo_desc: seoDescVal.length >= 70 && seoDescVal.length <= 165,
                alt: altVal.length >= 3,
                words: words >= 300,
                headings: hasHeading,
            };

            let passed = 0;
            const total = Object.keys(rules).length;

            Object.entries(rules).forEach(([key, ok]) => {
                if (ok) passed++;
                const row = checklist.querySelector(`[data-seo-check="${key}"]`);
                if (!row) return;
                const dot = row.querySelector('[data-dot]');
                row.classList.toggle('text-emerald-800', ok);
                row.classList.toggle('font-semibold', ok);
                if (dot) {
                    dot.classList.toggle('bg-emerald-600', ok);
                    dot.classList.toggle('bg-slate-300', !ok);
                }
            });

            if (scoreBadge) {
                scoreBadge.textContent = `${passed} / ${total} passed`;
                scoreBadge.classList.toggle('border-emerald-300', passed === total);
                scoreBadge.classList.toggle('text-emerald-800', passed === total);
                scoreBadge.classList.toggle('bg-emerald-50', passed === total);
            }
        };

        [titleEl, excerptEl, seoTitleEl, seoDescEl, altEl, contentEl].forEach((el) => {
            el?.addEventListener('input', evaluateChecklist);
        });
        window.addEventListener('seo-checklist-refresh', evaluateChecklist);
        evaluateChecklist();
    }
});
