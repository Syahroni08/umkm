/* ==================== MODAL & UTILITIES ==================== */
function closeModals(e) {
    if (e.target.classList.contains('sheet-backdrop')) {
        forceCloseModals();
    }
}

function forceCloseModals() {
    document.getElementById('productModalBackdrop').classList.add('hidden');
    document.getElementById('cashModalBackdrop').classList.add('hidden');
}

function showToast(msg) {
    const el = document.getElementById('toastBanner');
    el.textContent = msg;
    el.classList.remove('hidden');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => el.classList.add('hidden'), 3000);
}

function formatDateTime(dtStr) {
    if (!dtStr) return '';
    const d = new Date(dtStr.replace(' ', 'T'));
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }) + ' ' +
           d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
