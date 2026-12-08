const CART_KEY = 'sapi_murah_cart_v1';
const THEME_KEY = 'sapi_murah_theme';

function formatRupiah(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(amount || 0));
}

function getCatalogMap() {
    const raw = document.getElementById('qurban-catalog-data')?.textContent;
    if (!raw) return {};
    try {
        const list = JSON.parse(raw);
        return Object.fromEntries(list.map((item) => [item.id, item]));
    } catch {
        return {};
    }
}

function getZoneMap() {
    const raw = document.getElementById('qurban-zones-data')?.textContent;
    if (!raw) return {};
    try {
        const list = JSON.parse(raw);
        return Object.fromEntries(list.map((z) => [z.zone, z]));
    } catch {
        return {};
    }
}

function getStoreWhatsApp() {
    const raw = document.getElementById('qurban-store-data')?.textContent;
    if (!raw) return '6281200000000';
    try {
        return JSON.parse(raw)?.whatsapp || '6281200000000';
    } catch {
        return '6281200000000';
    }
}

function buildStaticReceipt(payload, catalogMap, zoneMap) {
    const name = String(payload.customer_name || '').trim();
    const phone = String(payload.customer_phone || '').trim();
    const zoneName = String(payload.delivery_zone || '').trim();
    const slot = String(payload.delivery_slot || '').trim();
    const address = String(payload.delivery_address || '').trim();
    const shahibul = String(payload.shahibul_names || '').trim();

    if (name.length < 3) {
        throw new Error('Nama pemesan minimal 3 karakter.');
    }
    if (!/^[0-9+\-\s]{9,18}$/.test(phone)) {
        throw new Error('Format nomor WhatsApp tidak valid (gunakan 9 sampai 18 digit angka).');
    }
    if (address.length < 10) {
        throw new Error('Alamat pengiriman minimal 10 karakter agar armada mudah menemukan lokasi.');
    }

    const lineItems = [];
    let subtotal = 0;
    for (const item of payload.items || []) {
        const cow = catalogMap[item.id];
        if (!cow) continue;
        const qty = Math.max(1, Math.min(20, Number(item.qty || 1)));
        const lineTotal = cow.price * qty;
        subtotal += lineTotal;
        lineItems.push({
            id: cow.id,
            name: cow.name,
            weight_range: `${cow.weight_min}-${cow.weight_max} kg`,
            unit_price: cow.price,
            qty,
            line_total: lineTotal,
        });
    }

    if (lineItems.length === 0) {
        throw new Error('Item sapi yang dipilih tidak ditemukan di katalog.');
    }

    const shippingFee = zoneMap[zoneName]?.fee || 0;
    const grandTotal = subtotal + shippingFee;
    const randomCode = Math.random().toString(36).slice(2, 7).toUpperCase();
    const reference = `SM-${new Date().getFullYear()}-${randomCode}`;

    const lines = [
        `Assalamualaikum admin Sapi Murah, saya ingin konfirmasi pemesanan qurban (${reference}):`,
        `Pemesan: ${name} (${phone})`,
        `Jadwal antar: ${slot} - ${zoneName}`,
        `Alamat: ${address}`,
        '',
        'Daftar Sapi:',
        ...lineItems.map((i) => `- ${i.name} (${i.weight_range}) x${i.qty} = ${formatRupiah(i.line_total)}`),
    ];
    if (shahibul) {
        lines.push('', `Atas nama shahibul qurban: ${shahibul}`);
    }
    lines.push('', `Estimasi Total: ${formatRupiah(grandTotal)}`);

    const waNumber = getStoreWhatsApp();
    return {
        reference,
        customer_name: name,
        customer_phone: phone,
        delivery_zone: zoneName,
        delivery_slot: slot,
        delivery_address: address,
        shahibul_names: shahibul,
        items: lineItems,
        subtotal,
        shipping_fee: shippingFee,
        grand_total: grandTotal,
        whatsapp_url: `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`,
    };
}

function readCart() {
    try {
        const saved = localStorage.getItem(CART_KEY);
        const parsed = saved ? JSON.parse(saved) : [];
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [];
    }
}

function writeCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
}

function initThemeToggle() {
    const toggleBtn = document.getElementById('theme-toggle');
    if (!toggleBtn) return;

    const label = toggleBtn.querySelector('[data-theme-label]');
    const syncLabel = () => {
        const isDark = document.documentElement.classList.contains('dark');
        toggleBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        if (label) {
            label.textContent = isDark ? 'Mode Siang' : 'Mode Malam';
        }
    };

    syncLabel();

    toggleBtn.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
        syncLabel();
    });
}

