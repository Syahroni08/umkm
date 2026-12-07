<section id="view-penjualan" class="page-view">
            <div class="section-card">
                <div class="section-head">
                    <h2>Catat Penjualan Baru</h2>
                    <span class="muted-tag">1 Tangan</span>
                </div>

                <form id="saleForm" class="mobile-form">
                    <div class="form-group">
                        <label for="saleProductSelect">Pilih Produk</label>
                        <select id="saleProductSelect" name="product_id" class="input-lg" required>
                            <option value="">-- Pilih Produk --</option>
                        </select>
                        <div class="field-hint" id="saleStockHint">Stok tersedia: -</div>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Terjual</label>
                        <div class="qty-stepper">
                            <button type="button" class="stepper-btn" onclick="adjustSaleQty(-1)">−</button>
                            <input type="number" id="saleQtyInput" name="qty" value="1" min="1" inputmode="numeric" required>
                            <button type="button" class="stepper-btn" onclick="adjustSaleQty(1)">+</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <div class="segmented-control">
                            <label class="segment-item">
                                <input type="radio" name="payment_method" value="Tunai" checked>
                                <span>Tunai</span>
                            </label>
                            <label class="segment-item">
                                <input type="radio" name="payment_method" value="QRIS">
                                <span>QRIS</span>
                            </label>
                        </div>
                    </div>

                    <div class="calc-summary-box">
                        <div class="calc-row">
                            <span>Total Bayar</span>
                            <strong class="calc-total" id="saleTotalDisplay">Rp 0</strong>
                        </div>
                        <div class="calc-row sub">
                            <span>Estimasi Laba Kotor</span>
                            <strong class="text-green" id="saleProfitDisplay">Rp 0</strong>
                        </div>
                        <div class="calc-row sub">
                            <span>Estimasi Laba Bersih</span>
                            <strong id="saleNetProfitDisplay">Rp 0</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary-xl">Simpan Penjualan</button>
                </form>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Riwayat Penjualan</h2>
                </div>
                <div class="list-stack" id="salesHistoryList"></div>
            </div>
        </section>
