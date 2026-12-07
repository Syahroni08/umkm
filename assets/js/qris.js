/* ==================== PEMBAYARAN & UPLOAD FOTO QRIS ==================== */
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
    const wrapper = document.getElementById('qrisImageWrapper');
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

function qrisKey(digit) {
    if (appState.qrisRawDigits.length >= 10) return;
    if (appState.qrisRawDigits === '' && (digit === '0' || digit === '000')) return;
    appState.qrisRawDigits += digit;
    updateQrisDisplay();
}

function qrisBackspace() {
    appState.qrisRawDigits = appState.qrisRawDigits.slice(0, -1);
    updateQrisDisplay();
}

function resetQris() {
    appState.qrisRawDigits = '';
    document.getElementById('qrisNoteInput').value = '';
    updateQrisDisplay();
    cancelQrisConfirm();
}

function updateQrisDisplay() {
    const nominal = parseInt(appState.qrisRawDigits, 10) || 0;
    document.getElementById('qrisDisplayAmount').textContent = formatRupiah(nominal);
}

function proceedQrisConfirm() {
    const nominal = parseInt(appState.qrisRawDigits, 10) || 0;
    if (nominal <= 0) {
        showToast('Masukkan nominal pembayaran terlebih dahulu.');
        return;
    }

    const confirmImgBox = document.getElementById('qrisConfirmImageBox');
    if (appState.settings && appState.settings.qris_image) {
        confirmImgBox.innerHTML = `<img src="${appState.settings.qris_image}?v=${Date.now()}" alt="Scan QRIS" class="qris-uploaded-img">`;
    } else {
        confirmImgBox.innerHTML = `<div class="qris-empty-placeholder"><span>Foto QRIS belum diunggah</span><small>Silakan unggah foto QRIS terlebih dahulu</small></div>`;
    }

    document.getElementById('qrisConfirmMerchant').textContent = appState.settings.qris_merchant_name || 'MERCHANT UMKM';
    document.getElementById('qrisConfirmNominal').textContent = formatRupiah(nominal);
    document.getElementById('qrisInputStage').classList.add('hidden');
    document.getElementById('qrisConfirmStage').classList.remove('hidden');
}

function cancelQrisConfirm() {
    document.getElementById('qrisConfirmStage').classList.add('hidden');
    document.getElementById('qrisInputStage').classList.remove('hidden');
}

async function finalizeQrisPayment() {
    const nominal = parseInt(appState.qrisRawDigits, 10) || 0;
    const note = document.getElementById('qrisNoteInput').value.trim();
    const btn = document.getElementById('btnFinalizeQris');
    btn.disabled = true;

    try {
        const formData = new FormData();
        formData.append('action', 'confirm_qris');
        formData.append('amount', nominal);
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
