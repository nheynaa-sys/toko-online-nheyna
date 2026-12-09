import { createApp } from 'vue';
import QuickViewModal from './components/QuickViewModal.vue';

const isEnglishLocale = () => (document.documentElement.lang || '').toLowerCase().startsWith('en');

const formatIdr = (amount) => 'Rp ' + Number(amount || 0).toLocaleString('id-ID');

const showToast = (message, tone = 'dark') => {
    const root = document.getElementById('podium-toast-root');
    if (!root || !message) return;

    const toast = document.createElement('div');
    const toneClass = tone === 'error'
        ? 'border-rose-300 bg-rose-950 text-white'
        : 'border-white/15 bg-stadium text-white';

    toast.className = `pointer-events-auto flex items-center gap-2.5 rounded-2xl border px-4 py-3 text-xs font-bold shadow-2xl transition-all duration-300 translate-y-2 opacity-0 ${toneClass}`;
    toast.innerHTML = `
        <span class="h-2 w-2 shrink-0 rounded-full ${tone === 'error' ? 'bg-rose-400' : 'bg-track'}"></span>
        <span></span>
    `;
    toast.querySelector('span:last-child').textContent = message;

    root.appendChild(toast);
    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('translate-y-2', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 2600);
};

const initAlerts = () => {
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-alert-box]')?.remove();
        });
    });
};

const initNavigation = () => {
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIconOpen = document.getElementById('menu-icon-open');
    const menuIconClose = document.getElementById('menu-icon-close');
    const desktopSearch = document.getElementById('navbar-search');
    const searchToggle = document.getElementById('navbar-search-toggle');
    const searchPanel = document.getElementById('navbar-search-panel');
    const searchClearBtn = document.getElementById('navbar-search-clear');

    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuToggle.setAttribute('aria-expanded', String(!isHidden));
            menuIconOpen?.classList.toggle('hidden', !isHidden);
            menuIconClose?.classList.toggle('hidden', isHidden);
        });
    }

    if (searchToggle && searchPanel) {
        searchToggle.addEventListener('click', () => {
            const isHidden = searchPanel.classList.toggle('hidden');
            searchToggle.setAttribute('aria-expanded', String(!isHidden));
            if (!isHidden) {
                desktopSearch?.focus();
            }
        });
    }

    if (desktopSearch) {
        const syncClearButton = () => {
            searchClearBtn?.classList.toggle('hidden', desktopSearch.value.trim() === '');
        };

        syncClearButton();
        desktopSearch.addEventListener('input', syncClearButton);

        searchClearBtn?.addEventListener('click', () => {
            desktopSearch.value = '';
            desktopSearch.dispatchEvent(new Event('input', { bubbles: true }));
            desktopSearch.focus();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName || '')) {
                e.preventDefault();
                searchPanel?.classList.remove('hidden');
                searchToggle?.setAttribute('aria-expanded', 'true');
                desktopSearch.focus();
            }
        });
    }
};

const initCarousels = () => {
    // Hero Carousel Dots + Autoplay
    const heroSlides = document.querySelectorAll('[data-hero-slide]');
    const heroDots = document.querySelectorAll('[data-hero-dot]');
    if (heroSlides.length > 1 && heroDots.length > 0) {
        let activeSlide = 0;

        const showSlide = (idx) => {
            activeSlide = idx;
            heroSlides.forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== idx);
                slide.classList.toggle('block', i === idx);
            });
            heroDots.forEach((dot, i) => {
                const isSelected = i === idx;
                dot.setAttribute('aria-selected', String(isSelected));
                dot.classList.toggle('w-7', isSelected);
                dot.classList.toggle('bg-track', isSelected);
                dot.classList.toggle('w-2', !isSelected);
                dot.classList.toggle('bg-stadium/25', !isSelected);
            });
        };

        let timer = setInterval(() => {
            showSlide((activeSlide + 1) % heroSlides.length);
        }, 6500);

        heroDots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const idx = Number(dot.dataset.heroDot || 0);
                showSlide(idx);
                clearInterval(timer);
                timer = setInterval(() => {
                    showSlide((activeSlide + 1) % heroSlides.length);
                }, 6500);
            });
        });
    }

    // Best Sellers Horizontal Scroll Arrows
    const bestSellerTrack = document.getElementById('bestseller-track');
    const prevBtn = document.getElementById('bestseller-prev');
    const nextBtn = document.getElementById('bestseller-next');
    if (bestSellerTrack) {
        prevBtn?.addEventListener('click', () => {
            bestSellerTrack.scrollBy({ left: -260, behavior: 'smooth' });
        });
        nextBtn?.addEventListener('click', () => {
            bestSellerTrack.scrollBy({ left: 260, behavior: 'smooth' });
        });
    }
};

