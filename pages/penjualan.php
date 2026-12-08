<section id="view-pengeluaran" class="page-view">
    <div class="section-card expense-entry-card">
        <div class="section-head">
            <h2>Catat Uang Keluar</h2>
            <span class="muted-tag">Perlengkapan Produksi</span>
        </div>

        <form id="expenseForm" class="mobile-form">
            <input type="hidden" name="type" value="out">
            <div class="form-group">
                <label for="expenseCategory">Kategori Pengeluaran</label>
                <select id="expenseCategory" name="category" class="input-lg" required>
                    <option value="Kemasan & Perlengkapan">Kemasan & Perlengkapan</option>
                    <option value="Belanja Bahan Baku">Belanja Bahan Baku</option>
                    <option value="Operasional & Listrik">Operasional & Listrik</option>
                    <option value="Gaji / Upah">Gaji / Upah</option>
                    <option value="Pengeluaran Lainnya">Pengeluaran Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label for="expenseAmount">Nominal (Rp)</label>
                <input type="number" id="expenseAmount" name="amount" class="input-xl-num" inputmode="numeric" min="1" placeholder="0" required>
            </div>
            <div class="form-group">
                <label for="expenseNote">Keterangan</label>
                <input type="text" id="expenseNote" name="note" class="input-lg" placeholder="Contoh: Beli cup, sedotan, dan bahan baku">
            </div>
            <button type="submit" class="btn-primary-xl">Simpan Pengeluaran</button>
        </form>
    </div>

    <div class="section-card expense-history-card">
        <div class="section-head">
            <h2>Riwayat Uang Keluar</h2>
        </div>
        <div class="list-stack" id="expenseHistoryList"></div>
    </div>
</section>
