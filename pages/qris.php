<section id="view-qris" class="page-view">
            <div class="qris-stage-card" id="qrisInputStage">
                <div class="qris-merchant-bar">
                    <span class="qris-tag">PEMBAYARAN</span>
                    <strong id="qrisMerchantLabel"><?= htmlspecialchars($settings['qris_merchant_name'] ?? 'MERCHANT UMKM') ?></strong>
                    <small id="qrisNmidLabel">Pilih produk dan jumlah yang dibeli</small>
                </div>
                <div class="form-group payment-method-picker">
                    <label>Metode Pembayaran</label>
                    <div class="segmented-control">
                        <label class="segment-item">
                            <input type="radio" name="checkout_payment_method" id="paymentMethodCash" value="Tunai">
                            <span>Tunai</span>
                        </label>
                        <label class="segment-item">
                            <input type="radio" name="checkout_payment_method" id="paymentMethodQris" value="QRIS" checked>
                            <span>QRIS</span>
                        </label>
                    </div>
                </div>
                <div id="qrisProductList" class="qris-product-list"></div>
                <div class="form-group compact" style="width: 100%;">
                    <input type="text" id="qrisNoteInput" class="input-md" placeholder="Catatan pesanan (opsional)">
                </div>
                <div class="qris-checkout-bar">
                    <div class="qris-amount-display">
                        <span class="qris-nominal-label">Total Pembayaran</span>
                        <div class="qris-nominal-value" id="qrisDisplayAmount">Rp 0</div>
                    </div>
                    <div class="qris-action-row">
                        <button type="button" class="btn-secondary-xl" onclick="resetQris()">Kosongkan</button>
                        <button type="button" class="btn-primary-xl" id="btnProceedPayment" onclick="proceedPayment()">Lanjut ke QRIS</button>
                    </div>
                </div>
            </div>

            <!-- Tahap Konfirmasi Pembayaran -->
            <div class="qris-confirm-card hidden" id="qrisConfirmStage">
                <div class="confirm-badge">Scan QRIS untuk Membayar</div>
                <h2 id="qrisConfirmMerchant"><?= htmlspecialchars($settings['qris_merchant_name'] ?? 'MERCHANT UMKM') ?></h2>

                <div id="qrisConfirmItems" class="qris-confirm-items"></div>

                <div class="qris-code-box" id="qrisConfirmImageBox"></div>
                <button type="button" class="btn-outline-sm" onclick="document.getElementById('quickQrisFileInput').click()">Unggah / Ganti Foto QRIS</button>

                <div class="confirm-amount-box">
                    <span>Total Tagihan</span>
                    <strong id="qrisConfirmNominal">Rp 0</strong>
                </div>

                <p class="confirm-desc">Pastikan pembayaran sudah masuk sebelum menekan tombol konfirmasi di bawah.</p>

                <div class="confirm-stack-btns">
                    <button type="button" class="btn-primary-xl" id="btnFinalizeQris" onclick="finalizePayment('QRIS')">
                        ✓ Pembayaran Diterima
                    </button>
                    <button type="button" class="btn-secondary-xl" onclick="cancelQrisConfirm()">
                        Batal
                    </button>
                </div>
            </div>
        </section>