const initCartDrawer = () => {
    const cartToggle = document.getElementById('cart-drawer-toggle');
    const cartClose = document.getElementById('cart-drawer-close');
    const cartOverlay = document.getElementById('cart-drawer-overlay');
    const cartDrawer = document.getElementById('cart-drawer');

    if (!cartDrawer) return;

    const openCart = () => {
        cartOverlay?.classList.remove('hidden');
        cartDrawer.classList.remove('translate-x-full');
        document.body.classList.add('overflow-hidden');
    };

    const closeCart = () => {
        cartOverlay?.classList.add('hidden');
        cartDrawer.classList.add('translate-x-full');
        document.body.classList.remove('overflow-hidden');
    };

    cartToggle?.addEventListener('click', openCart);
    cartClose?.addEventListener('click', closeCart);
    cartOverlay?.addEventListener('click', closeCart);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !cartDrawer.classList.contains('translate-x-full')) {
            closeCart();
        }
    });
};

const initAdminSidebar = () => {
    const adminSidebarToggle = document.getElementById('admin-sidebar-toggle');
    const adminSidebarInnerToggle = document.getElementById('admin-sidebar-inner-toggle');
    const adminSidebarClose = document.getElementById('admin-sidebar-close');
    const adminSidebarOverlay = document.getElementById('admin-sidebar-overlay');
    const adminSidebar = document.getElementById('admin-sidebar');

    if (!adminSidebar) return;

    const syncToggleAria = (expanded) => {
        adminSidebarToggle?.setAttribute('aria-expanded', String(expanded));
        adminSidebarInnerToggle?.setAttribute('aria-expanded', String(expanded));
    };

    const isCollapsed = localStorage.getItem('podium_admin_sidebar_collapsed') === 'true';
    adminSidebar.dataset.collapsed = String(isCollapsed);
    if (window.innerWidth >= 1024) {
        syncToggleAria(!isCollapsed);
    }

    const openAdminSidebar = () => {
        adminSidebarOverlay?.classList.remove('hidden');
        adminSidebar.classList.remove('-translate-x-full');
        syncToggleAria(true);
    };

    const closeAdminSidebar = () => {
        adminSidebarOverlay?.classList.add('hidden');
        adminSidebar.classList.add('-translate-x-full');
        syncToggleAria(false);
    };

    const handleToggle = () => {
        if (window.innerWidth >= 1024) {
            const nextCollapsed = adminSidebar.dataset.collapsed !== 'true';
            adminSidebar.dataset.collapsed = String(nextCollapsed);
            localStorage.setItem('podium_admin_sidebar_collapsed', String(nextCollapsed));
            syncToggleAria(!nextCollapsed);
        } else {
            openAdminSidebar();
        }
    };

    adminSidebarToggle?.addEventListener('click', handleToggle);
    adminSidebarInnerToggle?.addEventListener('click', handleToggle);
    adminSidebarClose?.addEventListener('click', closeAdminSidebar);
    adminSidebarOverlay?.addEventListener('click', closeAdminSidebar);
};

