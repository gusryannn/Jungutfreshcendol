<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h1 class="section-title">Menu <span>Kami</span></h1>
        <div class="divider-leaf mx-auto"></div>
        <p class="text-muted">Semua dibuat segar — tanpa pengawet, tanpa kompromi</p>
      </div>

      <!-- Search + Filter -->
      <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text" style="background:var(--hijau);border:none;color:#fff;">
              <i class="bi bi-search"></i>
            </span>
            <input type="text" id="menu-search" class="form-control" placeholder="Cari menu…" oninput="filterMenu()">
          </div>
        </div>
        <div class="col-md-7">
          <div class="d-flex flex-wrap gap-2">
            <button class="filter-btn active" data-cat="semua" onclick="setFilter(this,'semua')">Semua</button>
            <button class="filter-btn" data-cat="cendol" onclick="setFilter(this,'cendol')">Cendol</button>
            <button class="filter-btn" data-cat="minuman" onclick="setFilter(this,'minuman')">Minuman Lain</button>
            <button class="filter-btn" data-cat="topping" onclick="setFilter(this,'topping')">Topping</button>
          </div>
        </div>
      </div>

      <div class="row g-4" id="menu-grid"></div>
      <p class="text-center text-muted mt-4 d-none" id="menu-empty">Tidak ada menu yang ditemukan.</p>
    </div>
  </section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  <script>
    let currentFilter = 'semua';

    function renderMenu() {
      const grid = document.getElementById('menu-grid');
      const empty = document.getElementById('menu-empty');
      const searchVal = document.getElementById('menu-search').value.toLowerCase();
      let filtered = menuData.filter(item => {
        const matchCat = currentFilter === 'semua' || item.cat === currentFilter;
        const matchSearch = item.name.toLowerCase().includes(searchVal) || item.desc.toLowerCase().includes(searchVal);
        return matchCat && matchSearch;
      });

      grid.innerHTML = '';
      empty.classList.toggle('d-none', filtered.length > 0);

      filtered.forEach(item => {
        const col = document.createElement('div');
        col.className = 'col-sm-6 col-lg-4 col-xl-3';
        col.innerHTML = buildCard(item);
        grid.appendChild(col);
      });
    }

    function setFilter(btn, cat) {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentFilter = cat;
      renderMenu();
    }

    function filterMenu() { renderMenu(); }

    window.addEventListener('DOMContentLoaded', () => {
      renderMenu();
    });
  </script>
<?= $this->endSection() ?>
