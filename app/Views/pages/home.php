<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
  /* Mencegah FOUC (elemen muncul sesaat sebelum animasi GSAP) */
  .hero-content .hero-tag { opacity: 0; transform: translateY(20px); }
  .hero-content h1 { opacity: 0; transform: translateY(30px); }
  .hero-content .hero-desc { opacity: 0; transform: translateY(20px); }
  .hero-content .btn { opacity: 0; transform: translateY(20px); }
  .stat-item { opacity: 0; transform: translateY(20px); }

  /* ============ REVIEW SECTION ============ */
  .review-section {
    background: linear-gradient(180deg, #f7f3ee 0%, #fff 100%);
  }

  /* Rata-rata rating */
  .review-avg-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    background: linear-gradient(135deg, var(--hijau, #2fa855), #134a28);
    color: #fff;
    border-radius: 1.5rem;
    padding: 1.5rem 2.5rem;
    max-width: 280px;
    margin: 0 auto 2.5rem;
    box-shadow: 0 8px 30px rgba(47,168,85,.25);
    animation: fadeInUp .5s ease;
  }
  .review-avg-num {
    font-size: 3.5rem;
    font-weight: 900;
    line-height: 1;
    font-family: 'Playfair Display', serif;
  }
  .review-avg-stars {
    font-size: 1.5rem;
    letter-spacing: 2px;
    color: #ffd93d;
    margin: .3rem 0;
  }
  .review-avg-label {
    font-size: .85rem;
    opacity: .85;
  }

  /* Form card */
  .review-form-card {
    background: #fff;
    border-radius: 1.25rem;
    box-shadow: 0 4px 24px rgba(0,0,0,.07);
    padding: 1.5rem;
    max-width: 680px;
    margin: 0 auto 2rem;
    border: 1.5px solid #eee;
    transition: box-shadow .2s;
  }
  .review-form-card:hover {
    box-shadow: 0 8px 36px rgba(47,168,85,.12);
  }
  .review-form-header {
    display: flex;
    align-items: center;
    gap: .9rem;
    margin-bottom: 1rem;
  }
  .review-form-avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2fa855, #134a28);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; font-weight: 800;
    flex-shrink: 0;
  }
  .review-form-name { font-weight: 700; font-size: .97rem; }
  .review-form-sub  { font-size: .8rem; color: #888; }

  /* Star picker */
  .star-picker {
    display: flex;
    gap: .35rem;
    font-size: 2rem;
  }
  .star-pick {
    color: #ddd;
    cursor: pointer;
    transition: color .15s, transform .15s;
    user-select: none;
    line-height: 1;
  }
  .star-pick.active, .star-pick:hover { color: #ffd93d; transform: scale(1.15); }

  /* Textarea */
  .review-textarea {
    width: 100%;
    border: 1.5px solid #e0e0e0;
    border-radius: .75rem;
    padding: .75rem 1rem;
    font-family: inherit;
    font-size: .93rem;
    resize: vertical;
    transition: border-color .2s;
    outline: none;
  }
  .review-textarea:focus { border-color: #2fa855; box-shadow: 0 0 0 3px rgba(47,168,85,.1); }

  /* Submit button */
  .review-submit-btn {
    background: linear-gradient(135deg, #2fa855, #134a28);
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: .5rem 1.4rem;
    font-size: .9rem;
    font-weight: 600;
    cursor: pointer;
    transition: opacity .2s, transform .1s;
  }
  .review-submit-btn:hover  { opacity: .88; }
  .review-submit-btn:active { transform: scale(.97); }
  .review-submit-btn:disabled { opacity: .5; cursor: not-allowed; }

  /* Form message */
  .review-form-msg {
    padding: .6rem 1rem;
    border-radius: .6rem;
    font-size: .88rem;
    font-weight: 500;
  }
  .review-form-msg.success { background: #e8f5e9; color: #2e7d32; }
  .review-form-msg.error   { background: #ffebee; color: #c62828; }

  /* CTA login */
  .review-login-cta {
    text-align: center;
    background: #fff;
    border: 2px dashed #c8e6c9;
    border-radius: 1.25rem;
    padding: 2rem;
    max-width: 480px;
    margin: 0 auto 2.5rem;
  }
  .review-cta-icon {
    font-size: 2.5rem;
    color: #2fa855;
    display: block;
    margin-bottom: .75rem;
  }

  /* List ulasan */
  .review-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.25rem;
  }
  .review-card {
    background: #fff;
    border-radius: 1rem;
    padding: 1.25rem;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    border: 1px solid #f0f0f0;
    transition: transform .2s, box-shadow .2s;
    animation: reviewSlideIn .4s ease;
  }
  .review-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(47,168,85,.1);
  }
  @keyframes reviewSlideIn {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .review-card-header {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin-bottom: .75rem;
  }
  .review-card-avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2fa855, #134a28);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: .95rem; font-weight: 800;
    flex-shrink: 0;
  }
  .review-card-name  { font-weight: 700; font-size: .9rem; }
  .review-card-date  { font-size: .75rem; color: #aaa; }
  .review-card-stars { font-size: 1rem; color: #ffd93d; letter-spacing: 1px; margin-bottom: .5rem; }
  .review-card-text  { font-size: .9rem; color: #444; line-height: 1.6; }

  /* Kosong */
  .review-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem 1rem;
    color: #bbb;
  }
  .review-empty i { font-size: 2.5rem; display: block; margin-bottom: .5rem; }

  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
</style>
<?= $this->endSection() ?>


<?= $this->section('content') ?>

  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 hero-content">
          <span class="hero-tag">🌿 Dibuat Segar Setiap Hari</span>
          <h1>
            Cendol Tradisional
            <em>Paling Segar!</em>
          </h1>
          <p class="hero-desc">
            Sajian cendol autentik dengan santan segar, gula jawa pilihan, dan es batu kristal —
            mewarisi resep nenek moyang sejak 1987.
          </p>
          <div class="d-flex gap-3 flex-wrap">
            <a href="<?= base_url('menu') ?>" class="btn-hijau btn">
              <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Menu
            </a>
            <a href="<?= base_url('about') ?>" class="btn-outline-coklat btn">
              Cerita Kami <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats -->
  <div class="stats-row">
    <div class="container">
      <div class="row g-3 text-center">
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num" data-count="5000">0</div>
          <div class="stat-label">Pelanggan Puas / Bulan</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num" data-count="4">0</div>
          <div class="stat-label">Varian Menu</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num" data-count="37">0</div>
          <div class="stat-label">Tahun Berpengalaman</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num" data-count="1">0</div>
          <div class="stat-label">Outlet di Bali</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Proses Bisnis / Alur -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5 fade-in">
        <p class="text-muted text-uppercase fw-600 ls-2" style="letter-spacing:.12rem">Alur Layanan</p>
        <h2 class="section-title">Bagaimana <span>Cara Pesan?</span></h2>
        <div class="divider-leaf mx-auto"></div>
      </div>
      <div class="row g-4">
        <div class="col-6 col-md-4 col-lg-2 fade-in">
          <div class="step-box">
            <div class="step-num">1</div>
            <div class="step-icon"><i class="bi bi-grid-3x3-gap-fill"></i></div>
            <div class="step-title">Pilih Menu</div>
            <div class="step-desc">Jelajahi varian cendol &amp; minuman kami</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 fade-in">
          <div class="step-box">
            <div class="step-num">2</div>
            <div class="step-icon"><i class="bi bi-bag-plus-fill"></i></div>
            <div class="step-title">Tambah Keranjang</div>
            <div class="step-desc">Atur jumlah &amp; kustomisasi selera</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 fade-in">
          <div class="step-box">
            <div class="step-num">3</div>
            <div class="step-icon"><i class="bi bi-person-lines-fill"></i></div>
            <div class="step-title">Isi Data</div>
            <div class="step-desc">Masukkan nama, alamat, &amp; metode bayar</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 fade-in">
          <div class="step-box">
            <div class="step-num">4</div>
            <div class="step-icon"><i class="bi bi-credit-card-2-front-fill"></i></div>
            <div class="step-title">Bayar</div>
            <div class="step-desc">Transfer / QRIS / COD tersedia</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 fade-in">
          <div class="step-box">
            <div class="step-num">5</div>
            <div class="step-icon"><i class="bi bi-truck"></i></div>
            <div class="step-title">Diproses</div>
            <div class="step-desc">Tim kami menyiapkan pesanan segar</div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 fade-in">
          <div class="step-box">
            <div class="step-num">6</div>
            <div class="step-icon"><i class="bi bi-emoji-smile-fill"></i></div>
            <div class="step-title">Diterima!</div>
            <div class="step-desc">Nikmati kesegaran cendol di mana saja</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Menu Preview -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="row align-items-center mb-4 fade-in">
        <div class="col">
          <h2 class="section-title">Menu <span>Unggulan</span></h2>
          <div class="divider-leaf"></div>
        </div>
        <div class="col-auto">
          <a href="<?= base_url('menu') ?>" class="btn-hijau btn">Lihat Semua</a>
        </div>
      </div>
      <div class="row g-4" id="featured-menu"></div>
    </div>
  </section>

  <!-- ===== ULASAN PELANGGAN (Live Review) ===== -->
  <section class="py-5 review-section" id="ulasan">
    <div class="container">

      <!-- Header -->
      <div class="text-center mb-5 fade-in">
        <p class="text-muted text-uppercase fw-600 ls-2" style="letter-spacing:.12rem">Cerita Mereka</p>
        <h2 class="section-title">Ulasan <span>Pelanggan</span></h2>
        <div class="divider-leaf mx-auto"></div>
        <p class="text-muted mt-2">Bacaan nyata dari pelanggan setia kami</p>
      </div>

      <!-- Rata-rata rating -->
      <div class="review-avg-box fade-in" id="review-avg-box" style="display:none;">
        <div class="review-avg-num" id="review-avg-num">0</div>
        <div class="review-avg-stars" id="review-avg-stars"></div>
        <div class="review-avg-label" id="review-avg-label">0 ulasan</div>
      </div>

      <!-- FORM ULASAN — hanya jika login -->
      <?php if (session()->get('customer_logged_in')): ?>
      <div class="review-form-card fade-in mb-5" id="review-form-card">
        <div class="review-form-header">
          <span class="review-form-avatar"><?= strtoupper(substr(session()->get('customer_name'), 0, 1)) ?></span>
          <div>
            <div class="review-form-name"><?= esc(session()->get('customer_name')) ?></div>
            <div class="review-form-sub">Tulis ulasanmu tentang Jungut Fresh Cendol</div>
          </div>
        </div>

        <!-- Star rating picker -->
        <div class="star-picker mb-3" id="star-picker">
          <span class="star-pick" data-val="1">★</span>
          <span class="star-pick" data-val="2">★</span>
          <span class="star-pick" data-val="3">★</span>
          <span class="star-pick" data-val="4">★</span>
          <span class="star-pick" data-val="5">★</span>
        </div>
        <input type="hidden" id="review-rating" value="0">

        <textarea id="review-comment" class="review-textarea"
          placeholder="Bagikan pengalaman Anda... (min 5, maks 500 karakter)" rows="3" maxlength="500"></textarea>
        <div class="d-flex justify-content-between align-items-center mt-2">
          <small class="text-muted"><span id="char-count">0</span>/500 karakter</small>
          <button class="review-submit-btn" id="review-submit-btn" onclick="submitReview()">
            <i class="bi bi-send-fill me-1"></i> Kirim Ulasan
          </button>
        </div>
        <div id="review-form-msg" class="review-form-msg mt-2" style="display:none;"></div>
      </div>
      <?php else: ?>
      <!-- CTA login -->
      <div class="review-login-cta fade-in mb-5">
        <i class="bi bi-chat-heart-fill review-cta-icon"></i>
        <h5 class="mb-1">Bagikan Pengalamanmu!</h5>
        <p class="text-muted mb-3">Login dulu untuk bisa memberi rating & ulasan. Gratis!</p>
        <a href="<?= base_url('customer/auth?redirect=') ?>#ulasan" class="btn-hijau btn">
          <i class="bi bi-person-circle me-2"></i>Masuk / Daftar
        </a>
      </div>
      <?php endif; ?>

      <!-- Daftar ulasan -->
      <div id="review-list" class="review-list">
        <div class="text-center py-5 text-muted" id="review-loading">
          <div class="spinner-border spinner-border-sm me-2" role="status"></div>Memuat ulasan...
        </div>
      </div>

    </div>
  </section>

  <!-- Promo Banner -->
  <section class="py-5">
    <div class="container fade-in">
      <div class="p-5 rounded-4 text-white text-center"
        style="background:linear-gradient(135deg,var(--hijau),var(--coklat));">
        <h2 class="fw-900 mb-2" style="font-family:'Playfair Display',serif;font-size:2rem;">
          🎉 Promo Spesial Hari Ini!
        </h2>
        <p class="mb-3" style="opacity:.9;font-size:1.05rem;">
          Beli 3 cup cendol, gratis 1 cup topping favorit. Berlaku sampai stok habis!
        </p>
        <a href="<?= base_url('menu') ?>" class="btn btn-light fw-700 rounded-pill px-4">
          Pesan Sekarang <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>
  </section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  <script>
    gsap.registerPlugin(ScrollTrigger);

    function renderFeatured() {
      const featured = menuData.filter(m => m.badge === 'best' || m.badge === 'sold' || m.id <= 4).slice(0, 4);
      const grid = document.getElementById('featured-menu');
      if (!grid) return;
      grid.innerHTML = '';
      featured.forEach(item => {
        const col = document.createElement('div');
        col.className = 'col-sm-6 col-lg-3';
        col.innerHTML = buildCard(item);
        grid.appendChild(col);
      });
    }

    function animateCounters() {
      document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count);
        let count = 0;
        const step = Math.ceil(target / 60);
        const interval = setInterval(() => {
          count = Math.min(count + step, target);
          el.textContent = count.toLocaleString('id-ID') + (target >= 1000 ? '+' : '');
          if (count >= target) clearInterval(interval);
        }, 25);
      });
    }

    function initHeroAnimation() {
      gsap.to('.hero-content .hero-tag', { duration: .6, y: 0, opacity: 1, delay: .3 });
      gsap.to('.hero-content h1', { duration: .8, y: 0, opacity: 1, delay: .5 });
      gsap.to('.hero-content .hero-desc', { duration: .7, y: 0, opacity: 1, delay: .7 });
      gsap.to('.hero-content .btn', { duration: .6, y: 0, opacity: 1, delay: .9, stagger: .15 });
      gsap.to('.stat-item', { duration: .6, y: 0, opacity: 1, delay: 1, stagger: .1, scrollTrigger: { trigger: '.stats-row', start: 'top 80%' } });
    }

    window.addEventListener('DOMContentLoaded', () => {
      const splash = document.getElementById('splash');
      if (splash && splash.style.display !== 'none') {
        document.addEventListener('splashFinished', () => {
          initHeroAnimation();
          animateCounters();
          renderFeatured();
        });
      } else {
        initHeroAnimation();
        animateCounters();
        renderFeatured();
      }

      // ===== REVIEW =====
      loadReviews();
      setInterval(loadReviews, 15000); // auto-refresh tiap 15 detik

      // Star picker
      const stars = document.querySelectorAll('.star-pick');
      stars.forEach(star => {
        star.addEventListener('click', () => {
          const val = parseInt(star.dataset.val);
          document.getElementById('review-rating').value = val;
          stars.forEach((s, i) => {
            s.classList.toggle('active', i < val);
          });
        });
        star.addEventListener('mouseenter', () => {
          const val = parseInt(star.dataset.val);
          stars.forEach((s, i) => s.classList.toggle('active', i < val));
        });
        star.addEventListener('mouseleave', () => {
          const picked = parseInt(document.getElementById('review-rating')?.value || 0);
          stars.forEach((s, i) => s.classList.toggle('active', i < picked));
        });
      });

      // Char counter
      const textarea = document.getElementById('review-comment');
      if (textarea) {
        textarea.addEventListener('input', () => {
          document.getElementById('char-count').textContent = textarea.value.length;
        });
      }
    });

    // ===== Load ulasan dari server =====
    function loadReviews() {
      fetch('<?= base_url('review/getAll') ?>')
        .then(r => r.json())
        .then(data => {
          if (data.status !== 'success') return;

          // Rata-rata
          const avgBox = document.getElementById('review-avg-box');
          if (data.total > 0 && avgBox) {
            document.getElementById('review-avg-num').textContent = data.avg;
            document.getElementById('review-avg-stars').innerHTML = renderStarsHtml(Math.round(data.avg));
            document.getElementById('review-avg-label').textContent = data.total + ' ulasan';
            avgBox.style.display = 'flex';
          }

          // Daftar kartu
          const list = document.getElementById('review-list');
          if (!list) return;

          if (data.reviews.length === 0) {
            list.innerHTML = `
              <div class="review-empty">
                <i class="bi bi-chat-dots"></i>
                <p>Belum ada ulasan. Jadilah yang pertama!</p>
              </div>`;
            return;
          }

          list.innerHTML = data.reviews.map(r => `
            <div class="review-card">
              <div class="review-card-header">
                <div class="review-card-avatar">${r.customer_name.charAt(0).toUpperCase()}</div>
                <div>
                  <div class="review-card-name">${escHtml(r.customer_name)}</div>
                  <div class="review-card-date">${formatDate(r.created_at)}</div>
                </div>
              </div>
              <div class="review-card-stars">${renderStarsHtml(r.rating)}</div>
              <div class="review-card-text">"${escHtml(r.comment)}"</div>
            </div>
          `).join('');
        })
        .catch(err => console.error('Review load error:', err));
    }

    // ===== Submit ulasan =====
    function submitReview() {
      const rating  = parseInt(document.getElementById('review-rating')?.value || 0);
      const comment = (document.getElementById('review-comment')?.value || '').trim();
      const msgEl   = document.getElementById('review-form-msg');
      const btn     = document.getElementById('review-submit-btn');

      if (rating < 1) { showFormMsg('Pilih rating bintang terlebih dahulu.', 'error'); return; }
      if (comment.length < 5) { showFormMsg('Ulasan minimal 5 karakter.', 'error'); return; }

      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...';

      const fd = new FormData();
      fd.append('rating', rating);
      fd.append('comment', comment);

      fetch('<?= base_url('review/submit') ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          if (data.status === 'success') {
            showFormMsg('✅ ' + data.message, 'success');
            document.getElementById('review-comment').value = '';
            document.getElementById('review-rating').value = '0';
            document.querySelectorAll('.star-pick').forEach(s => s.classList.remove('active'));
            document.getElementById('char-count').textContent = '0';
            // Sembunyikan form setelah sukses
            setTimeout(() => {
              const card = document.getElementById('review-form-card');
              if (card) card.innerHTML = `<div style="text-align:center;padding:1rem;color:#2e7d32;font-weight:600;">🌿 Ulasanmu sudah terkirim! Terima kasih.</div>`;
            }, 1500);
            loadReviews();
          } else {
            showFormMsg('⚠️ ' + data.message, 'error');
          }
        })
        .catch(() => showFormMsg('Gagal mengirim. Coba lagi.', 'error'))
        .finally(() => {
          btn.disabled = false;
          btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Ulasan';
        });
    }

    function showFormMsg(text, type) {
      const el = document.getElementById('review-form-msg');
      if (!el) return;
      el.textContent = text;
      el.className = 'review-form-msg ' + type;
      el.style.display = 'block';
      setTimeout(() => { el.style.display = 'none'; }, 4000);
    }

    function renderStarsHtml(rating) {
      let html = '';
      for (let i = 1; i <= 5; i++) html += i <= rating ? '★' : '☆';
      return html;
    }

    function escHtml(str) {
      return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function formatDate(dtStr) {
      if (!dtStr) return '';
      const d = new Date(dtStr.replace(' ','T'));
      return d.toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
    }
  </script>
<?= $this->endSection() ?>