const initAdminTools = () => {
    // Edit User Modal
    const editUserModal = document.getElementById('edit-user-modal');
    const editUserForm = document.getElementById('edit-user-form');
    const editFullName = document.getElementById('edit-full-name');
    const editEmail = document.getElementById('edit-email');
    const editPhone = document.getElementById('edit-phone');
    const editRole = document.getElementById('edit-role');
    const editPassword = document.getElementById('edit-password');

    const closeEditUserModal = () => {
        editUserModal?.classList.add('hidden');
        editUserModal?.classList.remove('flex');
    };

    document.querySelectorAll('[data-edit-user]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!editUserModal || !editUserForm) return;
            editUserForm.action = btn.dataset.action || '';
            if (editFullName) editFullName.value = btn.dataset.fullName || '';
            if (editEmail) editEmail.value = btn.dataset.email || '';
            if (editPhone) editPhone.value = btn.dataset.phone || '';
            if (editRole) editRole.value = btn.dataset.role || 'customer';
            if (editPassword) editPassword.value = '';

            editUserModal.classList.remove('hidden');
            editUserModal.classList.add('flex');
        });
    });

    document.getElementById('edit-user-modal-close')?.addEventListener('click', closeEditUserModal);
    document.getElementById('edit-user-cancel')?.addEventListener('click', closeEditUserModal);
    editUserModal?.addEventListener('click', (e) => {
        if (e.target === editUserModal) closeEditUserModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && editUserModal && !editUserModal.classList.contains('hidden')) {
            closeEditUserModal();
        }
    });

    // Edit Brand Modal & Live Search
    const editBrandModal = document.getElementById('edit-brand-modal');
    const editBrandForm = document.getElementById('edit-brand-form');
    const editBrandName = document.getElementById('edit-brand-name');
    const editBrandLogoUrl = document.getElementById('edit-brand-logo-url');

    const closeEditBrandModal = () => {
        editBrandModal?.classList.add('hidden');
        editBrandModal?.classList.remove('flex');
    };

    document.querySelectorAll('[data-edit-brand]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!editBrandModal || !editBrandForm) return;
            editBrandForm.action = btn.dataset.action || '';
            if (editBrandName) editBrandName.value = btn.dataset.name || '';
            if (editBrandLogoUrl) editBrandLogoUrl.value = btn.dataset.logoUrl || '';

            editBrandModal.classList.remove('hidden');
            editBrandModal.classList.add('flex');
            editBrandName?.focus();
        });
    });

    document.getElementById('edit-brand-modal-close')?.addEventListener('click', closeEditBrandModal);
    document.getElementById('edit-brand-cancel')?.addEventListener('click', closeEditBrandModal);
    editBrandModal?.addEventListener('click', (e) => {
        if (e.target === editBrandModal) closeEditBrandModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && editBrandModal && !editBrandModal.classList.contains('hidden')) {
            closeEditBrandModal();
        }
    });

    const brandSearchInput = document.getElementById('admin-brand-search');
    const brandRows = document.querySelectorAll('[data-admin-brand-row]');
    brandSearchInput?.addEventListener('input', () => {
        const q = brandSearchInput.value.trim().toLowerCase();
        brandRows.forEach((row) => {
            const name = row.dataset.brandName || '';
            row.classList.toggle('hidden', q !== '' && !name.includes(q));
        });
    });

    // Admin Product Live Search & Status Filter
    const adminSearch = document.getElementById('admin-product-search');
    const adminStatusFilter = document.getElementById('admin-product-status-filter');
    const adminProductCards = document.querySelectorAll('[data-admin-product-card]');
    const adminProductCount = document.getElementById('admin-product-count');

    const filterAdminProducts = () => {
        if (adminProductCards.length === 0) return;
        const q = (adminSearch?.value || '').trim().toLowerCase();
        const status = adminStatusFilter?.value || 'all';
        let visible = 0;

        adminProductCards.forEach((card) => {
            const haystack = card.dataset.search || '';
            const active = card.dataset.active === '1';
            const matchesText = q === '' || haystack.includes(q);
            const matchesStatus = status === 'all' || (status === 'active' && active) || (status === 'inactive' && !active);
            const show = matchesText && matchesStatus;
            card.classList.toggle('hidden', !show);
            if (show) visible += 1;
        });

        if (adminProductCount) {
            adminProductCount.textContent = `${visible} produk ditampilkan`;
        }
    };

    adminSearch?.addEventListener('input', filterAdminProducts);
    adminStatusFilter?.addEventListener('change', filterAdminProducts);

    // Admin New Product Studio Image Preview
    const imageSelect = document.getElementById('admin-product-image-select');
    const imagePreview = document.getElementById('admin-product-image-preview');
    imageSelect?.addEventListener('change', () => {
        if (imagePreview && imageSelect.value) {
            imagePreview.src = imageSelect.value;
        }
    });
};

const initPasswordToggles = () => {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.togglePassword;
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

            btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', isHidden);
            btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !isHidden);
        });
    });
};

