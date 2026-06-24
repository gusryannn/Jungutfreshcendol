/* =============================================
   DATA MENU
============================================= */
const menuData = [
  {
    id: 1, name: 'Cendol Aren', cat: 'cendol',
    desc: 'Cendol segar dengan gula aren asli pilihan — manis alami, harum, dan menyegarkan. Cocok untuk teman santai di siang hari.',
    price: 10000, badge: 'best', img: 'images/aren.jpeg'
  },
  {
    id: 2, name: 'Cendol Kopi', cat: 'cendol',
    desc: 'Perpaduan unik cendol pandan dengan espresso lokal Bali. Segar, sedikit pahit, dan bikin melek seketika!',
    price: 18000, badge: 'sold', img: 'images/kopi.jpeg'
  },
  {
    id: 3, name: 'Cendol Matcha', cat: 'cendol',
    desc: 'Cendol premium dengan bubuk matcha Jepang asli. Perpaduan pahit matcha dan manisnya santan menciptakan harmoni rasa yang sempurna.',
    price: 14000, badge: 'new', img: 'images/matcha.jpeg'
  },
  {
    id: 4, name: 'Cendol Thaitea', cat: 'cendol',
    desc: 'Inspirasi dari minuman khas Thailand — cendol dengan kuah thai tea creamy yang kaya rempah dan warna oranye cantik yang menggugah selera.',
    price: 15000, badge: '', img: 'images/thaitea.jpeg'
  },
];

/* =============================================
   ZONA ONGKIR — 9 KAB/KOTA BALI
   Berbasis jarak dari Kesiman, Denpasar (toko)
============================================= */
const ONGKIR_ZONA = {
  // Zona Lokal — Kota Denpasar
  'Denpasar': { ongkir: 5000, label: 'Kota Denpasar', estimasi: '30–60 menit', icon: '🏙️', zone: 'local' },
  // Zona Dekat
  'Badung': { ongkir: 10000, label: 'Kab. Badung', estimasi: '45–90 menit', icon: '🌴', zone: 'near' },
  'Gianyar': { ongkir: 15000, label: 'Kab. Gianyar', estimasi: '1–1,5 jam', icon: '🌿', zone: 'near' },
  // Zona Sedang
  'Tabanan': { ongkir: 18000, label: 'Kab. Tabanan', estimasi: '1–2 jam', icon: '🌾', zone: 'medium' },
  'Bangli': { ongkir: 20000, label: 'Kab. Bangli', estimasi: '1,5–2,5 jam', icon: '🌋', zone: 'medium' },
  'Klungkung': { ongkir: 25000, label: 'Kab. Klungkung', estimasi: '1,5–2,5 jam', icon: '⭐', zone: 'medium' },
  // Zona Jauh
  'Karangasem': { ongkir: 35000, label: 'Kab. Karangasem', estimasi: '2,5–3,5 jam', icon: '🏔️', zone: 'far' },
  'Buleleng': { ongkir: 40000, label: 'Kab. Buleleng', estimasi: '3–4 jam', icon: '🌊', zone: 'far' },
  'Jembrana': { ongkir: 45000, label: 'Kab. Jembrana', estimasi: '3–5 jam', icon: '🦁', zone: 'far' },
};

/* =============================================
   STATE
============================================= */
let cart = JSON.parse(localStorage.getItem('cendolku-cart') || '[]');

/* =============================================
   CART HELPERS
============================================= */
function saveCart() {
  localStorage.setItem('cendolku-cart', JSON.stringify(cart));
}

function updateCartCount() {
  const total = cart.reduce((a, c) => a + c.qty, 0);
  const el = document.getElementById('cart-count');
  if (el) el.textContent = total;
}

function animateCartBadge() {
  if (typeof gsap !== 'undefined') {
    gsap.fromTo('#cart-count', { scale: 1.8 }, { scale: 1, duration: .4, ease: 'back.out(2)' });
  }
}

function addToCart(item, qty, note) {
  const existing = cart.find(c => c.id === item.id && c.note === note);
  if (existing) {
    existing.qty += qty;
  } else {
    cart.push({ ...item, qty, note });
  }
  saveCart();
  updateCartCount();
  showToast(`✅ ${item.name} ditambahkan!`, 'bg-success');
  animateCartBadge();
}

