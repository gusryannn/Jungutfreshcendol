<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center py-5">
            <div style="font-size:5rem;animation:splashPop .5s ease-out;">🎉</div>
            <h2 class="section-title mt-3">Pesanan <span>Berhasil!</span></h2>
            <p class="text-muted mt-2 mb-1">Nomor Pesanan/Invoice: <strong id="order-number" class="text-success"><?= esc($invoice ?? '') ?></strong></p>
            <p class="text-muted mb-4">Terima kasih! Pembayaran Anda sedang diproses oleh DOKU.</p>
            <p class="text-muted mb-4">Kami akan segera menyiapkan pesanan cendol Anda 💚</p>
            
            <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
                <a href="<?= base_url('menu') ?>" class="btn-hijau btn">Pesan Lagi</a>
                <a href="<?= base_url() ?>" class="btn btn-outline-secondary rounded-pill">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
