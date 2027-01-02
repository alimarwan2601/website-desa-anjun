<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Website resmi Pemerintah Desa Anjun, Kecamatan Plered, Kabupaten Purwakarta.">
    <title><?php echo $__env->yieldContent('title', 'Desa Anjun'); ?> | Pemerintah Desa Anjun</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo-purwakarta.png')); ?>?v=2">
<link rel="shortcut icon" type="image/png" href="<?php echo e(asset('images/logo-purwakarta.png')); ?>?v=2">
<link rel="apple-touch-icon" href="<?php echo e(asset('images/logo-purwakarta.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?php echo e(route('home')); ?>">
        <img src="<?php echo e(asset('images/logo-purwakarta.png')); ?>" alt="Logo Purwakarta" class="brand-logo">
        <span>
            <strong>PEMERINTAH DESA ANJUN</strong>
            <small>Kecamatan Plered · Kabupaten Purwakarta</small>
        </span>
    </a>
    <nav class="desktop-nav">
        <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a>
        <a href="<?php echo e(route('potentials.index')); ?>" class="<?php echo e(request()->routeIs('potentials.*') ? 'active' : ''); ?>">Potensi Desa</a>
        <a href="<?php echo e(route('news.index')); ?>" class="<?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>">Berita Desa</a>
        <a href="<?php echo e(route('complaints.create')); ?>" class="<?php echo e(request()->routeIs('complaints.*') ? 'active' : ''); ?>">Pengaduan</a>
    </nav>
    <a class="header-contact" href="mailto:<?php echo e($profile->email ?? 'desaanjun00@gmail.com'); ?>">Hubungi Desa <span>↗</span></a>
</header>

<main><?php echo $__env->yieldContent('content'); ?></main>

<footer class="site-footer">
    <div class="footer-inner">
        <div>
            <a class="brand footer-brand" href="<?php echo e(route('home')); ?>">
                <img src="<?php echo e(asset('images/logo-purwakarta.png')); ?>" alt="Logo Purwakarta" class="brand-logo" style="width: 40px; height: 40px; object-fit: contain; flex-shrink: 0;">
                <span><strong>DESA ANJUN</strong><small>Kecamatan Plered, Purwakarta</small></span>
            </a>
            <p>Media informasi, transparansi, dan komunikasi Pemerintah Desa Anjun.</p>
        </div>
        <div>
            <strong>Jelajahi</strong>
            <a href="<?php echo e(route('home')); ?>">Beranda</a>
            <a href="<?php echo e(route('potentials.index')); ?>">Potensi Desa</a>
            <a href="<?php echo e(route('news.index')); ?>">Berita Desa</a>
            <a href="<?php echo e(route('complaints.create')); ?>">Pengaduan Warga</a>
        </div>
        <div>
            <strong>Kontak</strong>
            <span>Jam layanan: Senin - Jumat, 08.00 - 15.00 WIB</span>
            <span><?php echo e($profile->email ?? 'desaanjun00@gmail.com'); ?></span>
            <span>Desa Anjun, Kecamatan Plered</span>
            <span>Kabupaten Purwakarta, Jawa Barat</span>
        </div>
    </div>
    <div class="copyright">© <?php echo e(date('Y')); ?> Pemerintah Desa Anjun. Informasi pada website dikelola oleh pemerintah desa.</div>
</footer>

<nav class="mobile-nav">
    <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"><span>⌂</span>Beranda</a>
    <a href="<?php echo e(route('potentials.index')); ?>" class="<?php echo e(request()->routeIs('potentials.*') ? 'active' : ''); ?>"><span>◈</span>Potensi</a>
    <a href="<?php echo e(route('news.index')); ?>" class="<?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>"><span>▣</span>Berita</a>
    <a href="<?php echo e(route('complaints.create')); ?>" class="<?php echo e(request()->routeIs('complaints.*') ? 'active' : ''); ?>"><span>▤</span>Aduan</a>
</nav>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\website-desa-anjun\resources\views/layouts/app.blade.php ENDPATH**/ ?>