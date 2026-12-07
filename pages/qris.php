<section id="view-qris" class="page-view">
            <div class="qris-stage-card" id="qrisInputStage">
                <div class="qris-merchant-bar">
                    <span class="qris-tag">QRIS PEMBAYARAN</span>
                    <strong id="qrisMerchantLabel"><?= htmlspecialchars($settings['qris_merchant_name'] ?? 'MERCHANT UMKM') ?></strong>
                    <small id="qrisNmidLabel">NMID: <?= htmlspecialchars($settings['qris_nmid'] ?? 'ID102026000000') ?></small>
                </div>

                <!-- Area Foto QRIS dari Perangkat -->
                <div class="qris-code-box" id="qrisImageWrapper">
                    <?php if (!empty($settings['qris_image'])): ?>
                        <img src="<?= htmlspecialchars($settings['qris_image']) ?>?v=<?= time() ?>" alt="QRIS Toko" id="qrisUploadedImg" class="qris-uploaded-img">
                    <?php else: ?>
                        <div class="qris-empty-placeholder" id="qrisEmptyState">
                            <span>Belum ada foto QRIS</span>
                            <small>Unggah foto QRIS dari galeri HP Anda</small>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Input File Tersembunyi + Tombol Cepat Upload dari HP -->
                <input type="file" id="quickQrisFileInput" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="handleQrisFileUpload(this)">
                <button type="button" class="btn-outline-sm" onclick="document.getElementById('quickQrisFileInput').click()">
                    Unggah / Ganti Foto QRIS
                </button>

                <!-- Nominal Besar -->
                <div class="qris-amount-display">
                    <span class="qris-nominal-label">Nominal Pembayaran</span>
                    <div class="qris-nominal-value" id="qrisDisplayAmount">Rp 0</div>
                </div>

                <div class="form-group compact" style="width: 100%;">
                    <input type="text" id="qrisNoteInput" class="input-md" placeholder="Catatan pesanan (opsional)">
                </div>

                <!-- Keypad Jempol -->
                <div class="qris-keypad">
                    <button type="button" class="key-btn" onclick="qrisKey('1')">1</button>
                    <button type="button" class="key-btn" onclick="qrisKey('2')">2</button>
                    <button type="button" class="key-btn" onclick="qrisKey('3')">3</button>
                    <button type="button" class="key-btn" onclick="qrisKey('4')">4</button>
                    <button type="button" class="key-btn" onclick="qrisKey('5')">5</button>
                    <button type="button" class="key-btn" onclick="qrisKey('6')">6</button>
                    <button type="button" class="key-btn" onclick="qrisKey('7')">7</button>
                    <button type="button" class="key-btn" onclick="qrisKey('8')">8</button>
                    <button type="button" class="key-btn" onclick="qrisKey('9')">9</button>
                    <button type="button" class="key-btn secondary" onclick="qrisKey('000')">000</button>
                    <button type="button" class="key-btn" onclick="qrisKey('0')">0</button>
                    <button type="button" class="key-btn danger" onclick="qrisBackspace()">⌫</button>
                </div>

                <div class="qris-action-row">
                    <button type="button" class="btn-secondary-xl" onclick="resetQris()">Batal</button>
                    <button type="button" class="btn-primary-xl" onclick="proceedQrisConfirm()">OK</button>
                </div>
            </div>

            <!-- Tahap Konfirmasi Pembayaran -->
            <div class="qris-confirm-card hidden" id="qrisConfirmStage">
                <div class="confirm-badge">Scan QRIS untuk Membayar</div>
                <h2 id="qrisConfirmMerchant"><?= htmlspecialchars($settings['qris_merchant_name'] ?? 'MERCHANT UMKM') ?></h2>

                <div class="qris-code-box" id="qrisConfirmImageBox"></div>

                <div class="confirm-amount-box">
                    <span>Total Tagihan</span>
                    <strong id="qrisConfirmNominal">Rp 0</strong>
                </div>

                <p class="confirm-desc">Pastikan pembayaran sudah masuk sebelum menekan tombol konfirmasi di bawah.</p>

                <div class="confirm-stack-btns">
                    <button type="button" class="btn-primary-xl" id="btnFinalizeQris" onclick="finalizeQrisPayment()">
                        ✓ Pembayaran Diterima
                    </button>
                    <button type="button" class="btn-secondary-xl" onclick="cancelQrisConfirm()">
                        Batal
                    </button>
                </div>
            </div>
        </section>
