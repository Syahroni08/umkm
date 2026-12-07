<section id="view-keuangan" class="page-view">
            <div class="finance-summary-strip">
                <div class="f-strip-item in">
                    <span>Uang Masuk</span>
                    <strong id="finMasuk">Rp 0</strong>
                </div>
                <div class="f-strip-item out">
                    <span>Uang Keluar</span>
                    <strong id="finKeluar">Rp 0</strong>
                </div>
                <div class="f-strip-item bal">
                    <span>Saldo</span>
                    <strong id="finSaldo">Rp 0</strong>
                </div>
            </div>

            <div class="filter-pills" id="cashFilterPills">
                <button type="button" class="pill active" onclick="filterCashList('all', this)">Semua</button>
                <button type="button" class="pill" onclick="filterCashList('in', this)">Uang Masuk</button>
                <button type="button" class="pill" onclick="filterCashList('out', this)">Uang Keluar</button>
            </div>

            <div class="section-card">
                <div class="section-head">
                    <h2>Riwayat Transaksi Kas</h2>
                </div>
                <div class="list-stack" id="cashHistoryList"></div>
            </div>

            <button type="button" class="fab-btn" onclick="openCashModal('in')" aria-label="Catat Transaksi Kas">+</button>
        </section>