const initCatalogFilters = () => {
    const grid = document.getElementById('product-grid');
    const productCards = Array.from(document.querySelectorAll('[data-product-card]'));
    if (!grid || productCards.length === 0) return;

    const categoryButtons = document.querySelectorAll('[data-category-filter]');
    const brandButtons = document.querySelectorAll('[data-brand-filter]');
    const genderSelect = document.getElementById('gender-filter');
    const sortSelect = document.getElementById('sort-filter');
    const inStockCheckbox = document.getElementById('in-stock-filter');
    const resultInfo = document.getElementById('catalog-result-info');
    const activeChipsContainer = document.getElementById('active-filter-chips');
    const emptyState = document.getElementById('catalog-empty-state');
    const desktopSearch = document.getElementById('navbar-search');
    const mobileSearch = document.getElementById('mobile-search');
    const resetFilterBtn = document.getElementById('reset-catalog-filter');

    const params = new URLSearchParams(window.location.search);
    let activeCategory = params.get('category') || 'all';
    let activeBrand = (params.get('brand') || 'all').toLowerCase();
    let activeGender = params.get('gender') || 'all';
    let activeSort = 'featured';
    let onlyInStock = false;
    let searchQuery = (params.get('q') || '').trim().toLowerCase();

    if (searchQuery) {
        if (desktopSearch) desktopSearch.value = params.get('q') || '';
        if (mobileSearch) mobileSearch.value = params.get('q') || '';
    }
    if (genderSelect && activeGender !== 'all') {
        genderSelect.value = activeGender;
    }

    const syncBrandButtons = () => {
        brandButtons.forEach((b) => {
            const selected = (b.dataset.brandFilter || '') === activeBrand;
            b.classList.toggle('border-stadium', selected);
            b.classList.toggle('bg-stadium', selected);
            b.classList.toggle('text-white', selected);
            b.classList.toggle('bg-canvas', !selected);
            b.classList.toggle('text-stadium', !selected);
        });
    };

    const syncCategoryButtons = () => {
        categoryButtons.forEach((btn) => {
            const isSelected = (btn.dataset.categoryFilter || 'all') === activeCategory;
            btn.setAttribute('aria-pressed', String(isSelected));
            btn.classList.toggle('border-stadium', isSelected);
            btn.classList.toggle('bg-stadium', isSelected);
            btn.classList.toggle('text-white', isSelected);
            btn.classList.toggle('border-sand', !isSelected);
            btn.classList.toggle('bg-canvas', !isSelected);
            btn.classList.toggle('text-slate-ink', !isSelected);
        });
    };

    const renderActiveFilterChips = () => {
        if (!activeChipsContainer) return;
        const isEn = isEnglishLocale();
        const chips = [];

        if (activeCategory !== 'all') chips.push({ key: 'category', label: `${isEn ? 'Category' : 'Kategori'}: ${activeCategory}` });
        if (activeBrand !== 'all') chips.push({ key: 'brand', label: `Brand: ${activeBrand.toUpperCase()}` });
        if (activeGender !== 'all') chips.push({ key: 'gender', label: `Gender: ${activeGender}` });
        if (onlyInStock) chips.push({ key: 'stock', label: isEn ? 'In Stock' : 'Stok Tersedia' });
        if (searchQuery !== '') chips.push({ key: 'search', label: `${isEn ? 'Search' : 'Cari'}: "${searchQuery}"` });

        activeChipsContainer.innerHTML = '';
        activeChipsContainer.classList.toggle('hidden', chips.length === 0);

        chips.forEach((chip) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'inline-flex items-center gap-1.5 rounded-full border border-stadium/20 bg-white px-3 py-1 font-mono text-[11px] font-bold text-stadium hover:border-track hover:text-track transition-colors cursor-pointer';
            btn.innerHTML = `<span></span><span aria-hidden="true">&times;</span>`;
            btn.querySelector('span:first-child').textContent = chip.label;
            btn.addEventListener('click', () => {
                if (chip.key === 'category') activeCategory = 'all';
                if (chip.key === 'brand') activeBrand = 'all';
                if (chip.key === 'gender') {
                    activeGender = 'all';
                    if (genderSelect) genderSelect.value = 'all';
                }
                if (chip.key === 'stock') {
                    onlyInStock = false;
                    if (inStockCheckbox) inStockCheckbox.checked = false;
                }
                if (chip.key === 'search') {
                    searchQuery = '';
                    if (desktopSearch) desktopSearch.value = '';
                    if (mobileSearch) mobileSearch.value = '';
                    desktopSearch?.dispatchEvent(new Event('input'));
                }
                syncCategoryButtons();
                syncBrandButtons();
                applyFilters();
            });
            activeChipsContainer.appendChild(btn);
        });
    };

    const applySorting = () => {
        const sorted = [...productCards].sort((a, b) => {
            if (activeSort === 'price-asc') {
                return Number(a.dataset.price || 0) - Number(b.dataset.price || 0);
            }
            if (activeSort === 'price-desc') {
                return Number(b.dataset.price || 0) - Number(a.dataset.price || 0);
            }
            if (activeSort === 'rating-desc') {
                return Number(b.dataset.rating || 0) - Number(a.dataset.rating || 0);
            }
            return Number(a.dataset.order || 0) - Number(b.dataset.order || 0);
        });

        sorted.forEach((card) => grid.appendChild(card));
    };

    const applyFilters = () => {
        applySorting();

        let visibleCount = 0;
        productCards.forEach((card) => {
            const cardCat = card.dataset.category || '';
            const cardBrand = card.dataset.brand || '';
            const cardGender = card.dataset.gender || '';
            const cardName = card.dataset.name || '';
            const cardTotalStock = Number(card.dataset.totalStock || 0);

            const matchesCategory = activeCategory === 'all' || cardCat === activeCategory;
            const matchesBrand = activeBrand === 'all' || cardBrand === activeBrand;
            const matchesGender = activeGender === 'all' || cardGender === activeGender;
            const matchesStock = !onlyInStock || cardTotalStock > 0;
            const matchesSearch = searchQuery === '' || cardName.includes(searchQuery);

            const isVisible = matchesCategory && matchesBrand && matchesGender && matchesStock && matchesSearch;
            card.classList.toggle('hidden', !isVisible);
            if (isVisible) visibleCount += 1;
        });

        if (resultInfo) {
            resultInfo.textContent = isEnglishLocale()
                ? `Showing ${visibleCount} of ${productCards.length} products`
                : `Menampilkan ${visibleCount} dari ${productCards.length} produk`;
        }
        emptyState?.classList.toggle('hidden', visibleCount > 0);
        renderActiveFilterChips();
    };

    categoryButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.categoryFilter || 'all';
            syncCategoryButtons();
            applyFilters();
        });
    });

    brandButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const brand = btn.dataset.brandFilter || 'all';
            activeBrand = activeBrand === brand ? 'all' : brand;
            syncBrandButtons();
            applyFilters();
            document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.querySelectorAll('[data-category-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            const slug = trigger.dataset.categoryTrigger || 'all';
            const catalogEl = document.getElementById('katalog');
            if (catalogEl) {
                e.preventDefault();
                activeCategory = slug;
                syncCategoryButtons();
                applyFilters();
                catalogEl.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    document.querySelectorAll('[data-brand-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            const brand = (trigger.dataset.brandTrigger || 'all').toLowerCase();
            const catalogEl = document.getElementById('katalog');
            if (catalogEl) {
                e.preventDefault();
                activeBrand = brand;
                syncBrandButtons();
                applyFilters();
                catalogEl.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    genderSelect?.addEventListener('change', (e) => {
        activeGender = e.target.value || 'all';
        applyFilters();
    });

    sortSelect?.addEventListener('change', (e) => {
        activeSort = e.target.value || 'featured';
        applyFilters();
    });

    inStockCheckbox?.addEventListener('change', (e) => {
        onlyInStock = Boolean(e.target.checked);
        applyFilters();
    });

    const handleSearchInput = (value) => {
        searchQuery = value.trim().toLowerCase();
        if (desktopSearch && desktopSearch.value !== value) desktopSearch.value = value;
        if (mobileSearch && mobileSearch.value !== value) mobileSearch.value = value;
        applyFilters();
    };

    desktopSearch?.addEventListener('input', (e) => handleSearchInput(e.target.value));
    mobileSearch?.addEventListener('input', (e) => handleSearchInput(e.target.value));

    const handleSearchFormSubmit = (e) => {
        if (document.getElementById('katalog')) {
            e.preventDefault();
            document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
        }
    };

    document.getElementById('navbar-search-form')?.addEventListener('submit', handleSearchFormSubmit);
    document.getElementById('mobile-search-form')?.addEventListener('submit', handleSearchFormSubmit);

    resetFilterBtn?.addEventListener('click', () => {
        activeBrand = 'all';
        activeGender = 'all';
        activeCategory = 'all';
        activeSort = 'featured';
        onlyInStock = false;
        searchQuery = '';
        if (genderSelect) genderSelect.value = 'all';
        if (sortSelect) sortSelect.value = 'featured';
        if (inStockCheckbox) inStockCheckbox.checked = false;
        if (desktopSearch) desktopSearch.value = '';
        if (mobileSearch) mobileSearch.value = '';
        syncCategoryButtons();
        syncBrandButtons();
        applyFilters();
    });

    syncCategoryButtons();
    syncBrandButtons();
    applyFilters();
};

const initProductVariants = () => {
    // Product Detail Variant Selector Sync
    const detailMainImage = document.getElementById('detail-main-image');
    const detailPriceEl = document.getElementById('selected-variant-price');
    const detailSummaryEl = document.getElementById('selected-variant-summary');
    const detailQtyInput = document.getElementById('quantity');
    const detailAddBtn = document.getElementById('detail-add-to-cart-btn');
    const galleryThumbs = document.querySelectorAll('[data-gallery-thumb]');

    const syncDetailImage = (imageUrl) => {
        if (!imageUrl || !detailMainImage) return;
        detailMainImage.src = imageUrl;
        galleryThumbs.forEach((thumb) => {
            const matches = thumb.dataset.galleryThumb === imageUrl;
            thumb.classList.toggle('border-stadium', matches);
            thumb.classList.toggle('border-sand', !matches);
        });
    };

    galleryThumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            syncDetailImage(thumb.dataset.galleryThumb || '');
        });
    });

    document.querySelectorAll('[data-variant-option]').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (!radio.checked) return;

            const price = Number(radio.dataset.variantPrice || 0);
            const size = radio.dataset.variantSize || '';
            const color = radio.dataset.variantColor || '';
            const stock = Number(radio.dataset.variantStock || 0);
            const image = radio.dataset.variantImage || '';

            syncDetailImage(image);

            if (detailPriceEl) {
                detailPriceEl.textContent = formatIdr(price);
            }
            if (detailSummaryEl) {
                detailSummaryEl.textContent = `Ukuran: ${size} · Warna: ${color} · Stok: ${stock}`;
            }
            if (detailQtyInput) {
                detailQtyInput.max = String(Math.max(1, stock));
                if (Number(detailQtyInput.value) > stock && stock > 0) {
                    detailQtyInput.value = String(stock);
                }
            }
            if (detailAddBtn) {
                detailAddBtn.disabled = stock <= 0;
            }

            document.querySelectorAll('[data-detail-color-swatch]').forEach((swatch) => {
                const sameColor = (swatch.dataset.colorName || '').toLowerCase() === color.toLowerCase();
                swatch.setAttribute('aria-pressed', String(sameColor));
                swatch.classList.toggle('border-stadium', sameColor);
                swatch.classList.toggle('bg-stadium', sameColor);
                swatch.classList.toggle('text-white', sameColor);
                swatch.classList.toggle('border-sand', !sameColor);
                swatch.classList.toggle('bg-canvas', !sameColor);
                swatch.classList.toggle('text-stadium', !sameColor);
            });
        });
    });

    document.querySelectorAll('[data-detail-color-swatch]').forEach((swatch) => {
        swatch.addEventListener('click', () => {
            const targetId = swatch.dataset.detailColorSwatch;
            const targetRadio = Array.from(document.querySelectorAll('[data-variant-option]')).find(
                (radio) => radio.value === targetId || (radio.dataset.variantColor || '').toLowerCase() === (swatch.dataset.colorName || '').toLowerCase(),
            );
            if (targetRadio && !targetRadio.disabled) {
                targetRadio.checked = true;
                targetRadio.dispatchEvent(new Event('change'));
            }
        });
    });

    // Quantity Stepper on Product Detail
    const qtyDec = document.getElementById('qty-decrease');
    const qtyInc = document.getElementById('qty-increase');
    if (detailQtyInput && qtyDec && qtyInc) {
        qtyDec.addEventListener('click', () => {
            const min = Number(detailQtyInput.min || 1);
            const val = Number(detailQtyInput.value || 1);
            if (val > min) detailQtyInput.value = String(val - 1);
        });
        qtyInc.addEventListener('click', () => {
            const max = Number(detailQtyInput.max || 99);
            const val = Number(detailQtyInput.value || 1);
            if (val < max) detailQtyInput.value = String(val + 1);
        });
    }

    // Interactive Star Rating Picker in Product Detail Review Form
    const ratingInput = document.getElementById('review-rating-input');
    const starButtons = document.querySelectorAll('[data-star-rating]');
    if (ratingInput && starButtons.length > 0) {
        const paintStars = (rating) => {
            starButtons.forEach((btn) => {
                const value = Number(btn.dataset.starRating || 0);
                btn.classList.toggle('text-track', value <= rating);
                btn.classList.toggle('text-sand', value > rating);
            });
        };

        paintStars(Number(ratingInput.value || 5));
        starButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const val = Number(btn.dataset.starRating || 5);
                ratingInput.value = String(val);
                paintStars(val);
            });
        });
    }

    // Product Card Quick Variant & Color Swatch Selection
    const applyCardVariantSelection = (card, sourceBtn) => {
        if (!card || !sourceBtn) return;

        const variantId = sourceBtn.dataset.variantId || '';
        const price = Number(sourceBtn.dataset.variantPrice || 0);
        const stock = Number(sourceBtn.dataset.variantStock || 0);
        const color = sourceBtn.dataset.variantColor || '';
        const image = sourceBtn.dataset.variantImage || '';

        const cardImg = card.querySelector('[data-card-image]');
        if (cardImg && image) {
            cardImg.src = image;
        }

        card.querySelectorAll('[data-card-variant-btn]').forEach((chip) => {
            const isSelected = chip.dataset.variantId === variantId;
            chip.setAttribute('aria-pressed', String(isSelected));
            chip.classList.toggle('border-stadium', isSelected);
            chip.classList.toggle('bg-stadium', isSelected);
            chip.classList.toggle('text-white', isSelected);
            chip.classList.toggle('border-sand', !isSelected);
            chip.classList.toggle('bg-canvas', !isSelected);
        });

        card.querySelectorAll('[data-card-color-swatch]').forEach((swatch) => {
            const isSameColor = (swatch.dataset.variantColor || '').toLowerCase() === color.toLowerCase();
            swatch.setAttribute('aria-pressed', String(isSameColor));
            swatch.classList.toggle('ring-2', isSameColor);
            swatch.classList.toggle('ring-stadium', isSameColor);
            swatch.classList.toggle('ring-offset-1', isSameColor);
            swatch.classList.toggle('scale-105', isSameColor);
            swatch.classList.toggle('opacity-80', !isSameColor);
        });

        const priceEl = card.querySelector('[data-card-price]');
        if (priceEl) {
            priceEl.textContent = formatIdr(price);
        }

        const colorEl = card.querySelector('[data-card-color]');
        if (colorEl && color) {
            colorEl.textContent = color;
        }

        const stockEl = card.querySelector('[data-card-stock]');
        if (stockEl) {
            const isEn = isEnglishLocale();
            stockEl.textContent = stock > 0
                ? `${isEn ? 'Stock' : 'Stok'} ${stock}`
                : (isEn ? 'Out of Stock' : 'Habis');
            stockEl.classList.toggle('text-emerald-700', stock > 0);
            stockEl.classList.toggle('text-track', stock <= 0);
        }

        const hiddenInput = card.querySelector('[data-card-variant-input]');
        if (hiddenInput) {
            hiddenInput.value = variantId;
        }

        const addBtn = card.querySelector('[data-card-add-btn]');
        if (addBtn) {
            addBtn.disabled = stock <= 0;
        }
    };

    document.querySelectorAll('[data-card-variant-btn], [data-card-color-swatch]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyCardVariantSelection(btn.closest('[data-product-card]'), btn);
        });
    });

    // Quick View Modal ditangani oleh Vue SFC (QuickViewModal.vue)
};

