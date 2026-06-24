<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
  .success-hero {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f0faf3 0%, #e8f5e9 100%);
    padding: 2rem;
  }

  .success-card {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 12px 48px rgba(47, 168, 85, .12);
    padding: 3rem 2.5rem;
    max-width: 500px;
    width: 100%;
    text-align: center;
  }

  .success-icon {
    font-size: 5rem;
    animation: successPop .6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
    display: block;
    margin-bottom: 1.2rem;
  }

  @keyframes successPop {
    from { transform: scale(0); opacity: 0; }
    to   { transform: scale(1); opacity: 1; }
  }

  .confetti-burst {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    pointer-events: none;
    z-index: 9999;
    overflow: hidden;
  }

  .confetti-piece {
    position: absolute;
    width: 10px;
    height: 10px;
    border-radius: 2px;
    animation: confettiFall 3s ease-in forwards;
  }

  @keyframes confettiFall {
    0%   { transform: translateY(-20px) rotate(0deg); opacity: 1; }
    100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
  }

  .success-card h2 {
    font-family: 'Playfair Display', serif;
    color: #1f2937;
    font-size: 1.8rem;
    margin-bottom: .5rem;
  }

  .success-card p { color: #6b7280; line-height: 1.7; margin-bottom: 1.5rem; }

  .btn-primary-cendol {
    display: inline-block;
    background: linear-gradient(135deg, #2fa855, #1a7a3a);
    color: #fff;
    padding: .9rem 2.5rem;
    border-radius: 50px;
    font-weight: 700;
    text-decoration: none;
    font-size: 1rem;
    transition: all .25s;
    box-shadow: 0 4px 16px rgba(47,168,85,.35);
  }

  .btn-primary-cendol:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(47,168,85,.45);
    color: #fff;
  }

  .name-badge {
    display: inline-block;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #166534;
    font-weight: 700;
    padding: .3rem 1rem;
    border-radius: 50px;
    font-size: 1rem;
    margin: .5rem 0 1rem;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="confetti-burst" id="confetti"></div>

<section class="success-hero">
  <div class="success-card">
    <span class="success-icon">🎉</span>
    <h2>Email Terverifikasi!</h2>
    <div class="name-badge">Halo, <?= esc($name) ?>! 👋</div>
    <p>Akunmu sudah aktif. Sekarang kamu bisa login dan menikmati semua menu cendol segar kami!</p>

    <a href="<?= base_url('customer/auth?tab=login') ?>" class="btn-primary-cendol">
      <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
    </a>

    <div class="mt-3">
      <a href="<?= base_url('menu') ?>" class="text-muted" style="font-size:.82rem; text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i>Lihat Menu Dulu
      </a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // Confetti burst!
  window.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('confetti');
    const colors = ['#2fa855','#f59e0b','#ef4444','#3b82f6','#a855f7','#f97316','#10b981'];
    for (let i = 0; i < 80; i++) {
      const piece = document.createElement('div');
      piece.className = 'confetti-piece';
      piece.style.left = Math.random() * 100 + 'vw';
      piece.style.background = colors[Math.floor(Math.random() * colors.length)];
      piece.style.animationDelay = Math.random() * 2 + 's';
      piece.style.animationDuration = (2 + Math.random() * 2) + 's';
      piece.style.transform = `rotate(${Math.random() * 360}deg)`;
      container.appendChild(piece);
    }
    setTimeout(() => container.remove(), 5000);
  });
</script>
<?= $this->endSection() ?>
