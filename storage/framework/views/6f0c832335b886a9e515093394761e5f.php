

<?php $__env->startSection('title', 'Pengaduan'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-hero complaint-hero">
    <div class="section-kicker light">KANAL ASPIRASI MASYARAKAT</div>
    <h1>Suara warga,<br>perhatian desa.</h1>
    <p>Gunakan formulir ini untuk menyampaikan pengaduan, masukan, atau informasi kepada Pemerintah Desa Anjun.</p>
</section>

<section class="section-wrap form-section">
    <div class="form-intro">
        <div class="section-kicker">FORM PENGADUAN</div>
        <h2>Sampaikan laporan Anda.</h2>
        <p>Isi informasi dengan jelas agar dapat ditindaklanjuti oleh perangkat desa. Hindari mengirimkan data pribadi yang tidak diperlukan.</p>

        <div class="privacy-note">
            <strong>Perlu diketahui</strong>
            <span>Pengaduan akan diterima oleh pengelola desa. Jangan mengirimkan informasi darurat melalui formulir ini.</span>
        </div>

        <div class="privacy-note" style="margin-top: 14px; border-left: 3px solid #1f6f50;">
            <strong>Sudah pernah mengirim laporan?</strong>
            <span>Pantau perkembangan laporan Anda menggunakan nomor tiket pengaduan.</span>
            <a href="<?php echo e(route('complaints.track')); ?>" class="inline-link" style="display: inline-flex; margin-top: 10px; font-weight: 600; color: #1f6f50;">
                Cek status tiket pengaduan <span>↗</span>
            </a>
        </div>
    </div>

    <form class="public-form" method="POST" action="<?php echo e(route('complaints.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="form-row">
            <label>
                Nama lengkap <em>*</em>
                <input name="name" value="<?php echo e(old('name')); ?>" required maxlength="120" placeholder="Masukkan nama Anda">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label>
                Nomor telepon / WhatsApp <em>*</em>
                <input name="phone" value="<?php echo e(old('phone')); ?>" required maxlength="30" placeholder="08xxxxxxxxxx">
                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
        </div>

        <label>
            Kategori pengaduan <em>*</em>
            <select name="category" required>
                <option value="">Pilih kategori pengaduan</option>
                <?php $__currentLoopData = ['Pelayanan', 'Infrastruktur', 'Kebersihan', 'Keamanan', 'Lingkungan', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category); ?>" <?php if(old('category') === $category): echo 'selected'; endif; ?>><?php echo e($category); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>

        <label>
            Isi pengaduan <em>*</em>
            <textarea name="message" required minlength="10" maxlength="3000" rows="6" placeholder="Ceritakan pengaduan atau informasi secara jelas..."><?php echo e(old('message')); ?></textarea>
            <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>

        <label>
            Lampiran <span class="optional">(opsional)</span>
            <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
            <small class="field-help">Format JPG, PNG, atau PDF. Maksimal 3 MB.</small>
            <?php $__errorArgs = ['attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </label>

        <button class="btn btn-primary" type="submit">Kirim Pengaduan <span>↗</span></button>
    </form>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\website-desa-anjun\resources\views/complaints/create.blade.php ENDPATH**/ ?>