const initCheckoutPreview = () => {
    const checkoutForm = document.getElementById('checkout-form');
    if (!checkoutForm) return;

    const subtotal = Number(checkoutForm.dataset.subtotal || 0);
    const billableKg = Number(checkoutForm.dataset.billableKg || 1);
    const rates = JSON.parse(checkoutForm.dataset.rates || '{}');
    const vouchers = JSON.parse(checkoutForm.dataset.vouchers || '[]');

    const courierSelect = document.getElementById('courier');
    const serviceSelect = document.getElementById('service_type');
    const voucherInput = document.getElementById('voucher_code');
    const voucherHint = document.getElementById('voucher-live-feedback');
    const courierLabel = document.getElementById('summary-courier-label');
    const shippingCostEl = document.getElementById('summary-shipping-cost');
    const discountRow = document.getElementById('summary-discount-row');
    const discountEl = document.getElementById('summary-discount-amount');
    const totalEl = document.getElementById('summary-total-amount');
    const addressInput = document.getElementById('checkout-address-id');

    document.querySelectorAll('[data-checkout-address-radio]').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (radio.checked && addressInput) {
                addressInput.value = radio.value;
            }
        });
    });

    const computeVoucherDiscount = () => {
        const rawCode = (voucherInput?.value || '').trim().toUpperCase();
        if (!rawCode) {
            if (voucherHint) {
                voucherHint.textContent = '';
                voucherHint.className = 'mt-1.5 font-mono text-[11px] hidden';
            }
            return 0;
        }

        const matched = vouchers.find((v) => String(v.code || '').toUpperCase() === rawCode);
        if (!matched) {
            if (voucherHint) {
                voucherHint.textContent = 'Kode tidak terdaftar (atau cek saat submit).';
                voucherHint.className = 'mt-1.5 font-mono text-[11px] text-amber-700';
            }
            return 0;
        }

        const minPurchase = Number(matched.min_purchase || 0);
        if (subtotal < minPurchase) {
            if (voucherHint) {
                voucherHint.textContent = `Minimal belanja ${formatIdr(minPurchase)} untuk kode ${matched.code}.`;
                voucherHint.className = 'mt-1.5 font-mono text-[11px] text-track';
            }
            return 0;
        }

        const discount = matched.discount_type === 'percentage'
            ? Math.round((subtotal * Number(matched.discount_value || 0)) / 100)
            : Number(matched.discount_value || 0);

        if (voucherHint) {
            voucherHint.textContent = `Voucher ${matched.code} aktif · Hemat ${formatIdr(discount)}!`;
            voucherHint.className = 'mt-1.5 font-mono text-[11px] font-bold text-emerald-700';
        }

        return Math.min(subtotal, discount);
    };

    const updateCheckoutSummary = () => {
        const courier = courierSelect?.value || 'JNE';
        const service = serviceSelect?.value || 'REG';
        const rate = rates[courier]?.[service] ?? 15000;
        const shippingCost = billableKg * rate;
        const discount = computeVoucherDiscount();
        const total = Math.max(0, subtotal + shippingCost - discount);

        if (courierLabel) courierLabel.textContent = `${courier} ${service}`;
        if (shippingCostEl) shippingCostEl.textContent = formatIdr(shippingCost);
        if (discountRow && discountEl) {
            discountRow.classList.toggle('hidden', discount <= 0);
            discountEl.textContent = '-' + formatIdr(discount);
        }
        if (totalEl) totalEl.textContent = formatIdr(total);
    };

    courierSelect?.addEventListener('change', updateCheckoutSummary);
    serviceSelect?.addEventListener('change', updateCheckoutSummary);
    voucherInput?.addEventListener('input', updateCheckoutSummary);

    document.querySelectorAll('[data-apply-voucher]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!voucherInput) return;
            voucherInput.value = btn.dataset.applyVoucher || '';
            updateCheckoutSummary();
            showToast(`Voucher ${voucherInput.value} diterapkan`);
        });
    });

    updateCheckoutSummary();
};

