<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>
<div class="container mt-5 pt-5 pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2 class="mb-0"><i class="bi bi-speedometer2 me-2"></i> Admin Dashboard</h2>
            <p class="text-muted">Kelola semua data pesanan dari pelanggan</p>
        </div>
        <div class="col-auto text-end">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= session()->get('username') ?></span>
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="py-3">Invoice</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($orders)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Belum ada pesanan
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($orders as $order): ?>
                                <tr>
                                    <td class="px-4 py-3"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td class="py-3"><strong><?= esc($order['invoice_number']) ?></strong></td>
                                    <td class="py-3">
                                        <?= esc($order['customer_name']) ?><br>
                                        <small class="text-muted"><i class="bi bi-telephone"></i> <?= esc($order['customer_phone']) ?></small>
                                    </td>
                                    <td class="py-3">
                                        <?php
                                        $badgeClass = 'bg-secondary';
                                        switch($order['status']) {
                                            case 'DIPROSES': $badgeClass = 'bg-warning text-dark'; break;
                                            case 'SEDANG_DIKIRIM': $badgeClass = 'bg-info text-dark'; break;
                                            case 'DIAMBIL': $badgeClass = 'bg-primary'; break;
                                            case 'SELESAI': $badgeClass = 'bg-success'; break;
                                        }
                                        ?>
                                        <span class="badge <?= $badgeClass ?> px-3 py-2"><?= esc($order['status']) ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <a href="<?= base_url('order/track/'.$order['invoice_number']) ?>" class="btn btn-sm btn-outline-info rounded-pill" title="Lacak Pesanan"><i class="bi bi-eye"></i> Detail</a>
                                        <a href="<?= base_url('order/courierUpdate/'.$order['invoice_number']) ?>" class="btn btn-sm btn-outline-warning rounded-pill" title="Update Status"><i class="bi bi-pencil"></i> Update</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