function initMobileNav() {
    const openBtn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('mobile-menu-close');
    if (!openBtn || !menu) return;

    const closeMenu = () => {
        menu.classList.add('hidden');
        openBtn.setAttribute('aria-expanded', 'false');
        openBtn.focus();
    };

    openBtn.addEventListener('click', () => {
        const isHidden = menu.classList.toggle('hidden');
        openBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        if (!isHidden && closeBtn) {
            closeBtn.focus();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', closeMenu);
    }

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            openBtn.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.classList.contains('hidden')) {
            closeMenu();
        }
    });
}

function initCatalogFilters() {
    const grid = document.getElementById('catalog-grid');
    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('[data-cattle-card]'));
    const breedButtons = Array.from(document.querySelectorAll('[data-breed-filter]'));
    const searchInput = document.getElementById('catalog-search');
    const weightSelect = document.getElementById('catalog-weight-filter');
    const sortSelect = document.getElementById('catalog-sort');
    const emptyBox = document.getElementById('catalog-empty');
    const statusBar = document.getElementById('catalog-status');
    const countLabel = document.getElementById('catalog-count');
    const resetButtons = Array.from(document.querySelectorAll('[data-reset-filters]'));

    let activeBreed = 'Semua';

    const applyFilters = () => {
        if (statusBar) {
            statusBar.textContent = 'Memperbarui daftar sapi qurban...';
            statusBar.classList.remove('hidden');
        }

        const query = (searchInput?.value || '').trim().toLowerCase();
        const weightBand = weightSelect?.value || 'semua';
        const sortBy = sortSelect?.value || 'rekomendasi';

        const visible = [];
        cards.forEach((card) => {
            const breed = (card.dataset.breed || '').toLowerCase();
            const searchHaystack = (card.dataset.search || '').toLowerCase();
            const wMax = Number(card.dataset.weightMax || 0);
            const wMin = Number(card.dataset.weightMin || 0);

            const matchBreed = activeBreed === 'Semua' || breed === activeBreed.toLowerCase();
            const matchQuery = query === '' || searchHaystack.includes(query);

            let matchWeight = true;
            if (weightBand === 'ringan') matchWeight = wMax <= 300;
            if (weightBand === 'menengah') matchWeight = wMax > 300 && wMin < 450;
            if (weightBand === 'jumbo') matchWeight = wMin >= 410;

            const isMatch = matchBreed && matchQuery && matchWeight;
            card.classList.toggle('hidden', !isMatch);
            if (isMatch) visible.push(card);
        });

        visible.sort((a, b) => {
            if (sortBy === 'termurah') return Number(a.dataset.price) - Number(b.dataset.price);
            if (sortBy === 'termahal') return Number(b.dataset.price) - Number(a.dataset.price);
            if (sortBy === 'terberat') return Number(b.dataset.weightMax) - Number(a.dataset.weightMax);
            if (sortBy === 'terkecil') return Number(a.dataset.weightMin) - Number(b.dataset.weightMin);
            return Number(a.dataset.order) - Number(b.dataset.order);
        });

        visible.forEach((card) => grid.appendChild(card));

        if (countLabel) {
            countLabel.textContent = `${visible.length} ekor ditampilkan`;
        }
        if (emptyBox) {
            emptyBox.classList.toggle('hidden', visible.length > 0);
        }
        if (statusBar) {
            window.setTimeout(() => {
                statusBar.classList.add('hidden');
            }, 140);
        }
    };

    breedButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeBreed = btn.dataset.breedFilter || 'Semua';
            breedButtons.forEach((b) => {
                const selected = b === btn;
                b.setAttribute('aria-pressed', selected ? 'true' : 'false');
                b.classList.toggle('btn-primary', selected);
                b.classList.toggle('btn-outline', !selected);
            });
            applyFilters();
        });
    });

    searchInput?.addEventListener('input', applyFilters);
    weightSelect?.addEventListener('change', applyFilters);
    sortSelect?.addEventListener('change', applyFilters);

    resetButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeBreed = 'Semua';
            if (searchInput) searchInput.value = '';
            if (weightSelect) weightSelect.value = 'semua';
            if (sortSelect) sortSelect.value = 'rekomendasi';
            breedButtons.forEach((b) => {
                const isAll = b.dataset.breedFilter === 'Semua';
                b.setAttribute('aria-pressed', isAll ? 'true' : 'false');
                b.classList.toggle('btn-primary', isAll);
                b.classList.toggle('btn-outline', !isAll);
            });
            applyFilters();
        });
    });

    // Quick hero budget/weight finder
    const heroFinder = document.getElementById('hero-quick-finder');
    if (heroFinder) {
        heroFinder.addEventListener('submit', (event) => {
            event.preventDefault();
            const budget = document.getElementById('quick-budget')?.value || 'semua';
            const mode = document.getElementById('quick-mode')?.value || 'sendiri';

            if (weightSelect) {
                weightSelect.value = budget;
            }
            if (sortSelect && mode === 'patungan') {
                sortSelect.value = 'terberat';
            }
            applyFilters();
            document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
        });
    }
}

