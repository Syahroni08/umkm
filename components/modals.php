<!-- ==================== BOTTOM SHEET: TAMBAH / EDIT PRODUK ==================== -->
<div class="sheet-backdrop hidden" id="productModalBackdrop" onclick="closeModals(event)">
    <div class="bottom-sheet" onclick="event.stopPropagation()">
        <div class="sheet-handle"></div>
        <div class="sheet-header">
            <h3 id="productModalTitle">Tambah Produk</h3>
            <button type="button" class="close-sheet-btn" onclick="forceCloseModals()">✕</button>
        </div>
        <form id="productForm" class="mobile-form">
            <input type="hidden" id="prodId" name="id">
            <div class="form-group">
                <label for="prodName">Nama Produk</label>
                <input type="text" id="prodName" name="name" class="input-lg" placeholder="Contoh: Es Cincau Gula Aren" required>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="prodCost">Harga Modal Bahan / HPP per Cup (Rp)</label>
                    <input type="number" id="prodCost" name="cost_price" class="input-lg" inputmode="numeric" min="0" required>
                    <small class="field-hint">Total biaya bahan baku + kemasan per 1 cup (bubuk, susu, gula, es, cup, sedotan).</small>
                </div>
                <div class="form-group">
                    <label for="prodSell">Harga Jual (Rp)</label>
                    <input type="number" id="prodSell" name="sell_price" class="input-lg" inputmode="numeric" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label for="prodAdditionalCost">Biaya Produksi / Operasional per Cup (Rp)</label>
                <input type="number" id="prodAdditionalCost" name="additional_cost" class="input-lg" inputmode="numeric" min="0" value="0" required>
                <small class="field-hint">Estimasi biaya listrik, gas, tenaga kerja, atau biaya admin per cup.</small>
            </div>
            <div class="section-card product-profit-preview" aria-live="polite">
                <div><span>Estimasi Laba Kotor / Cup</span><strong id="prodGrossProfitPreview" class="text-green">Rp 0</strong></div>
                <div><span>Estimasi Laba Bersih / Cup</span><strong id="prodNetProfitPreview">Rp 0</strong></div>
                <small id="prodProfitWarning" class="text-red hidden">Peringatan: Harga jual lebih kecil atau sama dengan total modal (produk berpotensi rugi).</small>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="prodStock">Stok Saat Ini</label>
                    <input type="number" id="prodStock" name="stock" class="input-lg" inputmode="numeric" min="0" required>
                </div>
                <div class="form-group">
                    <label for="prodMinStock">Batas Stok Tipis</label>
                    <input type="number" id="prodMinStock" name="min_stock" class="input-lg" inputmode="numeric" min="1" value="5" required>
                </div>
            </div>
            <button type="submit" class="btn-primary-xl">Simpan Produk</button>
        </form>
    </div>
</div>

<!-- ==================== BOTTOM SHEET: CATAT UANG MASUK / KELUAR ==================== -->
<input type="file" id="quickQrisFileInput" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="handleQrisFileUpload(this)">
<div class="sheet-backdrop hidden" id="cashModalBackdrop" onclick="closeModals(event)">
    <div class="bottom-sheet" onclick="event.stopPropagation()">
        <div class="sheet-handle"></div>
        <div class="sheet-header">
            <h3 id="cashModalTitle">Catat Transaksi Kas</h3>
            <button type="button" class="close-sheet-btn" onclick="forceCloseModals()">✕</button>
        </div>
        <form id="cashForm" class="mobile-form">
            <div class="form-group">
                <label>Jenis Transaksi</label>
                <div class="segmented-control">
                    <label class="segment-item">
                        <input type="radio" name="type" value="in" id="cashTypeIn" checked onchange="updateCashCategoryOptions()">
                        <span>Uang Masuk</span>
                    </label>
                    <label class="segment-item">
                        <input type="radio" name="type" value="out" id="cashTypeOut" onchange="updateCashCategoryOptions()">
                        <span>Uang Keluar</span>
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="cashAmount">Nominal (Rp)</label>
                <input type="number" id="cashAmount" name="amount" class="input-xl-num" inputmode="numeric" min="1" placeholder="0" required>
            </div>
            <div class="form-group">
                <label for="cashCategory">Kategori</label>
                <select id="cashCategory" name="category" class="input-lg"></select>
            </div>
            <div class="form-group">
                <label for="cashNote">Keterangan</label>
                <input type="text" id="cashNote" name="note" class="input-lg" placeholder="Contoh: Beli bahan baku & es batu">
            </div>
            <button type="submit" class="btn-primary-xl">Simpan Transaksi</button>
        </form>
    </div>
</div>
