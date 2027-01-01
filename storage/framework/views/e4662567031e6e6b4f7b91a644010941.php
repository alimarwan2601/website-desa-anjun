

<?php $__env->startSection('title', 'Cek Status Pengaduan | Pemerintah Desa Anjun'); ?>

<?php $__env->startSection('content'); ?>
<section class="track-section">
    <div class="track-container">
        <span class="track-eyebrow">LAYANAN ASPIRASI WARGA</span>
        <h1 class="track-title">Cek Status Tiket Pengaduan</h1>
        <p class="track-sub">Masukkan nomor tiket yang Anda terima saat mengirim laporan (contoh: <code>ANJ-270101-DY2K4</code>).</p>

        <form action="<?php echo e(route('complaints.track')); ?>" method="GET" class="track-form">
            <input
                type="text"
                name="tiket"
                value="<?php echo e($ticket); ?>"
                placeholder="Masukkan Nomor Tiket..."
                required
            >
            <button type="submit">Lacak Tiket</button>
        </form>

        <?php if($ticket !== ''): ?>
            <?php if($complaint): ?>
                <div class="track-card">
                    <div class="track-card-head">
                        <div>
                            <small>NOMOR TIKET</small>
                            <strong><?php echo e($complaint->ticket_number); ?></strong>
                        </div>
                        <span class="track-badge status-<?php echo e(strtolower($complaint->status ?? 'baru')); ?>">
                            <?php echo e(ucfirst($complaint->status ?? 'Baru')); ?>

                        </span>
                    </div>

                    <div class="track-meta">
                        <div>
                            <span>Pelapor</span>
                            <strong><?php echo e($complaint->reporter_name ?? $complaint->name ?? '-'); ?></strong>
                        </div>
                        <div>
                            <span>Kategori</span>
                            <strong><?php echo e($complaint->category ?? '-'); ?></strong>
                        </div>
                        <div>
                            <span>Tanggal Lapor</span>
                            <strong><?php echo e(optional($complaint->created_at)->format('d/m/Y H:i')); ?></strong>
                        </div>
                    </div>

                    

                    <?php if(!empty($complaint->admin_response ?? $complaint->response ?? $complaint->notes)): ?>
                        <div class="track-reply">
                            <span>Tanggapan Pemerintah Desa:</span>
                            <p><?php echo e($complaint->admin_response ?? $complaint->response ?? $complaint->notes); ?></p>
                        </div>
                    <?php else: ?>
                        <p class="track-pending">Laporan Anda sudah tercatat dan sedang dalam antrean peninjauan perangkat desa.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="track-empty">
                    Nomor tiket <strong><?php echo e($ticket); ?></strong> tidak ditemukan. Pastikan penulisan huruf dan tanda hubung sudah sesuai.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="track-footer-link">
            Belum membuat laporan? <a href="<?php echo e(route('complaints.create')); ?>">Kirim Pengaduan Baru &rarr;</a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\website-desa-anjun\resources\views/complaints/track.blade.php ENDPATH**/ ?>