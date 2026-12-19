'use strict';

/**
 * Personal website
 *
 * Color mode (auto, light and dark in rotation, auto follows the system), priority menu,
 * language menu and cookie, experience timeline and the contact form
 */

(() => {
    const html = document.documentElement;
    const media = window.matchMedia('(prefers-color-scheme: dark)');
    const storage = {
        get: () => {
            try {
                return localStorage.getItem('josepsanz.mode');
            } catch (e) {
                return null;
            }
        },
        set: value => {
            try {
                if (value === 'auto') {
                    localStorage.removeItem('josepsanz.mode');
                } else {
                    localStorage.setItem('josepsanz.mode', value);
                }
            } catch (e) {
                // nothing to do, the mode is only kept for this page view
            }
        },
    };

    // Color mode, the button shows the chosen mode and rotates auto -> light -> dark -> auto
    const modeBtn = document.getElementById('mode');
    const modes = ['auto', 'light', 'dark'];
    const apply = () => {
        const stored = storage.get();
        const choice = modes.includes(stored) ? stored : 'auto';
        const dark = choice === 'auto' ? media.matches : choice === 'dark';
        html.setAttribute('data-md-mode', dark ? 'dark' : 'light');
        html.setAttribute('data-mode-choice', choice);
        modeBtn.title = modeBtn.dataset[choice];
        modeBtn.setAttribute('aria-label', modeBtn.dataset[choice]);
    };
    apply();
    media.addEventListener('change', apply);
    modeBtn.addEventListener('click', () => {
        const choice = html.getAttribute('data-mode-choice');
        storage.set(modes[(modes.indexOf(choice) + 1) % modes.length]);
        apply();
    });

    // Priority menu: while the bar does not fit, the items are hidden from the least to the
    // most important and their copies are shown in the menu card of the menu button, and if
    // it still does not fit, the bar becomes compact
    const bar = document.querySelector('.bar');
    const wrap = bar.querySelector('.wrap');
    const card = document.getElementById('menu-card');
    const menuBtn = document.querySelector('.menu-btn');
    const order = ['about', 'skills', 'experience', 'contact', 'projects', 'cv', 'lang'];
    const items = order.map(key => ({
        bar: wrap.querySelector(`[data-key="${key}"]`),
        menu: card.querySelector(`[data-key="${key}"]`),
    }));
    const groups = [...card.children];
    const fits = () => wrap.scrollWidth <= wrap.clientWidth;
    const close = () => {
        card.classList.remove('open');
        menuBtn.setAttribute('aria-expanded', 'false');
    };
    const layout = () => {
        bar.classList.remove('compact');
        items.forEach(item => {
            item.bar.hidden = false;
            item.menu.hidden = true;
        });
        menuBtn.hidden = true;
        for (const item of items) {
            if (fits()) {
                break;
            }
            menuBtn.hidden = false;
            item.bar.hidden = true;
            item.menu.hidden = false;
        }
        // Last resort: compact bar with only the photo
        if (!fits()) {
            bar.classList.add('compact');
        }
        groups.forEach(group => {
            group.hidden = ![...group.children].some(el => !el.hidden);
        });
        card.classList.toggle('no-links', groups[0].hidden);
        if (menuBtn.hidden) {
            close();
        }
    };
    layout();
    new ResizeObserver(layout).observe(wrap);
    document.fonts.ready.then(layout);
    menuBtn.addEventListener('click', () => {
        // Placed below its button, like the language menu
        const rect = menuBtn.getBoundingClientRect();
        card.style.top = `${rect.bottom + 4}px`;
        card.style.left = `${Math.max(8, rect.left)}px`;
        const open = card.classList.toggle('open');
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    card.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
    document.addEventListener('click', event => {
        if (!card.contains(event.target) && !menuBtn.contains(event.target)) {
            close();
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            close();
        }
    });

    // Language menu, placed below its button
    const lang = document.getElementById('lang');
    const menu = document.getElementById('lang-menu');
    menu.addEventListener('toggle', event => {
        if (event.newState === 'open') {
            const rect = lang.getBoundingClientRect();
            menu.style.top = `${rect.bottom + 4}px`;
            menu.style.left = `${Math.max(8, rect.right - menu.offsetWidth)}px`;
        }
    });

    // Remember the language of the page for one year, read by the redirect of index.html
    const expires = new Date(Date.now() + 365 * 24 * 60 * 60 * 1000).toUTCString();
    document.cookie = `lang=${html.lang}; expires=${expires}; path=/`;

    // Jobs without detail are not expandable
    document.querySelectorAll('details[data-static] summary').forEach(summary => {
        summary.addEventListener('click', event => event.preventDefault());
    });

    const jobs = [...document.querySelectorAll('#jobs .job.has-detail')];
    const toggleJobs = document.getElementById('toggle-jobs');
    const allOpen = () => jobs.every(job => job.open);
    const syncJobs = () => toggleJobs.setAttribute('aria-expanded', String(allOpen()));
    jobs.forEach(job => job.addEventListener('toggle', syncJobs));
    toggleJobs.addEventListener('click', () => {
        const open = !allOpen();
        jobs.forEach(job => job.open = open);
        syncJobs();
    });
    syncJobs();
    toggleJobs.hidden = jobs.length === 0;

    // Highlight skills without rearranging the columns
    const search = document.querySelector('.skill-search');
    const query = search.querySelector('input');
    const clear = search.querySelector('button');
    const result = search.querySelector('output');
    const normalize = text => text.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
    const skills = [...document.querySelectorAll('.skills .tags span')].map(tag => ({
        tag, name: normalize(tag.textContent)
    }));
    const panels = document.querySelectorAll('.skills .panel');
    const highlight = () => {
        const term = normalize(query.value.trim());
        let count = 0;
        for (const {tag, name} of skills) {
            const match = term !== '' && name.includes(term);
            tag.classList.toggle('match', match);
            tag.classList.toggle('dim', term !== '' && !match);
            if (match) count++;
        }
        panels.forEach(panel => panel.classList.toggle('dim', term !== '' && !panel.querySelector('.match')));
        clear.hidden = !query.value;
        result.value = !term ? '' : count ? result.dataset.matches + ': ' + count : result.dataset.empty;
    };
    const resetSearch = () => {
        query.value = '';
        highlight();
        query.focus();
    };
    query.addEventListener('input', highlight);
    query.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !event.isComposing) resetSearch();
    });
    clear.addEventListener('click', resetSearch);
    search.hidden = false;
    highlight();

    // Contact form, sent to the contactme service
    const form = document.getElementById('contact-form');
    const notice = document.getElementById('notice');
    const send = document.getElementById('send');
    const show = (kind, text) => {
        notice.innerHTML = '';
        const div = document.createElement('div');
        div.className = `notice ${kind}`;
        div.textContent = text;
        notice.appendChild(div);
    };
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (send.disabled) return;
        for (const field of [form.elements.name, form.elements.message]) {
            if (!field.value.trim()) field.value = '';
        }
        if (!form.reportValidity()) return;
        const data = new URLSearchParams(new FormData(form));
        const fields = form.querySelectorAll('input, textarea');
        fields.forEach(field => field.readOnly = true);
        send.disabled = true;
        notice.textContent = '';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                credentials: 'omit',
                signal: AbortSignal.timeout(20000),
            });
            if (!response.ok || (await response.text()).trim() !== 'Message sent!') throw new Error();
            show('ok', form.dataset.sent);
            form.reset();
        } catch {
            show('ko', form.dataset.error);
        } finally {
            send.disabled = false;
            fields.forEach(field => field.readOnly = false);
        }
    });
    form.elements.name.addEventListener('focus', () => {
        notice.innerHTML = '';
    });
})();
