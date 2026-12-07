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
                    <label for="prodCost">Harga Modal (Rp)</label>
                    <input type="number" id="prodCost" name="cost_price" class="input-lg" inputmode="numeric" min="0" required>
                </div>
                <div class="form-group">
                    <label for="prodSell">Harga Jual (Rp)</label>
                    <input type="number" id="prodSell" name="sell_price" class="input-lg" inputmode="numeric" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label for="prodAdditionalCost">Biaya Tambahan per Unit (Rp)</label>
                <input type="number" id="prodAdditionalCost" name="additional_cost" class="input-lg" inputmode="numeric" min="0" value="0" required>
                <small class="field-hint">Contoh biaya kemasan khusus produk. Biaya umum tidak mengurangi laba produk.</small>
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
