<!-- BOTTOM NAVIGATION BAR (5 MENU UTAMA) -->
    <nav class="bottom-nav" aria-label="Navigasi Utama">
        <button type="button" class="nav-item active" data-target="beranda" onclick="navigateTo('beranda')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/></svg>
            <span>Beranda</span>
        </button>
        <button type="button" class="nav-item" data-target="pengeluaran" onclick="navigateTo('pengeluaran')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM3 4h2l2.4 10.4a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L21 7H6"/></svg>
            <span>Uang Keluar</span>
        </button>
        <button type="button" class="nav-item nav-qris" data-target="qris" onclick="navigateTo('qris')">
            <div class="qris-nav-pill">
                <svg viewBox="0 0 24 24" class="nav-icon"><path d="M3 3h7v7H3V3zm2 2v3h3V5H5zm9-2h7v7h-7V3zm2 2v3h3V5h-3zM3 14h7v7H3v-7zm2 2v3h3v-3H5zm11 0h2v2h-2v-2zm-2-2h2v2h-2v-2zm4 0h3v3h-3v-3zm-4 4h2v3h-2v-3zm4 1h3v2h-3v-2z"/></svg>
            </div>
            <span>Pembayaran</span>
        </button>
        <button type="button" class="nav-item" data-target="keuangan" onclick="navigateTo('keuangan')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M3 6h18v12H3V6zm2 2v8h14V8H5zm7 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/></svg>
            <span>Keuangan</span>
        </button>
        <button type="button" class="nav-item" data-target="produk" onclick="navigateTo('produk')">
            <svg viewBox="0 0 24 24" class="nav-icon"><path d="M12 2L3 7v10l9 5 9-5V7l-9-5zm0 2.3L18.5 8 12 11.7 5.5 8 12 4.3zM5 9.8l6 3.4v6.5l-6-3.4V9.8zm8 9.9v-6.5l6-3.4v6.5l-6 3.4z"/></svg>
            <span>Produk</span>
        </button>
    </nav>
