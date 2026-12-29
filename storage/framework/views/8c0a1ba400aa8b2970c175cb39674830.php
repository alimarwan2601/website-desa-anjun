<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website resmi Pemerintah Desa Anjun, Kecamatan Plered, Kabupaten Purwakarta.">
    <title><?php echo $__env->yieldContent('title', 'Desa Anjun'); ?> | Pemerintah Desa Anjun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?php echo e(route('home')); ?>"><span class="brand-mark">A</span><span><strong>PEMERINTAH DESA ANJUN</strong><small>Kecamatan Plered · Kabupaten Purwakarta</small></span></a>
    <nav class="desktop-nav"><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a><a href="<?php echo e(route('complaints.create')); ?>" class="<?php echo e(request()->routeIs('complaints.*') ? 'active' : ''); ?>">Pengaduan</a><a href="<?php echo e(route('news.index')); ?>" class="<?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>">Berita Desa</a></nav>
    <a class="header-contact" href="mailto:<?php echo e($profile->email ?? 'desaanjun00@gmail.com'); ?>">Hubungi Desa <span>↗</span></a>
</header>
<main><?php echo $__env->yieldContent('content'); ?></main>
<footer class="site-footer"><div class="footer-inner"><div><a class="brand footer-brand" href="<?php echo e(route('home')); ?>"><span class="brand-mark">A</span><span><strong>DESA ANJUN</strong><small>Kecamatan Plered, Purwakarta</small></span></a><p>Media informasi dan komunikasi Pemerintah Desa Anjun.</p></div><div><strong>Jelajahi</strong><a href="<?php echo e(route('home')); ?>">Beranda</a><a href="<?php echo e(route('complaints.create')); ?>">Pengaduan</a><a href="<?php echo e(route('news.index')); ?>">Berita Desa</a></div><div><strong>Kontak</strong><span><?php echo e($profile->email ?? 'desaanjun00@gmail.com'); ?></span><span>Desa Anjun, Kecamatan Plered</span><span>Kabupaten Purwakarta, Jawa Barat</span></div></div><div class="copyright">© <?php echo e(date('Y')); ?> Pemerintah Desa Anjun. Informasi pada website dikelola oleh pemerintah desa.</div></footer>
<nav class="mobile-nav"><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"><span>⌂</span>Beranda</a><a href="<?php echo e(route('complaints.create')); ?>" class="<?php echo e(request()->routeIs('complaints.*') ? 'active' : ''); ?>"><span>▤</span>Pengaduan</a><a href="<?php echo e(route('news.index')); ?>" class="<?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>"><span>▣</span>Berita</a></nav>
<script src="<?php echo e(asset('js/app.js')); ?>"></script><?php echo $__env->yieldPushContent('scripts'); ?>
</body></html>
<?php /**PATH C:\Users\ali\Downloads\website-desa-anjun\website-desa-anjun\resources\views/layouts/app.blade.php ENDPATH**/ ?>