function initPatunganCalculator(catalogMap, openCartWithItem) {
    const cattleSelect = document.getElementById('patungan-cattle');
    const peopleRange = document.getElementById('patungan-people');
    const peopleOutput = document.getElementById('patungan-people-value');
    const operationalInput = document.getElementById('patungan-operational');
    const perPersonEl = document.getElementById('patungan-per-person');
    const totalEl = document.getElementById('patungan-total');
    const carcassEl = document.getElementById('patungan-carcass');
    const addBtn = document.getElementById('patungan-add-btn');

    if (!cattleSelect || !peopleRange || !perPersonEl) return;

    const recalculate = () => {
        const cow = catalogMap[cattleSelect.value];
        if (!cow) return;
        const people = Math.max(1, Math.min(7, Number(peopleRange.value || 7)));
        const operational = Math.max(0, Number(operationalInput?.value || 0));
        const grandTotal = cow.price + operational;
        const perPerson = Math.ceil(grandTotal / people);

        if (peopleOutput) peopleOutput.textContent = `${people} orang`;
        perPersonEl.textContent = formatRupiah(perPerson);
        if (totalEl) totalEl.textContent = formatRupiah(grandTotal);
        if (carcassEl) carcassEl.textContent = cow.carcass_estimate_kg;
    };

    cattleSelect.addEventListener('change', recalculate);
    peopleRange.addEventListener('input', recalculate);
    operationalInput?.addEventListener('input', recalculate);
    recalculate();

    addBtn?.addEventListener('click', () => {
        const cow = catalogMap[cattleSelect.value];
        if (!cow) return;
        const people = Math.max(1, Math.min(7, Number(peopleRange.value || 7)));
        const shahibulField = document.getElementById('checkout-shahibul');
        if (shahibulField && !shahibulField.value.trim()) {
            shahibulField.value = `Patungan ${people} orang (isi ${people} nama pekurban)`;
        }
        openCartWithItem(cow.id);
    });
}