const initClipboardCopy = () => {
    document.querySelectorAll('[data-copy-voucher], [data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.dataset.copyVoucher || btn.dataset.copyText || '';
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                const original = btn.textContent;
                if (btn.hasAttribute('data-copy-voucher')) {
                    btn.textContent = `Tersalin: ${text}`;
                    setTimeout(() => {
                        btn.textContent = original;
                    }, 1800);
                }
                showToast(isEnglishLocale() ? `Copied: ${text}` : `Berhasil disalin: ${text}`);
            } catch {
                showToast(isEnglishLocale() ? 'Failed to copy to clipboard' : 'Gagal menyalin ke clipboard', 'error');
            }
        });
    });
};

const initNewsletter = () => {
    const newsletterForm = document.getElementById('newsletter-form');
    const newsletterEmail = document.getElementById('newsletter-email');
    const newsletterFeedback = document.getElementById('newsletter-feedback');

    newsletterForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!newsletterEmail?.value) return;
        const email = newsletterEmail.value;
        const isEn = isEnglishLocale();
        if (newsletterFeedback) {
            newsletterFeedback.textContent = isEn
                ? `Podium Club newsletter active for ${email}.`
                : `Buletin Podium Club aktif untuk ${email}.`;
            newsletterFeedback.classList.remove('hidden');
        }
        showToast(isEn ? `Newsletter active for ${email}` : `Langganan buletin aktif untuk ${email}`);
        newsletterEmail.value = '';
    });
};

const initVueApps = () => {
    const quickViewEl = document.getElementById('quick-view-modal');
    if (quickViewEl) {
        createApp(QuickViewModal, {
            cartUrl: quickViewEl.dataset.cartUrl || '/cart',
            loginUrl: quickViewEl.dataset.loginUrl || '/login',
            isAuthenticated: quickViewEl.dataset.authenticated === '1',
            csrfToken: quickViewEl.dataset.csrf || '',
            locale: quickViewEl.dataset.locale || document.documentElement.lang || 'id',
        }).mount(quickViewEl);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    initAlerts();
    initNavigation();
    initCarousels();
    initCartDrawer();
    initAdminSidebar();
    initAdminTools();
    initPasswordToggles();
    initCatalogFilters();
    initProductVariants();
    initCheckoutPreview();
    initClipboardCopy();
    initNewsletter();
    initVueApps();
});
