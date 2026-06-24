<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JungutFreshCendol — <?= $title ?? 'Beranda' ?></title>
  <meta name="description"
    content="JungutFreshCendol — Minuman tradisional premium dari Kesiman, Denpasar. Dibuat segar setiap hari tanpa pengawet." />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&family=Satisfy&display=swap"
    rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <!-- Shared CSS -->
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />

  <?= $this->renderSection('styles') ?>
</head>

<body>

  <!-- ============  NAVBAR  ============ -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url() ?>">
        Jungut<span>Fresh<span>Cendol</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
          <li class="nav-item">
            <span class="nav-link text-muted"><i class="bi bi-shield-lock"></i> Admin Panel</span>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <?= $this->renderSection('content') ?>

  <!-- ============  FOOTER  ============ -->
  <footer>
    <div class="container">
      <div class="row g-5">
        <div class="col-md-4">
          <div class="brand mb-2">Jungut<span>Fresh<span>Cendol</span></div>
          <p style="font-size:.9rem;opacity:.7;line-height:1.7;">
            Sajian cendol autentik dengan santan segar, gula jawa pilihan, dan es batu kristal — mewarisi resep nenek
            moyang sejak 1987.
          </p>
          <div class="mt-3">
            <a href="https://www.instagram.com/jungutfreshcendol" class="social-btn" target="_blank"><i class="bi bi-instagram"></i></a>
            <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-btn"><i class="bi bi-tiktok"></i></a>
            <a href="https://wa.me/6285875824679" class="social-btn" target="_blank"><i class="bi bi-whatsapp"></i></a>
          </div>
        </div>
        <div class="col-md-2">
          <p class="fw-700 text-white mb-3">Navigasi</p>
          <div class="d-flex flex-column gap-2">
            <a href="<?= base_url() ?>">Beranda</a>
            <a href="<?= base_url('menu') ?>">Menu</a>
            <a href="<?= base_url('about') ?>">Tentang Kami</a>
            <a href="<?= base_url('kontak') ?>">Kontak</a>
          </div>
        </div>
        <div class="col-md-3">
          <p class="fw-700 text-white mb-3">Jam Buka</p>
          <div style="font-size:.88rem;opacity:.7;line-height:2;">
            <div>Senin–Jumat: 07.00–20.00</div>
            <div>Sabtu: 07.00–21.00</div>
            <div>Minggu: 08.00–19.00</div>
          </div>
        </div>
        <div class="col-md-3">
          <p class="fw-700 text-white mb-3">Newsletter</p>
          <p style="font-size:.88rem;opacity:.7;">Dapatkan promo eksklusif langsung ke emailmu!</p>
          <div class="input-group mt-2">
            <input type="email" class="form-control" placeholder="email@kamu.com"
              style="background:#2a2a2a;border-color:#444;color:#fff;">
            <button class="btn" style="background:var(--hijau);color:#fff;border-color:var(--hijau);">
              <i class="bi bi-send"></i>
            </button>
          </div>
        </div>
      </div>
      <hr class="footer-divider" />
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start" style="font-size:.85rem;opacity:.5;">
          © 2024 CendolJungutFreshBali. All rights reserved.
        </div>
        <div class="col-md-6 text-center text-md-end" style="font-size:.85rem;opacity:.5;">
          Dibuat dengan 💚 di Kesiman, Denpasar
        </div>
      </div>
    </div>
  </footer>

  <!-- Toast -->
  <div class="toast-container">
    <div id="main-toast" class="toast align-items-center text-white border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body" id="toast-msg">Berhasil!</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>

  <!-- Modal Detail Produk -->
  <div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-prod-name">Detail Produk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img id="modal-prod-img" src="" alt="" class="w-100 rounded-3 mb-3"
            style="max-height:220px;object-fit:cover;">
          <p id="modal-prod-desc" class="text-muted"></p>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-700 fs-5" style="color:var(--hijau);" id="modal-prod-price"></span>
            <div class="qty-control">
              <button class="qty-btn"
                onclick="document.getElementById('modal-qty').value=Math.max(1,parseInt(document.getElementById('modal-qty').value)-1)">−</button>
              <input type="number" id="modal-qty" value="1" min="1" max="20"
                style="width:60px;text-align:center;padding:.3rem .1rem;" class="form-control">
              <button class="qty-btn"
                onclick="document.getElementById('modal-qty').value=Math.min(20,parseInt(document.getElementById('modal-qty').value)+1)">+</button>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Catatan khusus</label>
            <input type="text" id="modal-note" class="form-control" placeholder="Misal: kurangi gula, tambah es">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn-hijau btn w-100" id="modal-add-btn" onclick="addFromModal()">
            <i class="bi bi-bag-plus-fill me-2"></i>Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <!-- Shared JS -->
  <script src="<?= base_url('main.js') ?>"></script>



  <?= $this->renderSection('scripts') ?>

  <?php if (session()->getFlashdata('login_success')): ?>
  <script>
    window.addEventListener('DOMContentLoaded', () => {
      showToast('🎉 <?= addslashes(session()->getFlashdata('login_success')) ?>', 'bg-success');
    });
  </script>
  <?php endif; ?>

</body>

</html>
