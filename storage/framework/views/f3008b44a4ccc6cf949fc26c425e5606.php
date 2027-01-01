<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | Admin Desa Anjun</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo-purwakarta.png')); ?>?v=2">
<link rel="shortcut icon" type="image/png" href="<?php echo e(asset('images/logo-purwakarta.png')); ?>?v=2">
<link rel="apple-touch-icon" href="<?php echo e(asset('images/logo-purwakarta.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand admin-brand" href="<?php echo e(route('admin.dashboard')); ?>">
   <img src="<?php echo e(asset('images/logo-purwakarta.png')); ?>" alt="Logo Purwakarta" class="brand-logo" style="width: 40px; height: 40px; object-fit: contain; flex-shrink: 0;">
            <span>
                <strong>DESA ANJUN</strong>
                <small>Panel Admin</small>
            </span>
        </a>

        <div class="sidebar-label">MENU UTAMA</div>
        <a class="side-link <?php echo e(request()->routeIs('admin.dashboard') ? 'selected' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
        <a class="side-link <?php echo e(request()->routeIs('admin.news.*') ? 'selected' : ''); ?>" href="<?php echo e(route('admin.news.index')); ?>">Berita Desa</a>
        <a class="side-link <?php echo e(request()->routeIs('admin.potentials.*') ? 'selected' : ''); ?>" href="<?php echo e(route('admin.potentials.index')); ?>">Potensi Desa</a>
        <a class="side-link <?php echo e(request()->routeIs('admin.complaints.*') ? 'selected' : ''); ?>" href="<?php echo e(route('admin.complaints.index')); ?>">Pengaduan</a>
        <a class="side-link <?php echo e(request()->routeIs('admin.profile.*') ? 'selected' : ''); ?>" href="<?php echo e(route('admin.profile.edit')); ?>">Profil Desa</a>

        <div class="sidebar-bottom">
            <a class="side-link" href="<?php echo e(route('home')); ?>" target="_blank">Lihat Website ↗</a>
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="side-link side-button">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <span>Panel Pengelola Website Pemerintah Desa Anjun</span>
            <span class="admin-user"><?php echo e(auth()->user()->name ?? 'Administrator'); ?></span>
        </header>

        <main class="admin-content">
            <?php if(session('success')): ?>
                <div class="alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert-error"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\website-desa-anjun\resources\views/admin/layout.blade.php ENDPATH**/ ?>