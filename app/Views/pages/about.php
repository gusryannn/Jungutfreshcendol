<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
  <!-- Hero About -->
  <div style="background:linear-gradient(135deg,var(--hijau),#134a28);color:#fff;padding:5rem 0;">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="badge rounded-pill mb-3"
            style="background:rgba(255,255,255,.2);font-size:.85rem;padding:.5rem 1rem;">
            🌿 Tradisi Sejak 1987
          </span>
          <h1 style="font-family:'Playfair Display',serif;font-size:3rem;font-weight:900;">
            Tentang <em style="font-style:italic;color:var(--coklat-muda);">JungutFreshCendol</em>
          </h1>
          <p style="opacity:.85;line-height:1.8;margin-top:1rem;font-size:1.05rem;">
            Jungut Fresh Cendol merupakan minuman sehat tanpa santan, tanpa pemanis buatan dan tanpa
            pengawet. Dibuat hanya menggunakan susu susu segar, daun pandan asli dan gula aren murni.
          </p>
          <div class="row g-3 mt-3">
            <div class="col-6">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill" style="color:var(--coklat-muda);font-size:1.2rem;"></i>
                <span>100% Bahan Alami</span>
              </div>
            </div>
            <div class="col-6">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill" style="color:var(--coklat-muda);font-size:1.2rem;"></i>
                <span>Tanpa Pengawet</span>
              </div>
            </div>
            <div class="col-6">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill" style="color:var(--coklat-muda);font-size:1.2rem;"></i>
                <span>Halal Bersertifikat</span>
              </div>
            </div>
            <div class="col-6">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill" style="color:var(--coklat-muda);font-size:1.2rem;"></i>
                <span>Produksi Lokal</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <img src="<?= base_url('images/campur.jpeg') ?>" alt="Cendolku" class="about-img"
            onerror="this.src='https://via.placeholder.com/600x400/1e6e3c/ffffff?text=Dapur+CendolKu'" />
        </div>
      </div>
    </div>
  </div>

  <!-- Bahan Utama -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5 fade-in">
        <h2 class="section-title">Bahan <span>Pilihan Kami</span></h2>
        <div class="divider-leaf mx-auto"></div>
        <p class="text-muted">Setiap bahan dipilih dengan teliti untuk menghasilkan cita rasa terbaik</p>
      </div>
      <div class="text-center mb-4">
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Tepung Beras Organik</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Daun Pandan Segar</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Santan Kelapa Segar</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Gula Jawa Asli</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Es Batu Kristal</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Ketan Hitam</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Buah Durian Lokal</span>
        <span class="ingredient-chip"><i class="bi bi-circle-fill"></i> Nangka Matang</span>
      </div>
      <div class="row g-4 mt-3">
        <div class="col-md-4">
          <img src="<?= base_url('images/Pandan.jpeg') ?>" alt="Bahan" class="w-100 rounded-4" style="height:240px;object-fit:cover;"
            onerror="this.style.display='none'" />
        </div>
        <div class="col-md-4">
          <img src="<?= base_url('images/Susu.jpeg') ?>" alt="susu" class="w-100 rounded-4" style="height:240px;object-fit:cover;"
            onerror="this.style.display='none'" />
        </div>
        <div class="col-md-4">
          <img src="<?= base_url('images/gula.jpg') ?>" alt="gula aren" class=" w-100 rounded-4" style="height:240px;object-fit:cover;"
            onerror="this.style.display='none'" />
        </div>
      </div>
    </div>
  </section>

  <!-- Tim -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5 fade-in">
        <h2 class="section-title">Tim <span>Kami</span></h2>
        <div class="divider-leaf mx-auto"></div>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-6 col-md-3 text-center">
          <img src="<?= base_url('images/sintya.jpg') ?>" alt="Sintya Dewi" class="rounded-circle mb-3"
            style="width:100px;height:100px;object-fit:cover;border:3px solid var(--hijau);"
            onerror="this.src='https://via.placeholder.com/100/1e6e3c/ffffff?text=SD'">
          <h6 class="fw-700">Sintya Dewi</h6>
          <span class="badge" style="background:var(--krem2);color:var(--coklat);">Pendiri &amp; Pembuat Utama</span>
        </div>
        <div class="col-6 col-md-3 text-center">
          <img src="https://i.pravatar.cc/200?img=49" alt="Bu Kadek" class="rounded-circle mb-3"
            style="width:100px;height:100px;object-fit:cover;border:3px solid var(--coklat-muda);">
          <h6 class="fw-700">Ni Kadek Suniari</h6>
          <span class="badge" style="background:var(--krem2);color:var(--coklat);">Manajer Operasional</span>
        </div>
        <div class="col-6 col-md-3 text-center">
          <img src="<?= base_url('images/novi.jpg') ?>" alt="Novi" class="rounded-circle mb-3"
            style="width:100px;height:100px;object-fit:cover;border:3px solid var(--hijau-muda);">
          <h6 class="fw-700">Ayu Novi</h6>
          <span class="badge" style="background:var(--krem2);color:var(--coklat);">Digital Marketing</span>
        </div>
        <div class="col-6 col-md-3 text-center">
          <img src="<?= base_url('images/ryan.jpg') ?>" alt="Gus Ryan" class="rounded-circle mb-3"
            style="width:100px;height:100px;object-fit:cover;border:3px solid var(--coklat);">
          <h6 class="fw-700">Gus Ryan</h6>
          <span class="badge" style="background:var(--krem2);color:var(--coklat);">Kurir &amp; Pengiriman</span>
        </div>
      </div>
    </div>
  </section>
<?= $this->endSection() ?>
