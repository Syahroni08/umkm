<section id="view-pengaturan" class="page-view">
            <div class="section-card">
                <div class="section-head">
                    <h2>Foto QRIS Usaha</h2>
                    <button type="button" class="text-link-btn" onclick="navigateTo('beranda')">← Beranda</button>
                </div>
                <p class="field-hint" style="margin-bottom: 12px;">
                    Unggah gambar kode QRIS resmi toko Anda (JPG/PNG/WEBP, maks. 5MB).
                </p>
                <button type="button" class="btn-primary-md full" onclick="document.getElementById('quickQrisFileInput').click()">
                    Pilih Foto QRIS dari Perangkat
                </button>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Identitas Usaha</h2>
                </div>

                <form id="settingsForm" class="mobile-form">
                    <div class="form-group">
                        <label for="setStoreName">Nama Usaha / Toko</label>
                        <input type="text" id="setStoreName" name="store_name" class="input-lg" required>
                    </div>
                    <div class="form-group">
                        <label for="setQrisName">Nama Merchant QRIS</label>
                        <input type="text" id="setQrisName" name="qris_merchant_name" class="input-lg" required>
                    </div>
                    <div class="form-group">
                        <label for="setQrisNmid">Nomor NMID QRIS</label>
                        <input type="text" id="setQrisNmid" name="qris_nmid" class="input-lg">
                    </div>
                    <button type="submit" class="btn-primary-xl">Simpan Pengaturan</button>
                </form>
            </div>

            <!-- Tambah Email Pengguna Baru (Khusus Pemilik) -->
            <div class="section-card">
                <div class="section-head">
                    <h2>Tambah Email Akses</h2>
                </div>
                <form id="addUserForm" class="mobile-form">
                    <div class="form-group">
                        <label for="newUserName">Nama Lengkap</label>
                        <input type="text" id="newUserName" name="full_name" class="input-lg" placeholder="Contoh: Kasir Pagi" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserEmail">Email Login</label>
                        <input type="email" id="newUserEmail" name="email" class="input-lg" placeholder="kasir@umkm.com" required>
                    </div>
                    <div class="form-group">
                        <label for="newUserPass">Kata Sandi</label>
                        <input type="password" id="newUserPass" name="password" class="input-lg" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                    <button type="submit" class="btn-primary-md full">Daftarkan Email</button>
                </form>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Akun Pengguna</h2>
                </div>
                <p class="field-hint" style="margin-bottom: 12px;">
                    Masuk sebagai: <strong><?= htmlspecialchars($_SESSION['full_name'] ?? 'Pemilik') ?></strong> (<?= htmlspecialchars($_SESSION['email'] ?? '') ?>)
                </p>
                <a href="logout.php" class="btn-secondary-xl" style="text-decoration:none; color:#DC2626; border-color:#FECACA; background:#FEE2E2;">
                    Keluar dari Akun
                </a>
            </div>
        </section>
