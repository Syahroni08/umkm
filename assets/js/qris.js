/* ==================== PEMBAYARAN & UPLOAD FOTO QRIS ==================== */
let qrisCart = {};

function renderQrisProducts() {
    const container = document.getElementById('qrisProductList');
    if (!container) return;
    container.innerHTML = appState.products.map((product) => {
        const stock = Number(product.stock) || 0;
        const qty = Math.min(stock, Number(qrisCart[product.id]) || 0);
        if (qty === 0) delete qrisCart[product.id];
        else qrisCart[product.id] = qty;
        return `<div class="qris-product-row">
            <div class="qris-product-info"><strong>${escapeHtml(product.name)}</strong><small>${formatRupiah(product.sell_price)} · Stok ${stock}</small></div>
            <div class="qris-qty-control">
                <button type="button" onclick="changeQrisQty(${Number(product.id)}, -1)" aria-label="Kurangi">−</button>
                <span>${qty}</span>
                <button type="button" onclick="changeQrisQty(${Number(product.id)}, 1)" aria-label="Tambah" ${qty >= stock ? 'disabled' : ''}>+</button>
            </div>
        </div>`;
    }).join('') || '<small class="field-hint">Belum ada produk. Tambahkan produk terlebih dahulu.</small>';
    updateQrisDisplay();
}

function changeQrisQty(productId, delta) {
    const product = appState.products.find((item) => Number(item.id) === productId);
    if (!product) return;
    const next = Math.max(0, Math.min(Number(product.stock) || 0, (Number(qrisCart[productId]) || 0) + delta));
    if (next === 0) delete qrisCart[productId];
    else qrisCart[productId] = next;
    renderQrisProducts();
}

function getQrisCartItems() {
    return Object.entries(qrisCart)
        .filter(([, qty]) => Number(qty) > 0)
        .map(([product_id, qty]) => ({ product_id: Number(product_id), qty: Number(qty) }));
}

function getQrisCartTotal() {
    return getQrisCartItems().reduce((total, item) => {
        const product = appState.products.find((p) => Number(p.id) === item.product_id);
        return total + (Number(product?.sell_price) || 0) * item.qty;
    }, 0);
}

async function handleQrisFileUpload(inputEl) {
    if (!inputEl.files || !inputEl.files[0]) return;

    const file = inputEl.files[0];
    const fd = new FormData();
    fd.append('action', 'upload_qris');
    fd.append('qris_file', file);

    showToast('Mengunggah foto QRIS...');

    try {
        const res = await fetch('api/handler.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        appState.settings.qris_image = data.qris_image;
        renderQrisImageBox(data.qris_image);
        showToast(data.message);
    } catch (err) {
        showToast(err.message);
    } finally {
        inputEl.value = '';
    }
}

function renderQrisImageBox(imgPath) {
    const wrapper = document.getElementById('qrisConfirmImageBox');
    if (!wrapper) return;

    if (imgPath) {
        const bustUrl = imgPath + '?v=' + Date.now();
        wrapper.innerHTML = `<img src="${bustUrl}" alt="QRIS Toko" id="qrisUploadedImg" class="qris-uploaded-img">`;
    } else {
        wrapper.innerHTML = `
            <div class="qris-empty-placeholder" id="qrisEmptyState">
                <span>Belum ada foto QRIS</span>
                <small>Unggah foto QRIS dari galeri HP Anda</small>
            </div>
        `;
    }
}

function resetQris() {
    qrisCart = {};
    document.getElementById('qrisNoteInput').value = '';
    document.getElementById('paymentMethodQris').checked = true;
    updatePaymentMode();
    renderQrisProducts();
    updateQrisDisplay();
    cancelQrisConfirm();
}

function updatePaymentMode() {
    const method = document.querySelector('input[name="checkout_payment_method"]:checked')?.value || 'QRIS';
    const button = document.getElementById('btnProceedPayment');
    if (button) button.textContent = method === 'Tunai' ? 'Simpan Penjualan Tunai' : 'Lanjut ke QRIS';
}

function proceedPayment() {
    if (getQrisCartItems().length === 0) {
        showToast('Pilih minimal satu produk dan jumlahnya.');
        return;
    }
    const method = document.querySelector('input[name="checkout_payment_method"]:checked')?.value || 'QRIS';
    if (method === 'Tunai') {
        finalizePayment('Tunai');
        return;
    }
    proceedQrisConfirm();
}

function updateQrisDisplay() {
    const display = document.getElementById('qrisDisplayAmount');
    const total = getQrisCartTotal();
    if (display) display.textContent = formatRupiah(total);
}

function proceedQrisConfirm() {
    const items = getQrisCartItems();
    if (items.length === 0) {
        showToast('Pilih minimal satu produk dan jumlahnya.');
        return;
    }
    document.getElementById('qrisConfirmItems').innerHTML = items.map((item) => {
        const product = appState.products.find((p) => Number(p.id) === item.product_id);
        return `<div><span>${escapeHtml(product.name)} × ${item.qty}</span><strong>${formatRupiah(Number(product.sell_price) * item.qty)}</strong></div>`;
    }).join('');

    const confirmImgBox = document.getElementById('qrisConfirmImageBox');
    if (appState.settings && appState.settings.qris_image) {
        confirmImgBox.innerHTML = `<img src="${appState.settings.qris_image}?v=${Date.now()}" alt="Scan QRIS" class="qris-uploaded-img">`;
    } else {
        confirmImgBox.innerHTML = `<div class="qris-empty-placeholder"><span>Foto QRIS belum diunggah</span><small>Silakan unggah foto QRIS terlebih dahulu</small></div>`;
    }

    document.getElementById('qrisConfirmMerchant').textContent = appState.settings.qris_merchant_name || 'MERCHANT UMKM';
    document.getElementById('qrisConfirmNominal').textContent = formatRupiah(getQrisCartTotal());
    document.getElementById('qrisInputStage').classList.add('hidden');
    document.getElementById('qrisConfirmStage').classList.remove('hidden');
}

function cancelQrisConfirm() {
    document.getElementById('qrisConfirmStage').classList.add('hidden');
    document.getElementById('qrisInputStage').classList.remove('hidden');
}

async function finalizePayment(paymentMethod = 'QRIS') {
    const items = getQrisCartItems();
    const note = document.getElementById('qrisNoteInput').value.trim();
    const btn = document.getElementById(paymentMethod === 'Tunai' ? 'btnProceedPayment' : 'btnFinalizeQris');
    btn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('action', 'confirm_payment');
        formData.append('items', JSON.stringify(items));
        formData.append('payment_method', paymentMethod);
        formData.append('note', note);

        const res = await fetch('api/handler.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        showToast(data.message);
        resetQris();
        await loadBootstrap();
    } catch (err) {
        showToast(err.message);
    } finally {
        btn.disabled = false;
    }
}
