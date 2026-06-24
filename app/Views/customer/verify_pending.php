<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
  .verify-hero {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f0faf3 0%, #e8f5e9 100%);
    padding: 2rem;
  }

  .verify-card {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 12px 48px rgba(47, 168, 85, .12);
    padding: 3rem 2.5rem;
    max-width: 520px;
    width: 100%;
    text-align: center;
  }

  .email-icon-wrap {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 3rem;
    animation: floatBounce 2s ease-in-out infinite;
  }

  @keyframes floatBounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }

  .verify-card h2 {
    font-family: 'Playfair Display', serif;
    color: #1f2937;
    font-size: 1.6rem;
    margin-bottom: .5rem;
  }

  .verify-card p { color: #6b7280; line-height: 1.7; }

  .email-highlight {
    display: inline-block;
    background: #f0faf3;
    color: #2fa855;
    font-weight: 700;
    padding: .3rem .9rem;
    border-radius: 50px;
    font-size: .95rem;
    margin: .5rem 0;
  }

  .steps-wrap {
    background: #fafafa;
    border-radius: 14px;
    padding: 1.2rem 1.5rem;
    text-align: left;
    margin: 1.5rem 0;
  }

  .step-item {
    display: flex;
    align-items: flex-start;
    gap: .8rem;
    margin-bottom: .8rem;
    font-size: .88rem;
    color: #4b5563;
  }

  .step-item:last-child { margin-bottom: 0; }

  .step-num {
    width: 24px; height: 24px;
    background: linear-gradient(135deg, #2fa855, #1a7a3a);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .72rem;
    font-weight: 700;
    flex-shrink: 0;
  }

  .btn-back {
    display: inline-block;
    background: linear-gradient(135deg, #2fa855, #1a7a3a);
    color: #fff;
    padding: .8rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    font-size: .95rem;
    transition: all .25s;
    box-shadow: 0 4px 16px rgba(47,168,85,.3);
  }

  .btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(47,168,85,.4);
    color: #fff;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="verify-hero">
  <div class="verify-card">
    <div class="email-icon-wrap">📧</div>

    <h2>Cek Email Kamu!</h2>
    <p>Kami sudah mengirimkan link verifikasi ke:</p>
    <div class="email-highlight"><?= esc($email) ?></div>

    <?php if (!($sent ?? true)): ?>
      <div style="margin-top:1rem; padding:.8rem; background:#fef9c3; border-radius:10px; font-size:.85rem; color:#854d0e;">
        ⚠️ Email mungkin tidak terkirim (cek config SMTP). Tapi akun sudah terdaftar — hubungi admin jika butuh bantuan.
      </div>
    <?php endif; ?>

    <div class="steps-wrap">
      <div class="step-item">
        <div class="step-num">1</div>
        <div>Buka inbox atau folder <strong>Spam</strong> email kamu</div>
      </div>
      <div class="step-item">
        <div class="step-num">2</div>
        <div>Cari email dari <strong>JungutFreshCendol</strong> dengan subjek "Verifikasi Email"</div>
      </div>
      <div class="step-item">
        <div class="step-num">3</div>
        <div>Klik tombol <strong>"Verifikasi Email Saya"</strong> di email tersebut</div>
      </div>
      <div class="step-item">
        <div class="step-num">4</div>
        <div>Login dan mulai pesan cendol segar! 🍵</div>
      </div>
    </div>

    <p style="font-size:.82rem; color:#9ca3af;">Link berlaku selama <strong>24 jam</strong>.</p>

    <a href="<?= base_url('customer/auth?tab=login') ?>" class="btn-back">
      <i class="bi bi-box-arrow-in-right me-2"></i>Kembali ke Login
    </a>

    <div class="mt-3">
      <a href="<?= base_url('menu') ?>" class="text-muted" style="font-size:.82rem; text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
      </a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
