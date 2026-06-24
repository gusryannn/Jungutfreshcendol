<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
  .auth-hero {
    min-height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #f0faf3 0%, #e8f5e9 50%, #f5fff7 100%);
    padding: 2rem 0;
  }

  .auth-card {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 12px 48px rgba(47, 168, 85, 0.12);
    overflow: hidden;
  }

  .auth-left {
    background: linear-gradient(145deg, #2fa855 0%, #1a7a3a 100%);
    padding: 3rem 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: #fff;
    position: relative;
    overflow: hidden;
  }

  .auth-left::before {
    content: '🍵';
    font-size: 180px;
    position: absolute;
    right: -30px;
    bottom: -30px;
    opacity: 0.12;
    line-height: 1;
  }

  .auth-left h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
    line-height: 1.3;
  }

  .auth-left p {
    opacity: 0.88;
    font-size: 0.95rem;
    line-height: 1.7;
  }

  .auth-left .benefit-item {
    display: flex;
    align-items: center;
    gap: .7rem;
    margin-top: .9rem;
    font-size: .9rem;
    opacity: .9;
  }

  .auth-left .benefit-item i {
    width: 28px;
    height: 28px;
    background: rgba(255,255,255,.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 13px;
  }

  .auth-right {
    padding: 2.5rem 2.5rem;
  }

  /* Tabs */
  .auth-tabs {
    display: flex;
    gap: 0;
    background: #f0faf3;
    border-radius: 14px;
    padding: 5px;
    margin-bottom: 1.8rem;
  }

  .auth-tab-btn {
    flex: 1;
    border: none;
    background: transparent;
    padding: .65rem 1rem;
    border-radius: 10px;
    font-size: .9rem;
    font-weight: 600;
    color: #6b7280;
    cursor: pointer;
    transition: all .25s ease;
  }

  .auth-tab-btn.active {
    background: #fff;
    color: #2fa855;
    box-shadow: 0 2px 8px rgba(47,168,85,.15);
  }

  .auth-tab-btn:hover:not(.active) {
    color: #2fa855;
  }

  /* Form */
  .auth-form { display: none; }
  .auth-form.active { display: block; }

  .form-floating-group {
    position: relative;
    margin-bottom: 1rem;
  }

  .form-floating-group label {
    display: block;
    font-size: .82rem;
    font-weight: 600;
    color: #4b5563;
    margin-bottom: .35rem;
  }

  .auth-input {
    width: 100%;
    padding: .75rem 1rem .75rem 2.8rem;
    border: 1.5px solid #e5e7eb;
    border-radius: 12px;
    font-size: .93rem;
    color: #1f2937;
    background: #fafafa;
    transition: all .2s;
    box-sizing: border-box;
    outline: none;
    -webkit-appearance: none;
  }

  .auth-input:focus {
    border-color: #2fa855;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(47, 168, 85, 0.12);
  }

  .input-icon {
    position: absolute;
    left: .9rem;
    bottom: .8rem;
    color: #9ca3af;
    font-size: 1rem;
    pointer-events: none;
  }

  .btn-auth {
    width: 100%;
    padding: .85rem;
    background: linear-gradient(135deg, #2fa855, #1a7a3a);
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    margin-top: .5rem;
    transition: all .25s ease;
    letter-spacing: .3px;
    box-shadow: 0 4px 16px rgba(47,168,85,.3);
  }

  .btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(47,168,85,.4);
  }

  .btn-auth:active { transform: translateY(0); }

  .divider-text {
    text-align: center;
    color: #9ca3af;
    font-size: .82rem;
    position: relative;
    margin: 1.2rem 0;
  }

  .divider-text::before, .divider-text::after {
    content: '';
    position: absolute;
    top: 50%;
    width: 38%;
    height: 1px;
    background: #e5e7eb;
  }

  .divider-text::before { left: 0; }
  .divider-text::after { right: 0; }

  .alert-auth {
    padding: .8rem 1rem;
    border-radius: 10px;
    font-size: .88rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: flex-start;
    gap: .5rem;
  }

  .alert-auth.error {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
  }

  .alert-auth.success {
    background: #f0faf3;
    color: #166534;
    border: 1px solid #86efac;
  }

  .pass-toggle {
    position: absolute;
    right: .9rem;
    bottom: .8rem;
    cursor: pointer;
    color: #9ca3af;
    font-size: 1rem;
  }

  .pass-toggle:hover { color: #2fa855; }

  .strength-bar {
    height: 4px;
    border-radius: 2px;
    background: #e5e7eb;
    margin-top: .3rem;
    overflow: hidden;
    transition: all .3s;
  }

  .strength-fill {
    height: 100%;
    border-radius: 2px;
    transition: width .4s ease, background .4s ease;
    width: 0%;
  }

  @media (max-width: 767px) {
    .auth-left { display: none; }
    .auth-right { padding: 2rem 1.5rem; }
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="auth-hero">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-9 col-lg-11">
        <div class="auth-card">
          <div class="row g-0">

            <!-- Left Panel -->
            <div class="col-md-5 auth-left">
              <div style="font-size:2.8rem; margin-bottom:1rem;">🍵</div>
              <h2>Selamat Datang di JungutFresh Cendol</h2>
              <p>Daftar sekarang dan nikmati cendol tradisional premium langsung ke pintumu!</p>

              <div class="benefit-item">
                <i class="bi bi-bag-heart-fill"></i>
                Pesan kapan saja, di mana saja
              </div>
              <div class="benefit-item">
                <i class="bi bi-truck"></i>
                Pengiriman ke seluruh Bali
              </div>
              <div class="benefit-item">
                <i class="bi bi-bell-fill"></i>
                Notifikasi real-time status pesanan
              </div>
              <div class="benefit-item">
                <i class="bi bi-shield-check"></i>
                Pembayaran aman via DOKU
              </div>
            </div>

            <!-- Right Panel -->
            <div class="col-md-7 auth-right">
              <div class="mb-4">
                <h4 class="fw-700 mb-1" style="color:#1f2937;">Akun Customer</h4>
                <p class="text-muted" style="font-size:.88rem; margin:0;">Masuk atau buat akun baru untuk mulai memesan</p>
              </div>

              <!-- Tabs -->
              <div class="auth-tabs">
                <button class="auth-tab-btn <?= ($tab ?? 'login') === 'login' ? 'active' : '' ?>"
                        id="tab-login" onclick="switchTab('login')">
                  <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
                <button class="auth-tab-btn <?= ($tab ?? 'login') === 'register' ? 'active' : '' ?>"
                        id="tab-register" onclick="switchTab('register')">
                  <i class="bi bi-person-plus me-1"></i> Daftar
                </button>
              </div>

              <!-- LOGIN FORM -->
              <div class="auth-form <?= ($tab ?? 'login') === 'login' ? 'active' : '' ?>" id="form-login">

                <?php if (session()->getFlashdata('login_error')): ?>
                  <div class="alert-auth error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= session()->getFlashdata('login_error') ?>
                  </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('login_success')): ?>
                  <div class="alert-auth success">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= session()->getFlashdata('login_success') ?>
                  </div>
                <?php endif; ?>

                <form action="/customer/login" method="POST" id="loginForm">
                  <input type="hidden" name="redirect" value="<?= esc($redirect ?? 'menu') ?>">

                  <div class="form-floating-group">
                    <label for="login-email">Email</label>
                    <i class="bi bi-envelope-fill input-icon"></i>
                    <input type="email" id="login-email" name="email" class="auth-input"
                           placeholder="email@kamu.com" required autocomplete="email">
                  </div>

                  <div class="form-floating-group">
                    <label for="login-password">Password</label>
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="login-password" name="password" class="auth-input"
                           placeholder="Password kamu" required autocomplete="current-password">
                    <i class="bi bi-eye-slash pass-toggle" id="toggle-login-pass"
                       onclick="togglePass('login-password','toggle-login-pass')"></i>
                  </div>

                  <button type="submit" class="btn-auth" id="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                  </button>
                </form>

                <div class="divider-text">atau</div>
                <p class="text-center text-muted" style="font-size:.88rem;">
                  Belum punya akun?
                  <a href="#" onclick="switchTab('register')" style="color:#2fa855; font-weight:600;">Daftar gratis</a>
                </p>
              </div>

              <!-- REGISTER FORM -->
              <div class="auth-form <?= ($tab ?? 'login') === 'register' ? 'active' : '' ?>" id="form-register">

                <?php if (session()->getFlashdata('reg_error')): ?>
                  <div class="alert-auth error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= session()->getFlashdata('reg_error') ?>
                  </div>
                <?php endif; ?>

                <form action="/customer/register" method="POST" id="registerForm">
                  <input type="hidden" name="redirect" value="<?= esc($redirect ?? 'menu') ?>">

                  <div class="form-floating-group">
                    <label for="reg-name">Nama Lengkap</label>
                    <i class="bi bi-person-fill input-icon"></i>
                    <input type="text" id="reg-name" name="name" class="auth-input"
                           placeholder="Nama kamu" required autocomplete="name">
                  </div>

                  <div class="form-floating-group">
                    <label for="reg-email">Email</label>
                    <i class="bi bi-envelope-fill input-icon"></i>
                    <input type="email" id="reg-email" name="email" class="auth-input"
                           placeholder="email@kamu.com" required autocomplete="email">
                  </div>

                  <div class="form-floating-group">
                    <label for="reg-password">Password <small class="text-muted fw-400">(min. 6 karakter)</small></label>
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="reg-password" name="password" class="auth-input"
                           placeholder="Buat password" required oninput="checkStrength(this.value)"
                           autocomplete="new-password">
                    <i class="bi bi-eye-slash pass-toggle" id="toggle-reg-pass"
                       onclick="togglePass('reg-password','toggle-reg-pass')"></i>
                    <div class="strength-bar mt-1">
                      <div class="strength-fill" id="strength-fill"></div>
                    </div>
                  </div>

                  <div class="form-floating-group">
                    <label for="reg-confirm">Konfirmasi Password</label>
                    <i class="bi bi-lock-fill input-icon"></i>
                    <input type="password" id="reg-confirm" name="confirm_password" class="auth-input"
                           placeholder="Ulangi password" required autocomplete="new-password">
                    <i class="bi bi-eye-slash pass-toggle" id="toggle-reg-confirm"
                       onclick="togglePass('reg-confirm','toggle-reg-confirm')"></i>
                  </div>

                  <button type="submit" class="btn-auth" id="btn-register">
                    <i class="bi bi-person-check me-2"></i> Daftar Sekarang
                  </button>
                </form>

                <div class="divider-text">atau</div>
                <p class="text-center text-muted" style="font-size:.88rem;">
                  Sudah punya akun?
                  <a href="#" onclick="switchTab('login')" style="color:#2fa855; font-weight:600;">Masuk</a>
                </p>
              </div>

              <!-- Back link -->
              <div class="text-center mt-3">
                <a href="<?= base_url('menu') ?>" class="text-muted" style="font-size:.82rem; text-decoration:none;">
                  <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
                </a>
              </div>

            </div><!-- /auth-right -->
          </div><!-- /row -->
        </div><!-- /auth-card -->
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function switchTab(tab) {
    document.querySelectorAll('.auth-tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.getElementById('form-' + tab).classList.add('active');
  }

  function togglePass(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    if (inp.type === 'password') {
      inp.type = 'text';
      ico.classList.replace('bi-eye-slash', 'bi-eye');
    } else {
      inp.type = 'password';
      ico.classList.replace('bi-eye', 'bi-eye-slash');
    }
  }

  function checkStrength(val) {
    const fill = document.getElementById('strength-fill');
    let score = 0;
    if (val.length >= 6) score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const pct  = (score / 5) * 100;
    const clr  = score <= 1 ? '#ef4444' : score <= 3 ? '#f59e0b' : '#22c55e';
    fill.style.width = pct + '%';
    fill.style.background = clr;
  }

  // Loading state on submit
  document.getElementById('loginForm').addEventListener('submit', function () {
    const btn = document.getElementById('btn-login');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    btn.disabled = true;
  });

  document.getElementById('registerForm').addEventListener('submit', function () {
    const pass    = document.getElementById('reg-password').value;
    const confirm = document.getElementById('reg-confirm').value;
    if (pass !== confirm) {
      alert('Konfirmasi password tidak cocok!');
      return false;
    }
    const btn = document.getElementById('btn-register');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mendaftar...';
    btn.disabled = true;
  });
</script>
<?= $this->endSection() ?>
