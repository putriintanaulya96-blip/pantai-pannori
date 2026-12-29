<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($wisata->nama_wisata); ?> - Wisata Kabupaten Luwu</title>
    <meta name="description" content="<?php echo e(\Illuminate\Support\Str::limit($wisata->deskripsi, 150)); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/publik.css')); ?>">
</head>
<body>
<div class="login">
    <section class="login-kiri" <?php if($galeri->isNotEmpty()): ?> style="--foto: url('<?php echo e(asset('storage/'.$galeri->first()->file_foto)); ?>')" <?php endif; ?>>
        <span class="chip-kab">Kabupaten Luwu - Dinas Pariwisata dan Kebudayaan</span>
        <div>
            <h1>Pantai Pannori</h1>
            <p>Sistem informasi pengelolaan data wisata, fasilitas, dan pengunjung di Kabupaten Luwu.</p>
        </div>
        <div>
            <small>Desa Temboe, Kecamatan Larompong Selatan</small><br>
            <a href="#info-wisata" class="lihat-info">Lihat informasi wisata &darr;</a>
        </div>
    </section>

    <section class="login-kanan">
        <?php if(auth()->guard()->check()): ?>
        <div class="login-form">
            <h2>Anda sudah masuk</h2>
            <a href="<?php echo e(route('beranda')); ?>" class="btn btn-biru">Ke dashboard</a>
        </div>
        <?php else: ?>
        <form class="login-form" method="POST" action="<?php echo e(route('login')); ?>" novalidate>
            <?php echo csrf_field(); ?>
            <div>
                <h2>Selamat datang kembali</h2>
            </div>
            <p class="sub">Silakan pilih akses peran dan masukkan kredensial resmi Anda.</p>

            <div class="field <?php $__errorArgs = ['peran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> salah <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label id="label-peran">Pilih peran akun</label>
                <div class="peran" role="radiogroup" aria-labelledby="label-peran">
                    <label>
                        <input type="radio" name="peran" value="admin" <?php if(old('peran', 'admin') === 'admin'): echo 'checked'; endif; ?>>
                        <?php echo $__env->make('partials.ikon', ['nama' => 'akun'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        Admin sistem
                    </label>
                    <label>
                        <input type="radio" name="peran" value="petugas" <?php if(old('peran') === 'petugas'): echo 'checked'; endif; ?>>
                        <?php echo $__env->make('partials.ikon', ['nama' => 'tiket'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        Petugas lapangan
                    </label>
                </div>
                <?php $__errorArgs = ['peran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> salah <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="nama@pannori.id" autocomplete="username" required autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> salah <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <label for="password">Kata sandi</label>
                <div class="sandi">
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi akun" autocomplete="current-password" required>
                    <button type="button" class="mata" data-mata="password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi">
                        <svg class="mata-buka" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="mata-tutup" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a19.8 19.8 0 0 1 5.06-5.94"/><path d="M9.9 4.24A10.9 10.9 0 0 1 12 4c7 0 11 7 11 7a19.7 19.7 0 0 1-3.17 4.19"/><path d="M14.12 14.12A3 3 0 1 1 9.88 9.88"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="error-text"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="btn btn-biru">Masuk</button>

            <p class="catatan">Akses hanya untuk pengelola yang terdaftar. Akun dibuat oleh Admin; tidak ada pendaftaran mandiri.</p>
        </form>
        <?php endif; ?>
    </section>
</div>

<?php echo $__env->make('publik._info', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<style>
    .sandi input { padding-right: 48px; }
    .sandi .mata { right: 6px; display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; padding: 0; border-radius: 8px; }
    .sandi .mata:hover { background: #eef3f8; color: #0f2a4a; }
    .sandi .mata svg[hidden] { display: none; }
</style>
<script>
(function () {
    document.querySelectorAll('[data-mata]').forEach(function (tombol) {
        var input = document.getElementById(tombol.getAttribute('data-mata'));
        if (!input) { return; }
        tombol.addEventListener('click', function () {
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            var label = tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
            tombol.setAttribute('aria-label', label);
            tombol.title = label;
            tombol.querySelector('.mata-buka').toggleAttribute('hidden', tampil);
            tombol.querySelector('.mata-tutup').toggleAttribute('hidden', !tampil);
            input.focus();
        });
    });
})();
</script>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html><?php /**PATH C:\laragon\www\pannori-app\resources\views/auth/login.blade.php ENDPATH**/ ?>