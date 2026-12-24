document.addEventListener('DOMContentLoaded', () => {
    const data = window.__CRISPBAR_DATA__ || {
        assetBase: '',
        orderUrl: '/orders',
        adminUrl: '/admin',
        menuItems: [],
    };
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const formatIdr = (n) => `Rp ${Number(n).toLocaleString('id-ID')}`;

    /* ==================== HEADER SCROLL & BACK TO TOP ==================== */
    const header = document.getElementById('header');
    const backToTop = document.getElementById('back-to-top');

    const onScroll = () => {
        const y = window.scrollY;
        header?.classList.toggle('is-scrolled', y > 48);
        if (backToTop) {
            const show = y > 420;
            backToTop.classList.toggle('opacity-100', show);
            backToTop.classList.toggle('pointer-events-auto', show);
            backToTop.classList.toggle('translate-y-0', show);
            backToTop.classList.toggle('opacity-0', !show);
            backToTop.classList.toggle('pointer-events-none', !show);
            backToTop.classList.toggle('translate-y-2', !show);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    /* ==================== SIDEBAR MANAGER ==================== */
    const backdrop = document.getElementById('sidebar-backdrop');
    const sidebars = {
        nav: document.getElementById('nav-sidebar'),
        bag: document.getElementById('bag-sidebar'),
    };
    const navToggle = document.getElementById('nav-toggle');

    const closeSidebars = () => {
        Object.values(sidebars).forEach((el) => {
            el?.classList.add('translate-x-full');
            el?.classList.remove('translate-x-0');
        });
        backdrop?.classList.add('opacity-0', 'pointer-events-none');
        backdrop?.classList.remove('opacity-100', 'pointer-events-auto');
        navToggle?.setAttribute('aria-expanded', 'false');
    };

    const openSidebar = (key) => {
        closeSidebars();
        const el = sidebars[key];
        if (!el) return;
        el.classList.remove('translate-x-full');
        el.classList.add('translate-x-0');
        backdrop?.classList.remove('opacity-0', 'pointer-events-none');
        backdrop?.classList.add('opacity-100', 'pointer-events-auto');
        if (key === 'nav') navToggle?.setAttribute('aria-expanded', 'true');
    };

    navToggle?.addEventListener('click', () => openSidebar('nav'));
    document.getElementById('bag-toggle')?.addEventListener('click', () => openSidebar('bag'));
    document.getElementById('mobile-bag-btn')?.addEventListener('click', () => openSidebar('bag'));
    backdrop?.addEventListener('click', closeSidebars);
    document.querySelectorAll('[data-close-sidebar], .sidebar-nav-link').forEach((el) => {
        el.addEventListener('click', closeSidebars);
    });

    /* ==================== MENU FILTER ==================== */
    const filterBtns = document.querySelectorAll('[data-menu-filter]');
    const menuCards = document.querySelectorAll('[data-menu-card]');

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.menuFilter;
            filterBtns.forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'menu-filter-btn rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-wider transition-colors cursor-pointer bg-[#1b110d] text-[#fff6e6]'
                    : 'menu-filter-btn rounded-full px-4 py-2 text-xs font-extrabold uppercase tracking-wider transition-colors cursor-pointer bg-[#f2a922]/25 text-[#1b110d] hover:bg-[#d64527] hover:text-white';
            });
            menuCards.forEach((card) => {
                const match = cat === 'All' || card.dataset.category === cat;
                card.classList.toggle('hidden', !match);
            });
        });
    });

    /* ==================== ORDER BOX STATE ==================== */
    let bag = [];
    const bagCount = document.getElementById('bag-count');
    const bagItems = document.getElementById('bag-items');
    const bagTotal = document.getElementById('bag-total');

    const renderBag = () => {
        const qty = bag.reduce((s, i) => s + i.qty, 0);
        const total = bag.reduce((s, i) => s + i.price * i.qty, 0);
        if (bagCount) bagCount.textContent = String(qty);
        if (bagTotal) bagTotal.textContent = formatIdr(total);
        if (!bagItems) return;

        if (!bag.length) {
            bagItems.innerHTML = '<p class="text-sm text-[#181310]/55">Belum ada menu di box Anda.</p>';
            return;
        }

        bagItems.innerHTML = bag
            .map(
                (item, idx) => `
                <div class="flex items-center gap-3.5 rounded-2xl border border-[#181310]/10 bg-white p-3">
                    <img src="${data.assetBase}/${item.image}" alt="${item.name}" class="h-14 w-16 rounded-xl object-cover shrink-0">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#181310] truncate">${item.name}</p>
                        <p class="text-xs text-[#c9402a] font-bold mt-0.5">${formatIdr(item.price)} &times; ${item.qty}</p>
                    </div>
                    <button type="button" data-remove-bag="${idx}" class="text-[#181310]/45 hover:text-[#181310] text-lg cursor-pointer" aria-label="Remove">
                        <i class="ri-delete-bin-6-line"></i>
                    </button>
                </div>`
            )
            .join('');
    };

    /* ==================== SCROLL REVEAL & ACTIVE NAV ==================== */
    const revealItems = document.querySelectorAll('.reveal-item');
    if ('IntersectionObserver' in window) {
        const obs = new IntersectionObserver(
            (entries, o) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) {
                        e.target.classList.add('is-visible');
                        o.unobserve(e.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -28px 0px' }
        );
        revealItems.forEach((el) => obs.observe(el));
    } else {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    }

    const navLinks = document.querySelectorAll('.nav-link[data-nav-section]');
    const sections = ['home', 'menu', 'combos', 'kitchen', 'contact']
        .map((id) => document.getElementById(id))
        .filter(Boolean);
    if ('IntersectionObserver' in window && sections.length) {
        const secObs = new IntersectionObserver(
            (entries) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) {
                        navLinks.forEach((l) => l.classList.toggle('is-active', l.dataset.navSection === e.target.id));
                    }
                });
            },
            { rootMargin: '-40% 0px -50% 0px' }
        );
        sections.forEach((s) => secObs.observe(s));
    }

    /* ==================== CLICK DELEGATION ==================== */
    document.addEventListener('click', (event) => {
        const addBtn = event.target.closest('[data-add-bag]');
        if (addBtn) {
            const item = data.menuItems.find((m) => m.id === addBtn.dataset.addBag);
            if (!item) return;
            const ex = bag.find((i) => i.id === item.id);
            if (ex) ex.qty += 1;
            else bag.push({ ...item, qty: 1 });
            renderBag();
            openSidebar('bag');
            return;
        }

        const remBtn = event.target.closest('[data-remove-bag]');
        if (remBtn) {
            bag.splice(Number(remBtn.dataset.removeBag), 1);
            renderBag();
        }
    });

    /* ==================== KEYBOARD & SECRET 5-CLICK ADMIN TRIGGER ==================== */
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSidebars();
        if (event.ctrlKey && event.shiftKey && event.key.toLowerCase() === 'a') {
            event.preventDefault();
            window.location.href = data.adminUrl || '/admin';
        }
    });

    let adminTapCount = 0;
    let adminTapTimer = null;
    document.querySelectorAll('[data-admin-trigger]').forEach((el) => {
        el.addEventListener('click', (event) => {
            adminTapCount += 1;
            if (adminTapCount >= 2 && el.tagName === 'A') event.preventDefault();
            clearTimeout(adminTapTimer);
            if (adminTapCount >= 5) {
                adminTapCount = 0;
                window.location.href = data.adminUrl || '/admin';
                return;
            }
            adminTapTimer = setTimeout(() => {
                adminTapCount = 0;
            }, 2500);
        });
    });

    /* ==================== BACKEND SUBMISSIONS ==================== */
    const setNotice = (el, ok, msg) => {
        if (!el) return;
        el.textContent = msg;
        el.className = ok
            ? 'rounded-xl px-4 py-3 text-xs bg-emerald-700/15 border border-emerald-700/30 text-emerald-950 font-medium'
            : 'rounded-xl px-4 py-3 text-xs bg-rose-700/15 border border-rose-700/30 text-rose-950 font-medium';
    };

    const bagForm = document.getElementById('bag-order-form');
    const ordFeedback = document.getElementById('ord-feedback');

    bagForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!bag.length) {
            setNotice(ordFeedback, false, 'Tambahkan minimal satu menu ke box Anda.');
            return;
        }
        try {
            const res = await fetch(data.orderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: 'order',
                    customer_name: document.getElementById('ord-name')?.value.trim(),
                    customer_email: document.getElementById('ord-email')?.value.trim(),
                    phone: document.getElementById('ord-phone')?.value.trim(),
                    delivery_mode: document.getElementById('ord-mode')?.value || 'Delivery',
                    address: document.getElementById('ord-address')?.value.trim(),
                    items: bag.map((i) => ({ id: i.id, name: i.name, qty: i.qty, price: i.price })),
                }),
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'Gagal mengirim pesanan.');
            setNotice(ordFeedback, true, json.message);
            bag = [];
            renderBag();
            bagForm.reset();
        } catch (err) {
            setNotice(ordFeedback, false, err.message);
        }
    });

    const catForm = document.getElementById('catering-form');
    const catFeedback = document.getElementById('cat-feedback');
    const catSubmit = document.getElementById('cat-submit');

    catForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (catSubmit) catSubmit.disabled = true;

        const fd = new FormData(catForm);
        try {
            const res = await fetch(data.orderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: 'catering',
                    customer_name: fd.get('customer_name'),
                    customer_email: fd.get('customer_email'),
                    phone: fd.get('phone'),
                    address: fd.get('address'),
                    notes: fd.get('notes'),
                }),
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'Gagal mengirim permintaan catering.');
            setNotice(catFeedback, true, json.message);
            catForm.reset();
        } catch (err) {
            setNotice(catFeedback, false, err.message);
        } finally {
            if (catSubmit) catSubmit.disabled = false;
        }
    });
});