/* =============================================
   MENU CARD BUILDER
============================================= */
function buildCard(item) {
  let badge = '';
  if (item.badge === 'best') badge = '<span class="badge-new me-1">⭐ Best Seller</span>';
  if (item.badge === 'sold') badge = '<span class="badge-sold me-1">🔥 Laris</span>';
  if (item.badge === 'new') badge = '<span class="badge-new me-1">✨ Baru</span>';
  return `
    <div class="menu-card h-100 d-flex flex-column">
      <div style="position:relative;overflow:hidden;">
        <img src="${item.img}" alt="${item.name}" class="menu-card-img"
             onerror="this.src='https://via.placeholder.com/400x210/2fa855/ffffff?text=${encodeURIComponent(item.name)}'"/>
        <div style="position:absolute;top:.7rem;left:.7rem;">${badge}</div>
      </div>
      <div class="menu-card-body d-flex flex-column flex-grow-1">
        <div class="menu-card-name">${item.name}</div>
        <div class="menu-card-desc flex-grow-1">${item.desc}</div>
        <div class="mt-auto">
          <div class="d-flex justify-content-between align-items-center mt-2">
            <div class="menu-card-price">Rp ${item.price.toLocaleString('id-ID')}</div>
          </div>
          <div class="d-flex gap-2 mt-2">
            <button class="btn-pesan flex-fill" onclick="openModal(${item.id})">
              <i class="bi bi-bag-plus me-1"></i>Pesan
            </button>
            <button class="btn btn-outline-secondary rounded-pill" style="font-size:.82rem;padding:.3rem .8rem;"
                    onclick="quickAdd(${item.id})">+1</button>
          </div>
        </div>
      </div>
    </div>`;
}

/* =============================================
   CEK LOGIN CUSTOMER (AJAX)
============================================= */
async function checkCustomerLogin() {
  try {
    const res = await fetch('/customer/checkLogin', { credentials: 'same-origin' });
    const data = await res.json();
    return data.logged_in === true;
  } catch (e) {
    return false;
  }
}

function redirectToLogin(currentPage) {
  window.location.href = '/customer/auth?redirect=' + (currentPage || 'menu');
}

/* =============================================
   MODAL
============================================= */
let modalProduct = null;

async function openModal(id) {
  const loggedIn = await checkCustomerLogin();
  if (!loggedIn) {
    showToast('🔒 Silakan login dulu untuk memesan!', 'bg-warning text-dark');
    setTimeout(() => redirectToLogin('menu'), 1200);
    return;
  }
  modalProduct = menuData.find(m => m.id === id);
  document.getElementById('modal-prod-name').textContent = modalProduct.name;
  document.getElementById('modal-prod-desc').textContent = modalProduct.desc;
  document.getElementById('modal-prod-price').textContent = 'Rp ' + modalProduct.price.toLocaleString('id-ID');
  document.getElementById('modal-prod-img').src = modalProduct.img;
  document.getElementById('modal-qty').value = 1;
  document.getElementById('modal-note').value = '';
  new bootstrap.Modal(document.getElementById('productModal')).show();
}

function addFromModal() {
  const qty = parseInt(document.getElementById('modal-qty').value);
  const note = document.getElementById('modal-note').value;
  addToCart(modalProduct, qty, note);
  bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
}

async function quickAdd(id) {
  const loggedIn = await checkCustomerLogin();
  if (!loggedIn) {
    showToast('🔒 Silakan login dulu untuk memesan!', 'bg-warning text-dark');
    setTimeout(() => redirectToLogin('menu'), 1200);
    return;
  }
  const item = menuData.find(m => m.id === id);
  addToCart(item, 1, '');
}

/* =============================================
   TOAST
============================================= */
function showToast(msg, bgClass = 'bg-success') {
  const toastEl = document.getElementById('main-toast');
  if (!toastEl) return;
  toastEl.className = `toast align-items-center text-white border-0 ${bgClass}`;
  document.getElementById('toast-msg').textContent = msg;
  const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
  toast.show();
}

/* =============================================
   SCROLL FADE ANIMATION
============================================= */
function initScrollFade() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
}

/* =============================================
   ACTIVE NAV LINK
============================================= */
function setActiveNav() {
  const page = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-link[data-page]').forEach(link => {
    link.classList.toggle('active', link.dataset.page === page);
  });
}

window.addEventListener('DOMContentLoaded', () => {
  updateCartCount();
  setActiveNav();
  initScrollFade();
});