function initCartAndCheckout(catalogMap, zoneMap) {
    const drawer = document.getElementById('cart-drawer');
    const openBtns = Array.from(document.querySelectorAll('[data-open-cart]'));
    const closeBtn = document.getElementById('cart-close-btn');
    const badgeEls = Array.from(document.querySelectorAll('[data-cart-count]'));
    const itemsContainer = document.getElementById('cart-items-list');
    const emptyState = document.getElementById('cart-empty-state');
    const summaryBox = document.getElementById('cart-summary-box');
    const subtotalEl = document.getElementById('cart-subtotal');
    const shippingEl = document.getElementById('cart-shipping');
    const grandTotalEl = document.getElementById('cart-grand-total');
    const zoneSelect = document.getElementById('checkout-zone');
    const checkoutForm = document.getElementById('checkout-form');
    const submitBtn = document.getElementById('checkout-submit-btn');
    const errorBanner = document.getElementById('checkout-error-banner');
    const receiptModal = document.getElementById('receipt-container');

    if (!drawer) return;

    let lastTrigger = null;

    const getTotals = (cart) => {
        const subtotal = cart.reduce((sum, entry) => {
            const cow = catalogMap[entry.id];
            return sum + (cow ? cow.price * entry.qty : 0);
        }, 0);
        const zoneName = zoneSelect?.value || '';
        const shipping = cart.length > 0 ? (zoneMap[zoneName]?.fee || 0) : 0;
        return { subtotal, shipping, grandTotal: subtotal + shipping };
    };

    const renderCart = () => {
        const cart = readCart().filter((entry) => Boolean(catalogMap[entry.id]));
        writeCart(cart);

        const totalQty = cart.reduce((sum, entry) => sum + entry.qty, 0);
        badgeEls.forEach((badge) => {
            badge.textContent = String(totalQty);
        });

        if (!itemsContainer) return;
        itemsContainer.innerHTML = '';

        const hasItems = cart.length > 0;
        if (emptyState) emptyState.classList.toggle('hidden', hasItems);
        if (summaryBox) summaryBox.classList.toggle('hidden', !hasItems);
        if (checkoutForm) checkoutForm.classList.toggle('hidden', !hasItems);

        if (!hasItems) return;

        cart.forEach((entry) => {
            const cow = catalogMap[entry.id];
            const row = document.createElement('div');
            row.className = 'surface-alt rounded-lg p-3 flex flex-col gap-2';

            const top = document.createElement('div');
            top.className = 'flex items-start justify-between gap-2';

            const info = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'font-semibold text-sm';
            title.textContent = cow.name;
            const meta = document.createElement('p');
            meta.className = 'text-xs';
            meta.style.color = 'var(--ink-muted)';
            meta.textContent = `${cow.weight_min}-${cow.weight_max} kg | ${formatRupiah(cow.price)}`;
            info.append(title, meta);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'text-xs underline px-2 py-1 rounded tap-target';
            removeBtn.textContent = 'Hapus';
            removeBtn.setAttribute('aria-label', `Hapus ${cow.name} dari daftar`);
            removeBtn.addEventListener('click', () => {
                writeCart(readCart().filter((i) => i.id !== entry.id));
                renderCart();
            });

            top.append(info, removeBtn);

            const bottom = document.createElement('div');
            bottom.className = 'flex items-center justify-between gap-3';

            const qtyControls = document.createElement('div');
            qtyControls.className = 'inline-flex items-center gap-2';

            const minusBtn = document.createElement('button');
            minusBtn.type = 'button';
            minusBtn.className = 'btn-outline rounded px-3 py-1.5 text-sm font-semibold tap-target';
            minusBtn.textContent = '-';
            minusBtn.setAttribute('aria-label', `Kurangi jumlah ${cow.name}`);
            minusBtn.addEventListener('click', () => {
                const updated = readCart()
                    .map((i) => (i.id === entry.id ? { ...i, qty: i.qty - 1 } : i))
                    .filter((i) => i.qty > 0);
                writeCart(updated);
                renderCart();
            });

            const qtyText = document.createElement('span');
            qtyText.className = 'tabular-nums font-semibold text-sm min-w-[2.5rem] text-center';
            qtyText.textContent = `${entry.qty} ekor`;

            const plusBtn = document.createElement('button');
            plusBtn.type = 'button';
            plusBtn.className = 'btn-outline rounded px-3 py-1.5 text-sm font-semibold tap-target';
            plusBtn.textContent = '+';
            plusBtn.setAttribute('aria-label', `Tambah jumlah ${cow.name}`);
            plusBtn.addEventListener('click', () => {
                const updated = readCart().map((i) =>
                    i.id === entry.id ? { ...i, qty: Math.min(20, i.qty + 1) } : i
                );
                writeCart(updated);
                renderCart();
            });

            qtyControls.append(minusBtn, qtyText, plusBtn);

            const lineTotal = document.createElement('p');
            lineTotal.className = 'tabular-nums font-bold text-sm';
            lineTotal.textContent = formatRupiah(cow.price * entry.qty);

            bottom.append(qtyControls, lineTotal);
            row.append(top, bottom);
            itemsContainer.appendChild(row);
        });

        const { subtotal, shipping, grandTotal } = getTotals(cart);
        if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
        if (shippingEl) shippingEl.textContent = shipping === 0 ? 'Gratis' : formatRupiah(shipping);
        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(grandTotal);
    };

    const openDrawer = (triggerEl = null) => {
        lastTrigger = triggerEl || document.activeElement;
        renderCart();
        drawer.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        closeBtn?.focus();
    };

    const closeDrawer = () => {
        drawer.classList.add('hidden');
        document.body.style.overflow = '';
        if (lastTrigger && typeof lastTrigger.focus === 'function') {
            lastTrigger.focus();
        }
    };

    const addItem = (id, triggerEl = null) => {
        if (!catalogMap[id]) return;
        const cart = readCart();
        const existing = cart.find((i) => i.id === id);
        if (existing) {
            existing.qty = Math.min(20, existing.qty + 1);
        } else {
            cart.push({ id, qty: 1 });
        }
        writeCart(cart);
        openDrawer(triggerEl);
    };

    openBtns.forEach((btn) => btn.addEventListener('click', () => openDrawer(btn)));
    closeBtn?.addEventListener('click', closeDrawer);
    drawer.addEventListener('click', (event) => {
        if (event.target === drawer) closeDrawer();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });

    document.querySelectorAll('[data-add-cattle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            addItem(btn.dataset.addCattle, btn);
        });
    });

    document.getElementById('cart-browse-btn')?.addEventListener('click', () => {
        closeDrawer();
    });

    zoneSelect?.addEventListener('change', renderCart);

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (errorBanner) {
                errorBanner.classList.add('hidden');
                errorBanner.textContent = '';
            }

            const cart = readCart();
            if (cart.length === 0) {
                if (errorBanner) {
                    errorBanner.textContent = 'Daftar sapi masih kosong. Pilih minimal 1 ekor sapi terlebih dahulu.';
                    errorBanner.classList.remove('hidden');
                }
                return;
            }

            const formData = new FormData(checkoutForm);
            const payload = {
                customer_name: formData.get('customer_name'),
                customer_phone: formData.get('customer_phone'),
                delivery_zone: formData.get('delivery_zone'),
                delivery_slot: formData.get('delivery_slot'),
                delivery_address: formData.get('delivery_address'),
                shahibul_names: formData.get('shahibul_names'),
                items: cart.map((i) => ({ id: i.id, qty: i.qty })),
            };

            const originalText = submitBtn?.textContent || '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses ringkasan pesanan...';
            }

            try {
                let receiptData;
                if (document.documentElement.dataset.staticExport === 'true') {
                    receiptData = buildStaticReceipt(payload, catalogMap, zoneMap);
                } else {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const response = await fetch(checkoutForm.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await response.json();
                    if (!response.ok) {
                        const firstError = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                        throw new Error(firstError || 'Data pesanan belum lengkap. Periksa kembali kolom formulir.');
                    }
                    receiptData = data.receipt;
                }

                renderReceipt(receiptModal, receiptData);
                writeCart([]);
                renderCart();
                closeDrawer();
                receiptModal?.scrollIntoView({ behavior: 'smooth' });
            } catch (err) {
                if (errorBanner) {
                    errorBanner.textContent = err.message || 'Gagal memproses ringkasan pesanan. Coba lagi.';
                    errorBanner.classList.remove('hidden');
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            }
        });
    }

    renderCart();
    return { addItem };
}

