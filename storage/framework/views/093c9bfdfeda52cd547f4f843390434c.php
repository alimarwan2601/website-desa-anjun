
<?php $__env->startSection('title', $potential->title); ?>
<?php $__env->startSection('content'); ?>
<article class="article-wrap">
    <a href="<?php echo e(route('potentials.index')); ?>" class="back-link">← Kembali ke Potensi Desa</a>
    <div class="section-kicker"><?php echo e(strtoupper($potential->category)); ?></div>
    <h1><?php echo e($potential->title); ?></h1>
    <p class="article-lead"><?php echo e($potential->summary); ?></p>

    <?php if($potential->location): ?>
        <p class="potential-detail-meta"><strong>Lokasi:</strong> <?php echo e($potential->location); ?></p>
    <?php endif; ?>

    <?php if($potential->image): ?>
        <img class="article-image" src="<?php echo e(asset('storage/'.$potential->image)); ?>" alt="<?php echo e($potential->title); ?>">
    <?php endif; ?>

    <div class="article-content">
        <?php echo nl2br(e($potential->description)); ?>

    </div>

    <div class="article-bottom">
        <a href="<?php echo e(route('potentials.index')); ?>" class="inline-link">← Jelajahi potensi lainnya</a>
    </div>
</article>

<?php if($others->isNotEmpty()): ?>
<section class="section-wrap potential-related">
    <div class="section-heading">
        <div>
            <div class="section-kicker">POTENSI LAINNYA</div>
            <h2>Lihat potensi lain di Desa Anjun.</h2>
        </div>
    </div>
    <div class="potential-grid">
        <?php $__currentLoopData = $others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                    <a href="<?php echo e(route('potentials.show', $item->slug)); ?>" class="inline-link">Lihat detail <span>↗</span></a>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ali\OneDrive\Documents\website-desa-anjun\resources\views/potentials/show.blade.php ENDPATH**/ ?>