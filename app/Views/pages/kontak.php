<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5 fade-in">
        <h1 class="section-title">Hubungi <span>Kami</span></h1>
        <div class="divider-leaf mx-auto"></div>
        <p class="text-muted">Ada pertanyaan? Kami dengan senang hati membantu!</p>
      </div>

      <!-- Info Cards -->
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="kontak-card">
            <div class="kontak-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <h6 class="fw-700">Lokasi Utama</h6>
            <p class="text-muted mt-2 mb-0">Jl. Turi No.21 , Kesiman,<br>Denpasar, Bali 80235</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="kontak-card">
            <div class="kontak-icon"><i class="bi bi-whatsapp"></i></div>
            <h6 class="fw-700">WhatsApp &amp; Telepon</h6>
            <p class="text-muted mt-2 mb-0">
              <a href="https://wa.me/6285875824679" class="text-decoration-none text-success fw-600">
                +62 858-7582-4679
              </a><br>Buka 07.00 – 20.00 WITA
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="kontak-card">
            <div class="kontak-icon"><i class="bi bi-envelope-fill"></i></div>
            <h6 class="fw-700">Email</h6>
            <p class="text-muted mt-2 mb-0">
              <a href="mailto:cendoljungutfresh@gmail.com" class="text-decoration-none fw-600"
                style="color:var(--hijau);">
                cendoljungutfresh@gmail.com
              </a><br>Balasan dalam 24 jam
            </p>
          </div>
        </div>
      </div>

      <!-- Form + Map -->
      <div class="row g-5 align-items-start">
        <!-- Formulir Pesan -->
        <div class="col-lg-6">
          <div class="bg-white p-4 rounded-4 shadow-sm">
            <h5 class="fw-700 mb-4" style="color:var(--coklat);">Kirim Pesan</h5>
            <form action="https://formsubmit.co/cendoljungutfresh@gmail.com" method="POST">
              <!-- FormSubmit config -->
              <input type="hidden" name="_captcha" value="false">
              <!-- Anda bisa mengaktifkan baris di bawah ini untuk redirect kembali ke web Anda setelah berhasil -->
              <!-- <input type="hidden" name="_next" value="http://localhost/cendoltes/ci/public/kontak"> -->

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama</label>
                  <input type="text" name="name" id="k-nama" class="form-control" placeholder="Nama kamu" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" id="k-email" class="form-control" placeholder="email@kamu.com" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Subjek</label>
                  <select name="_subject" id="k-subjek" class="form-select" required>
                    <option>Pertanyaan Umum</option>
                    <option>Keluhan Pesanan</option>
                    <option>Kerjasama / Partnership</option>
                    <option>Saran &amp; Masukan</option>
                    <option>Lainnya</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label">Pesan</label>
                  <textarea name="message" id="k-pesan" class="form-control" rows="4" placeholder="Tulis pesanmu di sini…" required></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn-hijau btn w-100">
                    <i class="bi bi-send-fill me-2"></i>Kirim Pesan
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Map & Jam Buka -->
        <div class="col-lg-6">
          <div class="map-frame mb-4" style="height:280px;">
            <iframe src="https://maps.google.com/maps?q=Jl.%20Turi%20No.21%20,%20Kesiman,Denpasar,%20Bali%2080235&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="280" style="border:0;"
              loading="lazy" allowfullscreen>
            </iframe>
          </div>
          <div class="bg-white p-4 rounded-4 shadow-sm">
            <h6 class="fw-700 mb-3" style="color:var(--coklat);">🕐 Jam Operasional</h6>
            <table class="table table-sm mb-0">
              <tbody>
                <tr>
                  <td>Senin – Jumat</td>
                  <td class="text-end fw-600 text-success">07.00 – 20.00</td>
                </tr>
                <tr>
                  <td>Sabtu</td>
                  <td class="text-end fw-600 text-success">07.00 – 21.00</td>
                </tr>
                <tr>
                  <td>Minggu &amp; Hari Raya</td>
                  <td class="text-end fw-600 text-success">08.00 – 19.00</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Store -->
      <div class="mt-5">
        <h4 class="section-title mb-4 text-center">Lokasi <span>Cabang</span></h4>
        <div class="row g-4 justify-content-center">
          <div class="col-md-3">
            <div class="kontak-card">
              <div style="font-size:2rem;">📍</div>
              <h6 class="fw-700 mt-2">Kesiman (Pusat)</h6>
              <p class="text-muted small">Jl. Turi No. 21</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  <!-- Skrip kirimPesan dihapus karena menggunakan form standar FormSubmit -->
<?= $this->endSection() ?>
