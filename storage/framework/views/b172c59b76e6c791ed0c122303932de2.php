
<?php $__env->startSection('title', 'Potensi Desa'); ?>
<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <p class="eyebrow light">POTENSI & KEUNGGULAN LOKAL</p>
    <h1>Potensi Desa Anjun.</h1>
    <p>Ragam warisan kerajinan, daya tarik wisata, dan peluang pengembangan ekonomi masyarakat di Kecamatan Plered, Kabupaten Purwakarta.</p>
</section>

<section class="section-wrap listing-section">
    <div class="potential-grid listing-grid">
        <?php $__empty_1 = true; $__currentLoopData = $potentials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="potential-card">
                <a href="<?php echo e(route('potentials.show', $item->slug)); ?>" class="potential-image potential-link-img">
                    <?php if($item->image): ?>
                        <img src="<?php echo e(asset('storage/'.$item->image)); ?>" alt="<?php echo e($item->title); ?>">
                    <?php else: ?>
                        <div class="image-placeholder"><span><?php echo e(strtoupper(substr($item->title, 0, 1))); ?></span></div>
                    <?php endif; ?>
                    <span class="image-tag"><?php echo e($item->category); ?></span>
                </a>
                <div class="potential-body">
                    <h3><a href="<?php echo e(route('potentials.show', $item->slug)); ?>"><?php echo e($item->title); ?></a></h3>
                    <p><?php echo e($item->summary); ?></p>
                    <div class="potential-footer">
                        <span class="muted-location"><?php echo e($item->location); ?></span>
                        <a href="<?php echo e(route('potentials.show', $item->slug)); ?>" class="inline-link">Lihat detail <span>↗</span></a>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">Informasi potensi desa sedang disiapkan.</div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ali\OneDrive\Documents\website-desa-anjun\resources\views/potentials/index.blade.php ENDPATH**/ ?>