<?php
$role = session()->get('role') ? strtolower(trim(session()->get('role'))) : '';
$layout = ($role === 'admin') ? 'layout/admin' : 'layout/kurir';
?>
<?= $this->extend($layout) ?>

<?= $this->section('content') ?>

<div class="container mt-5 pt-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <?php
            $role = session()->get('role') ? strtolower(trim(session()->get('role'))) : '';
            $backUrl = ($role === 'admin') ? base_url('admin') : base_url('kurir');
            ?>
            <div class="mb-3">
                <a href="<?= $backUrl ?>" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>

            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h4 class="mb-0 text-center"><i class="bi bi-person-badge me-2"></i> Update Status Kurir</h4>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4 text-center">
                        <h5>Invoice: <?= esc($order['invoice_number']) ?></h5>
                        <p class="mb-1"><strong>Pelanggan:</strong> <?= esc($order['customer_name']) ?> (<?= esc($order['customer_phone']) ?>)</p>
                        <p class="mb-1"><strong>Status Saat Ini:</strong> <span class="badge bg-secondary"><?= esc($order['status']) ?></span></p>
                    </div>

                    <form action="<?= base_url('order/courierUpdate/' . $order['invoice_number']) ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Update Status Ke</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="" disabled selected>Pilih Status...</option>
                                <option value="SEDANG_DIKIRIM" <?= $order['status'] == 'SEDANG_DIKIRIM' ? 'selected' : '' ?>>Sedang Dikirim</option>
                                <option value="DIAMBIL" <?= $order['status'] == 'DIAMBIL' ? 'selected' : '' ?>>Sudah Diambil (Tiba di Tujuan)</option>
                                <option value="SELESAI" <?= $order['status'] == 'SELESAI' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>

                        <div class="mb-4" id="photo_upload_section" style="display: none;">
                            <label for="proof_photo" class="form-label fw-bold">Foto Bukti (Wajib saat 'Diambil')</label>
                            <input type="file" name="proof_photo" id="proof_photo" class="form-control" accept="image/*">
                            <small class="text-muted">Upload foto resi atau pesanan yang telah diterima pelanggan.</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill"><i class="bi bi-save me-2"></i> Simpan Update</button>
                            <a href="<?= base_url("order/track/" . $order['invoice_number']) ?>" class="btn btn-outline-secondary rounded-pill">Lihat Halaman Pelacakan</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const photoSection = document.getElementById('photo_upload_section');
    const photoInput   = document.getElementById('proof_photo');

    function togglePhotoUpload() {
        if (statusSelect.value === 'DIAMBIL') {
            photoSection.style.display = 'block';
            <?php if(empty($order['proof_photo_url'])): ?>
            photoInput.required = true;
            <?php endif; ?>
        } else {
            photoSection.style.display = 'none';
            photoInput.required = false;
        }
    }

    statusSelect.addEventListener('change', togglePhotoUpload);
    togglePhotoUpload();
});
</script>
<?= $this->endSection() ?>
