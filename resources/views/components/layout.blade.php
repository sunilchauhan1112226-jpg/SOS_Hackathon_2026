<div>
    <x-header />
    <main>
        {{ $slot }}
    </main>
    <x-footer />
    {{-- resources/views/components/effects.blade.php
     Shared animation + UX layer. Included once from header.blade.php, so every page gets it.
     No markup changes needed: it finds elements by selector. Theme (red #EF3D32, sharp edges) untouched. --}}

<style>
    /* ---------- Page + scroll progress ---------- */
    body { animation: fx-page .5s ease both; }
    @keyframes fx-page { from { opacity: 0 } to { opacity: 1 } }

    .fx-progress {
        position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 9999;
        background: #EF3D32; transform: scaleX(0); transform-origin: left;
        pointer-events: none; box-shadow: 0 0 8px rgba(239, 61, 50, .6);
    }

    header.fx-scrolled { box-shadow: 0 10px 30px rgba(15, 23, 42, .10); }
    header { transition: box-shadow .3s ease; }

    /* ---------- Scroll reveal (only hides when JS is running) ---------- */
    .fx-reveal {
        opacity: 0; transform: translateY(28px);
        transition: opacity .7s cubic-bezier(.2, .7, .2, 1), transform .7s cubic-bezier(.2, .7, .2, 1);
        transition-delay: var(--fx-delay, 0ms);
        will-change: opacity, transform;
    }
    .fx-reveal.fx-left  { transform: translateX(-36px); }
    .fx-reveal.fx-right { transform: translateX(36px); }
    .fx-reveal.fx-in    { opacity: 1; transform: none; }

    /* ---------- Hover polish ---------- */
    [class*="hover:shadow-md"], .dashboard-card, .bank-list-item {
        transition: transform .3s ease, box-shadow .3s ease, background .2s ease;
    }
    [class*="hover:shadow-md"]:hover { transform: translateY(-5px); box-shadow: 0 18px 40px rgba(15, 23, 42, .10); }
    .dashboard-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, .08); }

    [class*="bg-[#EF3D32]"][class*="uppercase"] { transition: transform .2s ease, background .2s ease, box-shadow .2s ease; }
    [class*="bg-[#EF3D32]"][class*="uppercase"]:hover { transform: translateY(-2px); box-shadow: 0 10px 22px rgba(239, 61, 50, .35); }
    [class*="bg-[#EF3D32]"][class*="uppercase"]:active { transform: translateY(0) scale(.98); }

    /* ---------- Inputs ---------- */
    input, select, textarea { transition: border-color .2s ease, box-shadow .2s ease, background .2s ease; }
    input:focus, select:focus, textarea:focus { box-shadow: 0 0 0 4px rgba(239, 61, 50, .12); background: #fffdfd; }
    input[type="radio"].peer:checked + div { animation: fx-pop .3s ease; box-shadow: 0 6px 16px rgba(239, 61, 50, .35); }
    @keyframes fx-pop { 0% { transform: scale(.85) } 60% { transform: scale(1.1) } 100% { transform: scale(1) } }

    .fx-input-ok  { border-color: #10b981 !important; }
    .fx-input-bad { border-color: #EF3D32 !important; }

    .fx-strength { margin-top: 6px; }
    .fx-strength-bar { height: 4px; background: #f1f5f9; overflow: hidden; }
    .fx-strength-bar > i { display: block; height: 100%; width: 0; transition: width .35s ease, background .35s ease; }
    .fx-strength-label { font-size: 10px; font-weight: 700; margin-top: 4px; color: #94a3b8; }

    /* ---------- Ripple + loading ---------- */
    .fx-ripple-host { position: relative; overflow: hidden; }
    .fx-ripple {
        position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .45);
        transform: scale(0); animation: fx-ripple .6s ease-out forwards; pointer-events: none;
    }
    @keyframes fx-ripple { to { transform: scale(3.2); opacity: 0 } }
    .fx-loading { opacity: .8; pointer-events: none; }

    /* ---------- Falling blood drops (hero sections) ---------- */
    .fx-drop {
        position: absolute; top: -30px; z-index: 1; pointer-events: none;
        background: #EF3D32; border-radius: 50% 50% 50% 50% / 62% 62% 38% 38%;
        opacity: 0; animation: fx-fall linear infinite;
    }
    @keyframes fx-fall {
        0%   { transform: translateY(0) scale(.8); opacity: 0 }
        10%  { opacity: .55 }
        90%  { opacity: .35 }
        100% { transform: translateY(105vh) scale(1.1); opacity: 0 }
    }

    /* ---------- Pulse for critical blood groups ---------- */
    .fx-pulse { position: relative; }
    .fx-pulse::after {
        content: ""; position: absolute; inset: 0; border-radius: 9999px;
        border: 2px solid #EF3D32; animation: fx-ring 1.8s ease-out infinite; pointer-events: none;
    }
    @keyframes fx-ring { 0% { transform: scale(1); opacity: .7 } 100% { transform: scale(1.6); opacity: 0 } }

    /* ---------- Scroll-to-top button ---------- */
    button[aria-label="Scroll to top"] { transition: opacity .3s ease, transform .3s ease, background .2s ease; }
    button[aria-label="Scroll to top"].fx-hidden { opacity: 0; transform: translateY(16px); pointer-events: none; }

    /* ---------- Blog live-search empty state ---------- */
    .fx-empty { grid-column: 1 / -1; text-align: center; padding: 40px 0; font-size: 13px; color: #94a3b8; }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
        .fx-reveal { opacity: 1 !important; transform: none !important; }
    }
</style>

<script>
    (function () {
        'use strict';

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

        function ready(fn) {
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn, { once: true });
            else fn();
        }

        ready(function () {

            /* ===== 1. Scroll progress, header shadow, parallax, back-to-top ===== */
            const bar = document.createElement('div');
            bar.className = 'fx-progress';
            document.body.appendChild(bar);

            const header = document.querySelector('header');
            const heroImg = document.querySelector('section.hero > img');
            const topBtn = document.querySelector('button[aria-label="Scroll to top"]');
            if (topBtn) topBtn.classList.add('fx-hidden');

            let ticking = false;
            function onScroll() {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(function () {
                    const y = window.scrollY;
                    const max = document.documentElement.scrollHeight - window.innerHeight;
                    bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
                    if (header) header.classList.toggle('fx-scrolled', y > 10);
                    if (topBtn) topBtn.classList.toggle('fx-hidden', y < 400);
                    if (heroImg && !reduce && y < window.innerHeight * 1.2) {
                        heroImg.style.transform = 'translateY(' + (y * 0.15) + 'px) scale(1.08)';
                    }
                    ticking = false;
                });
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            /* ===== 2. Scroll reveal with stagger ===== */
            const revealSelectors = [
                'main section .grid > *',
                'main section h1', 'main section h2', 'main section > div > p',
                'main .max-w-md > *', 'main .max-w-xl > *',
                'form > *',
                'article', 'aside > *', '.dashboard-card',
                'footer .grid > *',
                'tbody tr'
            ].join(',');

            const skip = '#bloodBankMap, #bloodBankMap *, .leaflet-container *, header *, [id^="toast-"] *';
            const targets = $$(revealSelectors).filter(function (el) {
                return !el.matches(skip) && !el.closest('#bloodBankMap') && !el.closest('header');
            });

            if (!reduce && 'IntersectionObserver' in window) {
                const io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        el.classList.add('fx-in');
                        io.unobserve(el);
                        // Clean up so hover transforms etc. aren't affected afterwards
                        setTimeout(function () {
                            el.classList.remove('fx-reveal', 'fx-in', 'fx-left', 'fx-right');
                            el.style.removeProperty('--fx-delay');
                        }, 1100);
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

                const counters = new Map();
                targets.forEach(function (el) {
                    const parent = el.parentElement;
                    const i = counters.get(parent) || 0;
                    counters.set(parent, i + 1);
                    el.style.setProperty('--fx-delay', Math.min(i * 80, 400) + 'ms');
                    el.classList.add('fx-reveal');
                    // Two-column layouts slide in from the sides
                    if (parent && /lg:grid-cols-(2|12)/.test(parent.className)) {
                        if (i === 0) el.classList.add('fx-left');
                        else if (i === 1) el.classList.add('fx-right');
                    }
                    io.observe(el);
                });
            }

            /* ===== 3. Count-up numbers + animated progress bars ===== */
            const numRe = /^(\D*)([\d,]+(?:\.\d+)?)(\D*)$/;
            const countEls = $$('[data-count], .text-3xl.font-extrabold, .text-2xl.font-bold, .text-xl.font-extrabold')
                .filter(function (el) { return el.children.length === 0 && numRe.test(el.textContent.trim()); });

            function runCount(el) {
                const m = el.textContent.trim().match(numRe);
                const prefix = m[1], suffix = m[3];
                const hasComma = m[2].indexOf(',') > -1;
                const decimals = (m[2].split('.')[1] || '').length;
                const end = parseFloat(m[2].replace(/,/g, ''));
                if (!isFinite(end) || end === 0) return;
                const dur = 1400, start = performance.now();
                (function step(now) {
                    const p = Math.min(1, (now - start) / dur);
                    const eased = 1 - Math.pow(1 - p, 3);
                    let v = (end * eased).toFixed(decimals);
                    if (hasComma) v = Number(v).toLocaleString('en-US', { minimumFractionDigits: decimals });
                    el.textContent = prefix + v + suffix;
                    if (p < 1) requestAnimationFrame(step);
                })(start);
            }

            const barEls = $$('.h-full.rounded-full[style*="width"]');
            barEls.forEach(function (b) { b.dataset.fxW = b.style.width; if (!reduce) b.style.width = '0'; b.style.transition = 'width 1.1s cubic-bezier(.2,.7,.2,1)'; });

            if (!reduce && 'IntersectionObserver' in window) {
                const io2 = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (!e.isIntersecting) return;
                        const el = e.target;
                        io2.unobserve(el);
                        if (el.dataset.fxW) el.style.width = el.dataset.fxW; else runCount(el);
                    });
                }, { threshold: 0.4 });
                countEls.forEach(function (el) { io2.observe(el); });
                barEls.forEach(function (el) { io2.observe(el); });
            }

            /* ===== 4. Falling blood drops in hero sections ===== */
            if (!reduce) {
                $$('section.hero, section[style*="0f172a"]').forEach(function (sec) {
                    for (let i = 0; i < 12; i++) {
                        const d = document.createElement('span');
                        const size = 6 + Math.random() * 8;
                        d.className = 'fx-drop';
                        d.style.left = (Math.random() * 100) + '%';
                        d.style.width = size + 'px';
                        d.style.height = (size * 1.4) + 'px';
                        d.style.animationDuration = (6 + Math.random() * 7) + 's';
                        d.style.animationDelay = (-Math.random() * 10) + 's';
                        sec.appendChild(d);
                    }
                });
            }

            /* ===== 5. Pulse on critical blood-group badges ===== */
            $$('#urgent-needs .rounded-full').forEach(function (el) {
                if (el.className.indexOf('bg-[#EF3D32]') > -1) el.classList.add('fx-pulse');
            });

            /* ===== 6. Ripple on primary buttons ===== */
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('button[type="submit"], a[class*="bg-[#EF3D32]"], button[class*="bg-[#EF3D32]"]');
                if (!btn || btn.matches('button[aria-label="Scroll to top"]')) return;
                if (getComputedStyle(btn).position === 'static') btn.classList.add('fx-ripple-host');
                if (getComputedStyle(btn).position === 'fixed') return;
                btn.classList.add('fx-ripple-host');
                const r = btn.getBoundingClientRect();
                const size = Math.max(r.width, r.height);
                const s = document.createElement('span');
                s.className = 'fx-ripple';
                s.style.width = s.style.height = size + 'px';
                s.style.left = (e.clientX - r.left - size / 2) + 'px';
                s.style.top = (e.clientY - r.top - size / 2) + 'px';
                btn.appendChild(s);
                setTimeout(function () { s.remove(); }, 650);
            });

            /* ===== 7. Forms: loading state, phone filter, password strength + match ===== */
            $$('form').forEach(function (form) {
                if (form.closest('header')) return;
                form.addEventListener('submit', function () {
                    if (!form.checkValidity()) return;
                    const btn = form.querySelector('button[type="submit"]');
                    if (!btn || btn.dataset.fxBusy) return;
                    btn.dataset.fxBusy = '1';
                    btn.dataset.fxLabel = btn.innerHTML;
                    setTimeout(function () {
                        btn.classList.add('fx-loading');
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Please wait...';
                        btn.disabled = true;
                    }, 0);
                });
            });
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                $$('button[data-fx-busy]').forEach(function (b) {
                    b.innerHTML = b.dataset.fxLabel; b.disabled = false;
                    b.classList.remove('fx-loading'); delete b.dataset.fxBusy;
                });
            });

            $$('input[type="tel"]').forEach(function (inp) {
                inp.setAttribute('inputmode', 'numeric');
                inp.setAttribute('maxlength', '10');
                inp.addEventListener('input', function () { inp.value = inp.value.replace(/\D/g, '').slice(0, 10); });
            });

            const pw = document.getElementById('password');
            const pwc = document.getElementById('password_confirmation');
            if (pw && pwc) {
                const wrap = document.createElement('div');
                wrap.className = 'fx-strength';
                wrap.innerHTML = '<div class="fx-strength-bar"><i></i></div><div class="fx-strength-label">Use 8+ characters, numbers &amp; symbols</div>';
                (pw.closest('.relative') || pw).insertAdjacentElement('afterend', wrap);
                const fill = wrap.querySelector('i');
                const label = wrap.querySelector('.fx-strength-label');
                const levels = [
                    ['0%', '#e2e8f0', 'Use 8+ characters, numbers & symbols'],
                    ['25%', '#EF3D32', 'Weak'], ['50%', '#f59e0b', 'Fair'],
                    ['75%', '#84cc16', 'Good'], ['100%', '#10b981', 'Strong']
                ];
                function score(v) {
                    if (!v) return 0;
                    let s = 0;
                    if (v.length >= 8) s++;
                    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
                    if (/\d/.test(v)) s++;
                    if (/[^A-Za-z0-9]/.test(v)) s++;
                    return Math.max(1, s);
                }
                function checkMatch() {
                    pwc.classList.remove('fx-input-ok', 'fx-input-bad');
                    if (!pwc.value) return;
                    pwc.classList.add(pwc.value === pw.value ? 'fx-input-ok' : 'fx-input-bad');
                }
                pw.addEventListener('input', function () {
                    const l = levels[score(pw.value)];
                    fill.style.width = l[0]; fill.style.background = l[1]; label.textContent = l[2]; label.style.color = l[1] === '#e2e8f0' ? '#94a3b8' : l[1];
                    checkMatch();
                });
                pwc.addEventListener('input', checkMatch);
            }

            /* ===== 8. Blog: working live search (replaces the broken inline script) ===== */
            const blogSearch = document.querySelector('input[name="search"]');
            const blogGrid = document.querySelector('#blogs-section > .grid');
            if (blogSearch && blogGrid) {
                blogSearch.closest('form')?.addEventListener('submit', function (e) { e.preventDefault(); });
                const note = document.createElement('p');
                note.className = 'fx-empty'; note.style.display = 'none'; note.textContent = 'No articles match your search.';
                blogGrid.appendChild(note);
                blogSearch.addEventListener('input', function () {
                    const term = blogSearch.value.trim().toLowerCase();
                    let shown = 0;
                    $$('article', blogGrid).forEach(function (a) {
                        const hit = a.innerText.toLowerCase().indexOf(term) > -1;
                        a.style.display = hit ? '' : 'none';
                        if (hit) shown++;
                    });
                    note.style.display = shown ? 'none' : 'block';
                });
            }
        });
    })();
</script>
</div>
