<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container mt-5 pt-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php
            $isLoggedIn = session()->get('isLoggedIn');
            $role = session()->get('role') ? strtolower(trim(session()->get('role'))) : '';
            if ($isLoggedIn && $role === 'admin') {
                $backUrl = base_url('admin');
                $backText = 'Kembali ke Dashboard Admin';
            } elseif ($isLoggedIn && $role === 'kurir') {
                $backUrl = base_url('kurir');
                $backText = 'Kembali ke Dashboard Kurir';
            } else {
                $backUrl = base_url('pesanan');
                $backText = 'Kembali ke Pesanan Saya';
            }
            ?>
            <div class="mb-3">
                <a href="<?= $backUrl ?>" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-left me-1"></i> <?= $backText ?>
                </a>
            </div>

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white rounded-top-4 py-3">
                    <h4 class="mb-0 text-center"><i class="bi bi-box-seam me-2"></i> Lacak Pesanan</h4>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h5 class="fw-bold">Invoice: <?= esc($order['invoice_number']) ?></h5>
                        <p class="text-muted mb-0">Atas Nama: <?= esc($order['customer_name']) ?></p>
                        <span class="badge bg-primary fs-6 mt-2"><?= esc($order['status']) ?></span>
                    </div>

                    <div class="tracking-timeline mt-5 position-relative">
                        <!-- Custom CSS for timeline in a real app would go to style.css -->
                        <style>
                            .timeline-step { display: flex; align-items: center; margin-bottom: 2rem; position: relative; }
                            .timeline-step::before {
                                content: ''; position: absolute; left: 24px; top: 40px; bottom: -20px; width: 2px; background: #e9ecef; z-index: 1;
                            }
                            .timeline-step:last-child::before { display: none; }
                            .timeline-icon {
                                width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
                                background: #e9ecef; color: #6c757d; z-index: 2; position: relative; font-size: 1.5rem;
                            }
                            .timeline-content { margin-left: 1.5rem; }
                            
                            /* Active States */
                            .step-pending .timeline-icon { background: #ffc107; color: white; }
                            .step-dibayar .timeline-icon { background: #17a2b8; color: white; }
                            .step-dikirim .timeline-icon { background: #fd7e14; color: white; }
                            .step-diambil .timeline-icon { background: #20c997; color: white; }
                            .step-selesai .timeline-icon { background: #198754; color: white; }
                        </style>

                        <?php 
                            // Logic to determine active steps
                            $statuses = ['PENDING', 'DIBAYAR', 'SEDANG_DIKIRIM', 'DIAMBIL', 'SELESAI'];
                            $currentIndex = array_search($order['status'], $statuses);
                        ?>

                        <div class="timeline-step <?= $currentIndex >= 0 ? 'step-pending' : '' ?>">
                            <div class="timeline-icon"><i class="bi bi-clock-history"></i></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-0">Menunggu Pembayaran</h6>
                                <small class="text-muted">Pesanan dibuat, menunggu pembayaran.</small>
                            </div>
                        </div>

                        <div class="timeline-step <?= $currentIndex >= 1 ? 'step-dibayar' : '' ?>">
                            <div class="timeline-icon"><i class="bi bi-credit-card-check"></i></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-0">Pembayaran Berhasil</h6>
                                <small class="text-muted">Pembayaran telah dikonfirmasi.</small>
                            </div>
                        </div>

                        <div class="timeline-step <?= $currentIndex >= 2 ? 'step-dikirim' : '' ?>">
                            <div class="timeline-icon"><i class="bi bi-bicycle"></i></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-0">Sedang Dikirim</h6>
                                <small class="text-muted">Kurir sedang menuju ke lokasi Anda.</small>
                            </div>
                        </div>

                        <div class="timeline-step <?= $currentIndex >= 3 ? 'step-diambil' : '' ?>">
                            <div class="timeline-icon"><i class="bi bi-camera"></i></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-0">Pesanan Telah Diambil</h6>
                                <small class="text-muted">Kurir telah menyerahkan pesanan.</small>
                                <?php if($order['proof_photo_url']): ?>
                                    <div class="mt-2">
                                        <a href="<?= esc($order['proof_photo_url']) ?>" target="_blank">
                                            <img src="<?= esc($order['proof_photo_url']) ?>" alt="Bukti Foto" class="img-thumbnail" style="max-width: 150px;">
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="timeline-step <?= $currentIndex >= 4 ? 'step-selesai' : '' ?>">
                            <div class="timeline-icon"><i class="bi bi-check2-circle"></i></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-0">Selesai</h6>
                                <small class="text-muted">Pesanan telah selesai.</small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
