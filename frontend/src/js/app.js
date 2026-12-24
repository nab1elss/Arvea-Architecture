document.addEventListener('DOMContentLoaded', () => {
    const studioData = window.__STUDIO_DATA__ || {
        assetBase: '',
        inquiryUrl: '/inquiries',
        projects: [],
        news: [],
        storeItems: [],
    };
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    /* ==================== HEADER SCROLL & BACK TO TOP ==================== */
    const header = document.getElementById('header');
    const backToTop = document.getElementById('back-to-top');

    const handleScroll = () => {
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

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ==================== MOBILE MENU ==================== */
    const navMenu = document.getElementById('nav-menu');
    const navToggle = document.getElementById('nav-toggle');
    const navClose = document.getElementById('nav-close');
    const navBackdrop = document.getElementById('nav-backdrop');
    const navMobileLinks = document.querySelectorAll('.nav-mobile-link');

    const openMenu = () => {
        if (!navMenu || !navBackdrop) return;
        navMenu.classList.remove('translate-x-full');
        navMenu.classList.add('translate-x-0');
        navBackdrop.classList.remove('opacity-0', 'pointer-events-none');
        navBackdrop.classList.add('opacity-100', 'pointer-events-auto');
        navToggle?.setAttribute('aria-expanded', 'true');
    };

    const closeMenu = () => {
        if (!navMenu || !navBackdrop) return;
        navMenu.classList.add('translate-x-full');
        navMenu.classList.remove('translate-x-0');
        navBackdrop.classList.add('opacity-0', 'pointer-events-none');
        navBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
        navToggle?.setAttribute('aria-expanded', 'false');
    };

    navToggle?.addEventListener('click', openMenu);
    navClose?.addEventListener('click', closeMenu);
    navBackdrop?.addEventListener('click', closeMenu);
    navMobileLinks.forEach((link) => link.addEventListener('click', closeMenu));

    /* ==================== SUBTLE SCROLL REVEAL & ACTIVE NAV ==================== */
    const revealItems = document.querySelectorAll('.reveal-item');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -32px 0px' }
        );
        revealItems.forEach((el) => revealObserver.observe(el));
    } else {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    }

    const navLinks = document.querySelectorAll('.nav-link[data-nav-section]');
    const sections = ['home', 'projects', 'news', 'store', 'contact']
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    if ('IntersectionObserver' in window && sections.length) {
        const sectionObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const activeId = entry.target.id;
                        navLinks.forEach((link) => {
                            link.classList.toggle('is-active', link.dataset.navSection === activeId);
                        });
                    }
                });
            },
            { rootMargin: '-40% 0px -50% 0px' }
        );
        sections.forEach((sec) => sectionObserver.observe(sec));
    }

    /* ==================== HERO SWIPER ==================== */
    if (typeof window.Swiper !== 'undefined' && document.querySelector('.home-swiper')) {
        new window.Swiper('.home-swiper', {
            loop: true,
            speed: 850,
            parallax: true,
            grabCursor: true,
            keyboard: { enabled: true },
            pagination: {
                el: '.home-pagination',
                type: 'fraction',
                formatFractionCurrent: (n) => `0${n}`,
                formatFractionTotal: (n) => `0${n}`,
            },
            navigation: {
                nextEl: '.home-button-next',
                prevEl: '.home-button-prev',
            },
        });
    }

    /* ==================== PROJECTS CATEGORY FILTER ==================== */
    const filterButtons = document.querySelectorAll('.project-filter-btn');
    const projectCards = document.querySelectorAll('[data-project-card]');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.filterCategory;
            filterButtons.forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'project-filter-btn rounded-full px-4 py-2 text-xs font-semibold tracking-wide transition-colors cursor-pointer bg-white text-black'
                    : 'project-filter-btn rounded-full px-4 py-2 text-xs font-semibold tracking-wide transition-colors cursor-pointer border border-white/15 text-white/70 hover:border-white/40 hover:text-white';
            });

            projectCards.forEach((card) => {
                const match = category === 'All' || card.dataset.category === category;
                card.classList.toggle('hidden', !match);
            });
        });
    });

    /* ==================== MODALS (PROJECT & NEWS) ==================== */
    const toggleModal = (id, open) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('hidden', !open);
        el.classList.toggle('flex', open);
    };

    const openProjectModal = (slug) => {
        const project = studioData.projects.find((p) => p.slug === slug);
        if (!project) return;

        document.getElementById('modal-image').src = `${studioData.assetBase}/${project.image}`;
        document.getElementById('modal-image').alt = project.title;
        document.getElementById('modal-number').textContent = `Project ${project.id}`;
        document.getElementById('modal-subtitle').textContent = project.subtitle;
        document.getElementById('modal-title').textContent = project.title;
        document.getElementById('modal-description').textContent = project.description;
        document.getElementById('modal-location').textContent = project.location;
        document.getElementById('modal-area').textContent = project.area;
        document.getElementById('modal-year').textContent = project.year;
        document.getElementById('modal-category').textContent = project.category;
        document.getElementById('modal-materials').textContent = `Key Materials: ${project.materials}`;

        toggleModal('project-modal', true);
    };

    const openNewsModal = (id) => {
        const article = studioData.news.find((n) => String(n.id) === String(id));
        if (!article) return;

        document.getElementById('news-modal-image').src = `${studioData.assetBase}/${article.image}`;
        document.getElementById('news-modal-image').alt = article.title;
        document.getElementById('news-modal-meta').textContent = `${article.category} · ${article.date} · ${article.read_time}`;
        document.getElementById('news-modal-title').textContent = article.title;
        document.getElementById('news-modal-content').textContent = article.content;

        toggleModal('news-modal', true);
    };

    /* ==================== STUDIO BAG DRAWER ==================== */
    const bagDrawer = document.getElementById('bag-drawer');
    const bagBackdrop = document.getElementById('bag-backdrop');
    const bagItemsEl = document.getElementById('bag-items');
    const bagCountEl = document.getElementById('bag-count');
    const bagTotalEl = document.getElementById('bag-total');
    const bagOrderForm = document.getElementById('bag-order-form');
    const bagFeedback = document.getElementById('bag-feedback');
    let bag = [];

    const openBag = () => {
        bagDrawer?.classList.remove('translate-x-full');
        bagDrawer?.classList.add('translate-x-0');
        bagBackdrop?.classList.remove('opacity-0', 'pointer-events-none');
        bagBackdrop?.classList.add('opacity-100', 'pointer-events-auto');
    };

    const closeBag = () => {
        bagDrawer?.classList.add('translate-x-full');
        bagDrawer?.classList.remove('translate-x-0');
        bagBackdrop?.classList.add('opacity-0', 'pointer-events-none');
        bagBackdrop?.classList.remove('opacity-100', 'pointer-events-auto');
    };

    const renderBag = () => {
        const totalQty = bag.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = bag.reduce((sum, item) => sum + item.price * item.qty, 0);

        if (bagCountEl) bagCountEl.textContent = String(totalQty);
        if (bagTotalEl) bagTotalEl.textContent = `$${totalPrice}`;

        if (!bagItemsEl) return;
        if (!bag.length) {
            bagItemsEl.innerHTML = '<p class="text-sm text-white/50">Your studio bag is currently empty.</p>';
            return;
        }

        bagItemsEl.innerHTML = bag
            .map(
                (item) => `
                <div class="flex items-center gap-4 rounded-xl border border-white/10 bg-white/[0.03] p-3">
                    <img src="${studioData.assetBase}/${item.image}" alt="${item.name}" class="h-14 w-16 rounded-lg object-cover shrink-0">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-white truncate">${item.name}</p>
                        <p class="text-xs text-white/50 mt-0.5">$${item.price} &times; ${item.qty}</p>
                    </div>
                    <button type="button" data-remove-bag="${item.id}" class="text-white/50 hover:text-white text-lg cursor-pointer" aria-label="Remove item">
                        <i class="ri-delete-bin-6-line"></i>
                    </button>
                </div>`
            )
            .join('');
    };

    const addToBag = (itemId) => {
        const product = studioData.storeItems.find((i) => i.id === itemId);
        if (!product) return;

        const existing = bag.find((i) => i.id === itemId);
        if (existing) {
            existing.qty += 1;
        } else {
            bag.push({ ...product, qty: 1 });
        }
        renderBag();
        openBag();
    };

    document.getElementById('bag-toggle')?.addEventListener('click', openBag);
    document.getElementById('bag-close')?.addEventListener('click', closeBag);
    bagBackdrop?.addEventListener('click', closeBag);

    /* ==================== GLOBAL CLICK DELEGATION ==================== */
    document.addEventListener('click', (event) => {
        const projectTrigger = event.target.closest('[data-project-slug]');
        if (projectTrigger) {
            openProjectModal(projectTrigger.dataset.projectSlug);
            return;
        }

        const newsTrigger = event.target.closest('[data-news-id]');
        if (newsTrigger) {
            openNewsModal(newsTrigger.dataset.newsId);
            return;
        }

        const addBagBtn = event.target.closest('[data-add-to-bag]');
        if (addBagBtn) {
            addToBag(addBagBtn.dataset.addToBag);
            return;
        }

        const removeBagBtn = event.target.closest('[data-remove-bag]');
        if (removeBagBtn) {
            bag = bag.filter((i) => i.id !== removeBagBtn.dataset.removeBag);
            renderBag();
            return;
        }

        const closeModalBtn = event.target.closest('[data-close-modal]');
        if (closeModalBtn) {
            toggleModal(closeModalBtn.dataset.closeModal, false);
            return;
        }

        if (event.target.id === 'project-modal' || event.target.id === 'news-modal') {
            toggleModal(event.target.id, false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
            closeBag();
            toggleModal('project-modal', false);
            toggleModal('news-modal', false);
        }
        if (event.ctrlKey && event.shiftKey && event.key.toLowerCase() === 'a') {
            event.preventDefault();
            window.location.href = studioData.adminUrl || '/admin';
        }
    });

    /* ==================== SECRET 5-CLICK ADMIN TRIGGER ==================== */
    let adminTapCount = 0;
    let adminTapTimer = null;
    document.querySelectorAll('[data-admin-trigger]').forEach((el) => {
        el.addEventListener('click', (event) => {
            adminTapCount += 1;
            if (adminTapCount >= 2 && el.tagName === 'A') {
                event.preventDefault();
            }
            clearTimeout(adminTapTimer);
            if (adminTapCount >= 5) {
                adminTapCount = 0;
                window.location.href = studioData.adminUrl || '/admin';
                return;
            }
            adminTapTimer = setTimeout(() => {
                adminTapCount = 0;
            }, 2500);
        });
    });

    /* ==================== BACKEND INQUIRY SUBMISSIONS ==================== */
    const showFeedback = (el, ok, text) => {
        if (!el) return;
        el.textContent = text;
        el.className = ok
            ? 'rounded-xl px-4 py-3 text-sm bg-emerald-500/15 border border-emerald-400/30 text-emerald-200'
            : 'rounded-xl px-4 py-3 text-sm bg-rose-500/15 border border-rose-400/30 text-rose-200';
    };

    const contactForm = document.getElementById('contact-form');
    const contactFeedback = document.getElementById('contact-feedback');
    const contactSubmit = document.getElementById('contact-submit');

    contactForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (contactSubmit) contactSubmit.disabled = true;

        const formData = new FormData(contactForm);
        const payload = {
            name: formData.get('name'),
            email: formData.get('email'),
            type: 'consultation',
            subject: formData.get('subject'),
            message: formData.get('message'),
        };

        try {
            const response = await fetch(studioData.inquiryUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Unable to send inquiry. Please check your input.');
            }

            showFeedback(contactFeedback, true, `${data.message} Reference: ${data.reference}`);
            contactForm.reset();
        } catch (err) {
            showFeedback(contactFeedback, false, err.message);
        } finally {
            if (contactSubmit) contactSubmit.disabled = false;
        }
    });

    bagOrderForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!bag.length) {
            showFeedback(bagFeedback, false, 'Please add at least one studio edition to your bag first.');
            return;
        }

        const name = document.getElementById('bag-name')?.value.trim();
        const email = document.getElementById('bag-email')?.value.trim();
        const summary = bag.map((i) => `${i.name} (x${i.qty})`).join(', ');

        try {
            const response = await fetch(studioData.inquiryUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    name,
                    email,
                    type: 'store_order',
                    subject: 'Studio Edition Reservation',
                    message: `Reservation request for: ${summary}`,
                    items: bag.map((i) => ({ id: i.id, name: i.name, qty: i.qty, price: i.price })),
                }),
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Could not submit reservation.');
            }

            showFeedback(bagFeedback, true, `Reservation received (${data.reference}). We will email your invoice shortly.`);
            bag = [];
            renderBag();
            bagOrderForm.reset();
        } catch (err) {
            showFeedback(bagFeedback, false, err.message);
        }
    });
});
