<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
  <style>
    @keyframes splashPop {
      from {
        transform: scale(.5);
        opacity: 0;
      }

      to {
        transform: scale(1);
        opacity: 1;
      }
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <!-- ============================================================
     PAGE — KERANJANG & ORDER
============================================================ -->
  <section class="py-5">
    <div class="container">

      <!-- Step indicator -->
      <div class="d-flex justify-content-center mb-5" id="order-tracker">
        <div class="tracker-step done" id="ts-1">
          <div class="tracker-circle"><i class="bi bi-bag-check-fill"></i></div>
          <div class="tracker-label">Keranjang</div>
        </div>
        <div class="tracker-step" id="ts-2">
          <div class="tracker-circle"><i class="bi bi-person-fill"></i></div>
          <div class="tracker-label">Data Pemesan</div>
        </div>
        <div class="tracker-step" id="ts-3">
          <div class="tracker-circle"><i class="bi bi-credit-card-fill"></i></div>
          <div class="tracker-label">Pembayaran</div>
        </div>
        <div class="tracker-step" id="ts-4">
          <div class="tracker-circle"><i class="bi bi-check2-circle"></i></div>
          <div class="tracker-label">Konfirmasi</div>
        </div>
      </div>

      <!-- STEP 1: Keranjang -->
      <div id="cart-step-1">
        <h2 class="section-title mb-4">🛒 Keranjang <span>Belanja</span></h2>
        <div id="cart-empty" class="text-center py-5 d-none">
          <div style="font-size:4rem;">🛒</div>
          <h5 class="mt-3 text-muted">Keranjang masih kosong</h5>
          <a href="<?= base_url('menu') ?>" class="btn-hijau btn mt-3">Pilih Menu</a>
        </div>
        <div id="cart-filled">
          <div class="table-responsive">
            <table class="table cart-table align-middle rounded-3 overflow-hidden">
              <thead>
                <tr>
                  <th>Produk</th>
                  <th>Harga</th>
                  <th>Qty</th>
                  <th>Subtotal</th>
                  <th></th>
                </tr>
              </thead>
              <tbody id="cart-tbody"></tbody>
            </table>
          </div>
          <div class="row justify-content-end">
            <div class="col-md-5">
              <div class="cart-total-box">
                <div class="total-line"><span>Subtotal</span><span id="subtotal-val">Rp 0</span></div>
                <div class="total-line"><span>Ongkir (estimasi)</span><span id="ongkir-val">Rp 5.000</span></div>
                <div class="total-line"><span>Diskon</span><span id="diskon-val">Rp 0</span></div>
                <div class="total-line grand"><span>Total</span><span id="total-val">Rp 0</span></div>
              </div>
              <div class="mt-3 d-flex gap-2">
                <input type="text" id="voucher-input" class="form-control" placeholder="Kode voucher">
                <button class="btn btn-outline-secondary rounded-3" onclick="applyVoucher()">Pakai</button>
              </div>
              <button class="btn-hijau btn w-100 mt-3" onclick="goStep(2)">
                Lanjut <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 2: Data Pemesan -->
      <div id="cart-step-2" class="d-none">
        <h2 class="section-title mb-4">📝 Data <span>Pemesan</span></h2>
        <div class="row g-4">
          <div class="col-md-7">
            <div class="bg-white p-4 rounded-4 shadow-sm">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Lengkap *</label>
                  <input type="text" id="f-nama" class="form-control" placeholder="Nama kamu">
                </div>
                <div class="col-md-6">
                  <label class="form-label">No. HP / WA *</label>
                  <input type="tel" id="f-hp" class="form-control" placeholder="08xx-xxxx-xxxx">
                </div>
                <div class="col-12">
                  <label class="form-label">Alamat Lengkap *</label>
                  <textarea id="f-alamat" class="form-control" rows="3" placeholder="Jalan, Gg, No. Rumah…"></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label">Metode Pengiriman</label>
                  <select id="f-pengiriman" class="form-select" onchange="toggleDeliveryMode()">
                    <option value="antar">🛵 Antar ke Rumah</option>
                    <option value="ambil">🏪 Ambil di Toko (Gratis)</option>
                  </select>
                </div>
                <!-- AREA PENGIRIMAN — ZONE PICKER -->
                <div class="col-12" id="wrap-kec">
                  <label class="form-label fw-600 mb-1">📍 Area Pengiriman</label>
                  <p class="text-muted mb-3" style="font-size:.8rem;">
                    <i class="bi bi-shop-window"></i> Toko kami di <strong>Jl. Kesiman, Denpasar Timur</strong> — pilih
                    area tujuan pengirimanmu
                  </p>

                  <!-- ZONA LOKAL -->
                  <div class="kab-zone-wrap mb-3">
                    <div class="kab-zone-title kab-zt-local">
                      <i class="bi bi-house-heart-fill"></i> Zona Lokal
                      <span class="kab-zt-hint">Pengiriman tercepat</span>
                    </div>
                    <div class="kab-card kab-z-local kab-card-full" data-kab="Denpasar" onclick="selectKab(this)">
                      <div class="kab-left">
                        <span class="kab-emoji-lg">🏙️</span>
                        <div>
                          <div class="kab-name-lg">Kota Denpasar</div>
                          <div class="kab-sublabel">Kesiman · Renon · Sanur · Semawang · Tohpati</div>
                        </div>
                      </div>
                      <div class="kab-right">
                        <div class="kab-price-badge kab-price-local">Rp 5.000</div>
                        <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 30–60 mnt</div>
                      </div>
                      <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                  </div>

                  <!-- ZONA DEKAT -->
                  <div class="kab-zone-wrap mb-3">
                    <div class="kab-zone-title kab-zt-near">
                      <i class="bi bi-lightning-charge-fill"></i> Zona Dekat
                      <span class="kab-zt-hint">&lt; 1,5 jam</span>
                    </div>
                    <div class="row g-2">
                      <div class="col-6">
                        <div class="kab-card kab-z-near" data-kab="Badung" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🌴</div>
                          <div class="kab-name-sm">Kab. Badung</div>
                          <div class="kab-sublabel-sm">Kuta · Seminyak · Nusa Dua</div>
                          <div class="kab-price-badge kab-price-near">Rp 10.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 45–90 mnt</div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="kab-card kab-z-near" data-kab="Gianyar" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🌿</div>
                          <div class="kab-name-sm">Kab. Gianyar</div>
                          <div class="kab-sublabel-sm">Ubud · Sukawati · Tegallalang</div>
                          <div class="kab-price-badge kab-price-near">Rp 15.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 1–1,5 jam</div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- ZONA SEDANG -->
                  <div class="kab-zone-wrap mb-3">
                    <div class="kab-zone-title kab-zt-medium">
                      <i class="bi bi-car-front-fill"></i> Zona Sedang
                      <span class="kab-zt-hint">1,5–3 jam</span>
                    </div>
                    <div class="row g-2">
                      <div class="col-4">
                        <div class="kab-card kab-z-medium" data-kab="Tabanan" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🌾</div>
                          <div class="kab-name-sm">Tabanan</div>
                          <div class="kab-price-badge kab-price-medium">Rp 18.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 1–2 jam</div>
                        </div>
                      </div>
                      <div class="col-4">
                        <div class="kab-card kab-z-medium" data-kab="Bangli" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🌋</div>
                          <div class="kab-name-sm">Bangli</div>
                          <div class="kab-price-badge kab-price-medium">Rp 20.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 1,5–2,5 jam</div>
                        </div>
                      </div>
                      <div class="col-4">
                        <div class="kab-card kab-z-medium" data-kab="Klungkung" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">⭐</div>
                          <div class="kab-name-sm">Klungkung</div>
                          <div class="kab-price-badge kab-price-medium">Rp 25.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 1,5–2,5 jam</div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- ZONA JAUH -->
                  <div class="kab-zone-wrap">
                    <div class="kab-zone-title kab-zt-far">
                      <i class="bi bi-send-fill"></i> Zona Jauh
                      <span class="kab-zt-hint">&gt; 2,5 jam</span>
                    </div>
                    <div class="row g-2">
                      <div class="col-4">
                        <div class="kab-card kab-z-far" data-kab="Karangasem" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🏔️</div>
                          <div class="kab-name-sm">Karangasem</div>
                          <div class="kab-price-badge kab-price-far">Rp 35.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 2,5–3,5 jam</div>
                        </div>
                      </div>
                      <div class="col-4">
                        <div class="kab-card kab-z-far" data-kab="Buleleng" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🌊</div>
                          <div class="kab-name-sm">Buleleng</div>
                          <div class="kab-price-badge kab-price-far">Rp 40.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 3–4 jam</div>
                        </div>
                      </div>
                      <div class="col-4">
                        <div class="kab-card kab-z-far" data-kab="Jembrana" onclick="selectKab(this)">
                          <div class="kab-selected-mark"><i class="bi bi-check-circle-fill"></i></div>
                          <div class="kab-emoji-sm">🦁</div>
                          <div class="kab-name-sm">Jembrana</div>
                          <div class="kab-price-badge kab-price-far">Rp 45.000</div>
                          <div class="kab-eta-info"><i class="bi bi-clock-fill"></i> 3–5 jam</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12" id="ongkir-info-box" style="display:none">
                  <div class="alert alert-success py-2 mb-0" style="border-radius:12px;font-size:.9rem;">
                    <span id="ongkir-zona-label"></span>
                  </div>
                </div>
                <div class="col-12">
                  <label class="form-label">Catatan Tambahan</label>
                  <input type="text" id="f-catatan" class="form-control" placeholder="Misal: kurangi gula, tambah es…">
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-5">
            <div class="cart-total-box">
              <h6 class="fw-700 mb-3" style="color:var(--coklat);">Ringkasan Pesanan</h6>
              <div id="order-summary-items"></div>
              <hr />
              <div class="total-line grand"><span>Total Bayar</span><span id="total-val-2">Rp 0</span></div>
            </div>
            <button class="btn-hijau btn w-100 mt-3" onclick="submitStep2()">
              Pilih Pembayaran <i class="bi bi-arrow-right ms-1"></i>
            </button>
            <button class="btn btn-link w-100 mt-1 text-muted" onclick="goStep(1)">← Kembali</button>
          </div>
        </div>
      </div>

      <!-- STEP 3: Pembayaran -->
      <div id="cart-step-3" class="d-none">
        <h2 class="section-title mb-4">💳 Metode <span>Pembayaran</span></h2>
        <div class="row g-4 justify-content-center">
          <div class="col-md-7">
            <div class="bg-white p-4 rounded-4 shadow-sm text-center py-5">
              <div style="font-size:3rem; margin-bottom:1rem;">🛡️</div>
              <h4 class="fw-700 mb-2" style="color:var(--coklat);">Pembayaran Aman via DOKU</h4>
              <p class="text-muted mb-4">Anda akan diarahkan ke halaman pembayaran DOKU untuk memilih metode pembayaran (Virtual Account, E-Wallet, QRIS, Kartu Kredit, dll).</p>
              
              <button class="btn-hijau btn w-100 mt-4" onclick="submitOrderDoku()" id="btn-pay-doku">
                <i class="bi bi-shield-lock me-2"></i>Lanjutkan ke Pembayaran
              </button>
              <button class="btn btn-link w-100 mt-2 text-muted" onclick="goStep(2)">← Kembali</button>
            </div>
          </div>
          <div class="col-md-5">
            <div class="cart-total-box">
              <h6 class="fw-700 mb-3" style="color:var(--coklat);">Total Pembayaran</h6>
              <div class="total-line grand"><span>Bayar Sekarang</span><span id="total-val-3">Rp 0</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- STEP 4: Konfirmasi -->
      <div id="cart-step-4" class="d-none">
        <div class="text-center py-5">
          <div style="font-size:5rem;animation:splashPop .5s ease-out;">🎉</div>
          <h2 class="section-title mt-3">Pesanan <span>Dikonfirmasi!</span></h2>
          <p class="text-muted mt-2 mb-1">Nomor Pesanan: <strong id="order-number" class="text-success"></strong></p>
          <p class="text-muted mb-4">Kami akan menyiapkan cendolmu dengan penuh cinta 💚<br>Estimasi tiba: <strong>30–45
              menit</strong></p>

          <!-- Live tracker -->
          <div class="bg-white rounded-4 p-4 shadow-sm d-inline-block mb-4"
            style="min-width:360px;max-width:500px;width:100%;">
            <p class="fw-700 mb-3" style="color:var(--coklat);">Status Pesanan</p>
            <div class="d-flex justify-content-between" id="live-tracker">
              <div class="tracker-step done" id="lt-1">
                <div class="tracker-circle"><i class="bi bi-check2"></i></div>
                <div class="tracker-label">Diterima</div>
              </div>
              <div class="tracker-step" id="lt-2">
                <div class="tracker-circle"><i class="bi bi-cup-hot"></i></div>
                <div class="tracker-label">Diproses</div>
              </div>
              <div class="tracker-step" id="lt-3">
                <div class="tracker-circle"><i class="bi bi-bicycle"></i></div>
                <div class="tracker-label">Dikirim</div>
              </div>
              <div class="tracker-step" id="lt-4">
                <div class="tracker-circle"><i class="bi bi-house-check"></i></div>
                <div class="tracker-label">Selesai</div>
              </div>
            </div>
            <div class="progress mt-3" style="height:6px;border-radius:3px;">
              <div class="progress-bar bg-success" id="progress-bar" style="width:10%;transition:width 1s;"></div>
            </div>
          </div>

          <div class="d-flex gap-3 justify-content-center flex-wrap">
            <button class="btn-hijau btn" onclick="resetOrder()">Pesan Lagi</button>
            <a href="<?= base_url() ?>" class="btn btn-outline-secondary rounded-pill">Kembali ke Beranda</a>
          </div>
        </div>
      </div>

    </div>
  </section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  <script>
    let orderDiscount = 0, currentOngkir = 5000, selectedKab = '', vaTimer = null;

    function renderCart() {
      goStep(1);
      const tbody = document.getElementById('cart-tbody');
      tbody.innerHTML = '';
      if (cart.length === 0) {
        document.getElementById('cart-empty').classList.remove('d-none');
        document.getElementById('cart-filled').classList.add('d-none'); return;
      }
      document.getElementById('cart-empty').classList.add('d-none');
      document.getElementById('cart-filled').classList.remove('d-none');
      cart.forEach((item, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td><div class="d-flex align-items-center gap-2">
      <img src="<?= base_url() ?>${item.img}" style="width:52px;height:52px;border-radius:.6rem;object-fit:cover;" onerror="this.src='https://via.placeholder.com/52x52/2fa855/fff?text=🍵'">
      <div><div class="fw-600">${item.name}</div>${item.note ? `<div style="font-size:.78rem;color:var(--abu);">📝 ${item.note}</div>` : ''}</div>
      </div></td><td>Rp ${item.price.toLocaleString('id-ID')}</td>
      <td><div class="qty-control">
        <button class="qty-btn" onclick="changeQty(${idx},-1)">−</button>
        <span style="min-width:24px;text-align:center;">${item.qty}</span>
        <button class="qty-btn" onclick="changeQty(${idx},1)">+</button>
      </div></td>
      <td class="fw-600" style="color:var(--hijau);">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</td>
      <td><button class="btn btn-sm btn-outline-danger rounded-circle" onclick="removeItem(${idx})"><i class="bi bi-trash3"></i></button></td>`;
        tbody.appendChild(tr);
      });
      calcTotals();
    }

    function changeQty(idx, d) { cart[idx].qty = Math.max(1, cart[idx].qty + d); saveCart(); updateCartCount(); renderCart(); }
    function removeItem(idx) { cart.splice(idx, 1); saveCart(); updateCartCount(); renderCart(); }

    /* Kabupaten card selection */
    function selectKab(card) {
      document.querySelectorAll('.kab-card').forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      selectedKab = card.dataset.kab;
      updateOngkirByKab();
    }

    function toggleDeliveryMode() {
      const mode = document.getElementById('f-pengiriman').value;
      const wK = document.getElementById('wrap-kec');
      const iB = document.getElementById('ongkir-info-box');
      const cod = document.getElementById('cod-option');
      if (mode === 'ambil') {
        wK.style.display = 'none'; iB.style.display = 'none';
        if (cod) cod.style.display = '';
        currentOngkir = 0;
      } else {
        wK.style.display = '';
        if (cod) cod.style.display = '';
        updateOngkirByKab();
      }
      calcTotals();
    }

    function updateOngkirByKab() {
      const box = document.getElementById('ongkir-info-box');
      const lbl = document.getElementById('ongkir-zona-label');
      if (!selectedKab) { box.style.display = 'none'; currentOngkir = 5000; calcTotals(); return; }
      const d = ONGKIR_ZONA[selectedKab];
      if (d) {
        currentOngkir = d.ongkir;
        lbl.innerHTML = `🚚 <strong>${d.label}</strong> — Ongkir: <strong>Rp ${d.ongkir.toLocaleString('id-ID')}</strong> &nbsp;|&nbsp; ⏱️ Estimasi: ${d.estimasi}`;
        box.style.display = '';
      } else {
        currentOngkir = 5000; box.style.display = 'none';
      }
      calcTotals();
    }

    function calcTotals() {
      const sub = cart.reduce((a, c) => a + c.price * c.qty, 0);
      const total = sub + currentOngkir - orderDiscount;
      document.getElementById('subtotal-val').textContent = 'Rp ' + sub.toLocaleString('id-ID');
      document.getElementById('ongkir-val').textContent = 'Rp ' + currentOngkir.toLocaleString('id-ID');
      document.getElementById('diskon-val').textContent = '−Rp ' + orderDiscount.toLocaleString('id-ID');
      document.getElementById('total-val').textContent = 'Rp ' + total.toLocaleString('id-ID');
      document.getElementById('total-val-2').textContent = 'Rp ' + total.toLocaleString('id-ID');
      document.getElementById('total-val-3').textContent = 'Rp ' + total.toLocaleString('id-ID');
      return total;
    }

    function applyVoucher() {
      const code = document.getElementById('voucher-input').value.trim().toUpperCase();
      const v = { 'CENDOL10': 5000, 'BALI20': 10000, 'SANTRI': 3000 };
      if (v[code]) { orderDiscount = v[code]; calcTotals(); showToast(`🎉 Diskon Rp ${v[code].toLocaleString('id-ID')} diterapkan!`, 'bg-success'); }
      else showToast('❌ Kode voucher tidak valid', 'bg-danger');
    }

    function goStep(n) {
      for (let i = 1; i <= 4; i++) {
        document.getElementById('cart-step-' + i).classList.toggle('d-none', i !== n);
        const ts = document.getElementById('ts-' + i);
        ts.classList.remove('done', 'active');
        if (i < n) ts.classList.add('done');
        if (i === n) ts.classList.add('active');
      }
    }

    function submitStep2() {
      const name = document.getElementById('f-nama').value.trim();
      const hp = document.getElementById('f-hp').value.trim();
      const alamat = document.getElementById('f-alamat').value.trim();
      if (!name || !hp || !alamat) { showToast('⚠️ Lengkapi semua field wajib!', 'bg-warning text-dark'); return; }
      const mode = document.getElementById('f-pengiriman').value;
      if (mode === 'antar' && !selectedKab) { showToast('⚠️ Pilih kabupaten tujuan pengiriman!', 'bg-warning text-dark'); return; }
      document.getElementById('order-summary-items').innerHTML = cart.map(c => `
    <div class="total-line"><span>${c.name} ×${c.qty}</span><span>Rp ${(c.price * c.qty).toLocaleString('id-ID')}</span></div>`).join('');
      calcTotals(); goStep(3);
    }

    async function submitOrderDoku() {
      const name = document.getElementById('f-nama').value.trim();
      const hp = document.getElementById('f-hp').value.trim();
      const alamat = document.getElementById('f-alamat').value.trim();
      
      // Calculate total again just to be sure
      const sub = cart.reduce((a, c) => a + c.price * c.qty, 0);
      const total = sub + currentOngkir - orderDiscount;

      const btn = document.getElementById('btn-pay-doku');
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
      btn.disabled = true;

      try {
        const response = await fetch('<?= base_url('payment/checkout') ?>', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            amount: total,
            customer_name: name,
            customer_phone: hp,
            customer_address: alamat
          })
        });

        const data = await response.json();

        if (response.ok && data.payment_url) {
          // Clear cart on successful generation before redirect
          cart = [];
          saveCart();
          updateCartCount();
          
          // Save invoice to localStorage for notifications
          let myOrders = JSON.parse(localStorage.getItem('my_orders')) || [];
          if(data.invoice_number && !myOrders.includes(data.invoice_number)) {
            myOrders.push(data.invoice_number);
            localStorage.setItem('my_orders', JSON.stringify(myOrders));
          }

          // Redirect to DOKU Checkout
          window.location.href = data.payment_url;
        } else {
          showToast('❌ Gagal membuat pembayaran: ' + (data.messages?.error || 'Unknown error'), 'bg-danger');
          btn.innerHTML = '<i class="bi bi-shield-lock me-2"></i>Lanjutkan ke Pembayaran';
          btn.disabled = false;
        }
      } catch (error) {
        showToast('❌ Terjadi kesalahan pada sistem pembayaran.', 'bg-danger');
        btn.innerHTML = '<i class="bi bi-shield-lock me-2"></i>Lanjutkan ke Pembayaran';
        btn.disabled = false;
      }
    }

    function submitOrder() {
      // Not used anymore, left for compatibility if needed. See submitOrderDoku.
    }

    function simulateOrderProgress() {
      [{ id: 'lt-2', bar: 40, delay: 2000 }, { id: 'lt-3', bar: 70, delay: 5000 }, { id: 'lt-4', bar: 100, delay: 9000 }].forEach(s => {
        setTimeout(() => { document.getElementById(s.id).classList.add('done'); document.getElementById('progress-bar').style.width = s.bar + '%'; }, s.delay);
      });
    }

    function resetOrder() { window.location.href = '<?= base_url('menu') ?>'; }
    window.addEventListener('DOMContentLoaded', () => { renderCart(); });
  </script>
<?= $this->endSection() ?>
