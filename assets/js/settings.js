/* ==================== PENGATURAN & SUBMIT FORM ==================== */
function populateSettingsForm() {
    const s = appState.settings;
    if (!s) return;
    document.getElementById('setStoreName').value = s.store_name || '';
    document.getElementById('setQrisName').value = s.qris_merchant_name || '';
    document.getElementById('setQrisNmid').value = s.qris_nmid || '';
    document.getElementById('qrisMerchantLabel').textContent = s.qris_merchant_name || 'MERCHANT UMKM';
    document.getElementById('qrisNmidLabel').textContent = 'NMID: ' + (s.qris_nmid || '-');
    renderQrisImageBox(s.qris_image || '');
}

function bindForms() {
    document.querySelectorAll('input[name="checkout_payment_method"]').forEach((input) => {
        input.addEventListener('change', updatePaymentMode);
    });
    updatePaymentMode();
    ['prodSell', 'prodCost', 'prodAdditionalCost'].forEach((id) => {
        document.getElementById(id).addEventListener('input', updateProductProfitPreview);
    });

    document.getElementById('expenseForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'create_cash_flow');
        await submitFormRequest(fd, () => e.target.reset());
    });

    document.getElementById('productForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'save_product');
        await submitFormRequest(fd, () => forceCloseModals());
    });

    document.getElementById('cashForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'create_cash_flow');
        await submitFormRequest(fd, () => forceCloseModals());
    });

    document.getElementById('settingsForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'save_settings');
        await submitFormRequest(fd);
    });

    document.getElementById('addUserForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);
        fd.append('action', 'add_user');
        await submitFormRequest(fd, () => e.target.reset());
    });
}

async function submitFormRequest(formData, onSuccessCallback = null) {
    try {
        const res = await fetch('api/handler.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.status !== 'success') throw new Error(data.message);

        showToast(data.message);
        if (onSuccessCallback) onSuccessCallback();
        await loadBootstrap();
    } catch (err) {
        showToast(err.message);
    }
}
