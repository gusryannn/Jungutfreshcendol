<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
  .failed-hero {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    padding: 2rem;
  }

  .failed-card {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 12px 48px rgba(239, 68, 68, .1);
    padding: 3rem 2.5rem;
    max-width: 480px;
    width: 100%;
    text-align: center;
  }

  .failed-icon { font-size: 4.5rem; margin-bottom: 1.2rem; display: block; }

  .failed-card h2 {
    font-family: 'Playfair Display', serif;
    color: #1f2937;
    font-size: 1.6rem;
    margin-bottom: .5rem;
  }

  .failed-card p { color: #6b7280; line-height: 1.7; margin-bottom: 1.5rem; }

  .btn-retry {
    display: inline-block;
    background: linear-gradient(135deg, #2fa855, #1a7a3a);
    color: #fff;
    padding: .8rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    font-size: .95rem;
    transition: all .25s;
  }

  .btn-retry:hover { transform: translateY(-2px); color: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="failed-hero">
  <div class="failed-card">
    <span class="failed-icon">😕</span>
    <h2><?= esc($title) ?></h2>
    <p><?= esc($message) ?></p>
    <a href="<?= base_url('customer/auth?tab=register') ?>" class="btn-retry">
      <i class="bi bi-arrow-repeat me-2"></i>Daftar Ulang
    </a>
    <div class="mt-3">
      <a href="<?= base_url('menu') ?>" class="text-muted" style="font-size:.82rem; text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Menu
      </a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