function renderReceipt(container, receipt) {
    if (!container || !receipt) return;
    container.classList.remove('hidden');

    const refEl = container.querySelector('[data-receipt-ref]');
    const metaEl = container.querySelector('[data-receipt-meta]');
    const itemsEl = container.querySelector('[data-receipt-items]');
    const totalEl = container.querySelector('[data-receipt-total]');
    const waLink = container.querySelector('[data-receipt-wa]');

    if (refEl) refEl.textContent = receipt.reference;
    if (metaEl) {
        metaEl.textContent = `${receipt.customer_name} (${receipt.customer_phone}) | ${receipt.delivery_slot} | ${receipt.delivery_zone}`;
    }
    if (itemsEl) {
        itemsEl.innerHTML = '';
        receipt.items.forEach((item) => {
            const li = document.createElement('li');
            li.className = 'flex justify-between gap-2 text-sm py-1 border-b';
            li.style.borderColor = 'var(--border)';
            const left = document.createElement('span');
            left.textContent = `${item.name} (${item.weight_range}) x ${item.qty}`;
            const right = document.createElement('span');
            right.className = 'tabular-nums font-semibold';
            right.textContent = formatRupiah(item.line_total);
            li.append(left, right);
            itemsEl.appendChild(li);
        });
    }
    if (totalEl) totalEl.textContent = formatRupiah(receipt.grand_total);
    if (waLink) waLink.href = receipt.whatsapp_url;
}

document.addEventListener('DOMContentLoaded', () => {
    const catalogMap = getCatalogMap();
    const zoneMap = getZoneMap();
    initThemeToggle();
    initMobileNav();
    initCatalogFilters();
    const cartApi = initCartAndCheckout(catalogMap, zoneMap);
    initPatunganCalculator(catalogMap, (id) => cartApi?.addItem(id));
});
