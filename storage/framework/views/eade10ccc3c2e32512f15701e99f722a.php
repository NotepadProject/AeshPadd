<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ruang Pikiran Pribadimu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #ffffff;
            color: #1a1a1a;
            -webkit-font-smoothing: antialiased;
        }

        /* Grid background */
        .grid-bg {
            background-image:
                linear-gradient(rgba(0,0,0,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,0.04) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        /* Navbar */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            padding: 16px 40px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }

        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-logo-icon {
            width: 36px; height: 36px; background: #1a1a1a; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .nav-logo-text { font-size: 16px; font-weight: 700; color: #1a1a1a; }

        .nav-links { display: flex; align-items: center; gap: 8px; }
        .btn-nav-ghost {
            padding: 8px 18px; border-radius: 10px; font-size: 14px; font-weight: 500;
            color: #636363; text-decoration: none; transition: all 0.15s;
        }
        .btn-nav-ghost:hover { background: #f0f0f0; color: #1a1a1a; }
        .btn-nav-dark {
            padding: 8px 18px; border-radius: 10px; font-size: 14px; font-weight: 600;
            background: #1a1a1a; color: white; text-decoration: none; transition: all 0.15s;
        }
        .btn-nav-dark:hover { background: #444; }

        /* Hero */
        .hero {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            text-align: center; padding: 120px 24px 80px;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #f0f0f0; border: 1px solid #e4e4e4;
            padding: 5px 14px; border-radius: 99px; font-size: 12px; font-weight: 500; color: #636363;
            margin-bottom: 28px;
        }
        .hero-badge-dot { width: 6px; height: 6px; border-radius: 50%; background: #1a1a1a; }
        .hero-title {
            font-size: clamp(40px, 7vw, 76px); font-weight: 800;
            color: #1a1a1a; line-height: 1.05; letter-spacing: -0.03em;
            margin-bottom: 20px;
        }
        .hero-title span { color: #8a8a8a; }
        .hero-subtitle {
            font-size: clamp(16px, 2vw, 19px); color: #636363; font-weight: 400;
            line-height: 1.65; max-width: 520px; margin: 0 auto 40px;
        }
        .hero-cta { display: flex; align-items: center; justify-content: center; gap: 12px; flex-wrap: wrap; }
        .btn-cta-primary {
            padding: 14px 28px; background: #1a1a1a; color: white;
            border-radius: 14px; font-size: 15px; font-weight: 600;
            text-decoration: none; transition: all 0.2s;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        .btn-cta-primary:hover { background: #333; transform: translateY(-1px); box-shadow: 0 8px 30px rgba(0,0,0,0.2); }
        .btn-cta-ghost {
            padding: 14px 28px; background: white; color: #444;
            border: 1px solid #e4e4e4; border-radius: 14px; font-size: 15px; font-weight: 500;
            text-decoration: none; transition: all 0.2s;
        }
        .btn-cta-ghost:hover { border-color: #1a1a1a; color: #1a1a1a; transform: translateY(-1px); }

        /* App Preview */
        .preview-section {
            padding: 0 24px 100px;
            display: flex; justify-content: center;
        }
        .preview-window {
            width: 100%; max-width: 900px;
            background: white; border-radius: 20px;
            border: 1px solid #e4e4e4;
            box-shadow: 0 30px 80px rgba(0,0,0,0.1), 0 0 0 1px rgba(0,0,0,0.04);
            overflow: hidden;
        }
        .preview-bar {
            background: #f8f8f8; border-bottom: 1px solid #f0f0f0;
            padding: 12px 16px; display: flex; align-items: center; gap: 8px;
        }
        .preview-dot { width: 12px; height: 12px; border-radius: 50%; }
        .preview-content { display: flex; height: 420px; }
        .preview-sidebar { width: 200px; flex-shrink: 0; background: #f8f8f8; border-right: 1px solid #f0f0f0; padding: 16px; }
        .preview-main { flex: 1; padding: 24px; }

        /* Features */
        .features { padding: 80px 24px; max-width: 960px; margin: 0 auto; }
        .features-title { font-size: 32px; font-weight: 700; text-align: center; margin-bottom: 8px; }
        .features-subtitle { font-size: 16px; color: #8a8a8a; text-align: center; margin-bottom: 48px; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .feature-card {
            background: white; border: 1px solid #f0f0f0; border-radius: 20px; padding: 24px;
            transition: all 0.2s;
        }
        .feature-card:hover { border-color: #e4e4e4; box-shadow: 0 8px 30px rgba(0,0,0,0.06); transform: translateY(-2px); }
        .feature-icon {
            width: 44px; height: 44px; background: #f0f0f0; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; margin-bottom: 16px;
        }
        .feature-name { font-size: 15px; font-weight: 600; color: #1a1a1a; margin-bottom: 6px; }
        .feature-desc { font-size: 13px; color: #8a8a8a; line-height: 1.6; }

        /* CTA Section */
        .cta-section {
            margin: 0 24px 80px; background: #1a1a1a; border-radius: 28px;
            padding: 64px 40px; text-align: center;
            max-width: 800px; margin-left: auto; margin-right: auto;
        }
        .cta-section h2 { font-size: 36px; font-weight: 800; color: white; margin-bottom: 12px; letter-spacing: -0.02em; }
        .cta-section p { font-size: 16px; color: #8a8a8a; margin-bottom: 32px; }
        .btn-cta-white {
            padding: 14px 32px; background: white; color: #1a1a1a;
            border-radius: 14px; font-size: 15px; font-weight: 600;
            text-decoration: none; transition: all 0.2s; display: inline-block;
        }
        .btn-cta-white:hover { background: #f0f0f0; transform: translateY(-1px); }

        /* Footer */
        footer {
            border-top: 1px solid #f0f0f0; padding: 32px 40px;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 13px; color: #b4b4b4;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <a href="/" class="nav-logo">
            <div class="nav-logo-icon">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <span class="nav-logo-text">AeshPadd</span>
        </a>
        <div class="nav-links">
            <a href="#fitur" class="btn-nav-ghost">Fitur</a>
            <a href="<?php echo e(route('login')); ?>" class="btn-nav-ghost">Masuk</a>
            <a href="<?php echo e(route('register')); ?>" class="btn-nav-dark">Mulai Gratis →</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero grid-bg">
        <div>
            <div class="hero-badge fade-up">
                <span class="hero-badge-dot"></span>
                Ruang catatan yang tenang & elegan
            </div>

            <h1 class="hero-title fade-up delay-1">
                Tulis. Atur.<br><span>Temukan kembali.</span>
            </h1>

            <p class="hero-subtitle fade-up delay-2">
                AeshPadd adalah tempat kamu menulis bebas, menyimpan ide, dan mengorganisir pikiran — tanpa gangguan, tanpa ribet.
            </p>

            <div class="hero-cta fade-up delay-3">
                <a href="<?php echo e(route('register')); ?>" class="btn-cta-primary">
                    Mulai gratis sekarang →
                </a>
                <a href="<?php echo e(route('login')); ?>" class="btn-cta-ghost">
                    Sudah punya akun
                </a>
            </div>
        </div>
    </section>

    <!-- App Preview Window -->
    <div class="preview-section">
        <div class="preview-window">
            <!-- Window chrome bar -->
            <div class="preview-bar">
                <div class="preview-dot" style="background:#ff5f57;"></div>
                <div class="preview-dot" style="background:#febc2e;"></div>
                <div class="preview-dot" style="background:#28c840;"></div>
                <div style="flex:1;text-align:center;">
                    <span style="font-size:12px;color:#b4b4b4;background:#f0f0f0;padding:3px 16px;border-radius:6px;">aeshpaddbysahelsuryafarisyasser.com</span>
                </div>
            </div>
            <!-- Fake app UI -->
            <div class="preview-content">
                <!-- Fake sidebar -->
                <div class="preview-sidebar">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                        <div style="width:24px;height:24px;background:#1a1a1a;border-radius:7px;flex-shrink:0;"></div>
                        <div>
                            <div style="height:8px;width:80px;background:#1a1a1a;border-radius:4px;"></div>
                            <div style="height:6px;width:60px;background:#e4e4e4;border-radius:4px;margin-top:4px;"></div>
                        </div>
                    </div>
                    <div style="height:32px;background:#1a1a1a;border-radius:10px;margin-bottom:12px;"></div>
                    <div style="height:28px;background:#f0f0f0;border-radius:8px;margin-bottom:16px;"></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['All Notes','Pinned','Favorites','Archive','Trash']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div style="display:flex;align-items:center;gap:8px;padding:7px 8px;border-radius:8px;margin-bottom:3px;<?php echo e($i === 0 ? 'background:#1a1a1a;' : ''); ?>">
                        <div style="width:14px;height:14px;background:<?php echo e($i === 0 ? '#444' : '#d1d1d1'); ?>;border-radius:4px;flex-shrink:0;"></div>
                        <div style="height:7px;width:<?php echo e([70,50,58,46,40][$i]); ?>px;background:<?php echo e($i === 0 ? '#555' : '#e4e4e4'); ?>;border-radius:4px;"></div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <!-- Fake notes list -->
                <div style="width:240px;flex-shrink:0;border-right:1px solid #f0f0f0;padding:16px;background:white;">
                    <div style="height:10px;width:90px;background:#1a1a1a;border-radius:4px;margin-bottom:4px;"></div>
                    <div style="height:7px;width:60px;background:#e4e4e4;border-radius:4px;margin-bottom:16px;"></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['100%','80%'],['90%','60%'],['85%','70%']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $widths): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div style="border:1px solid #f0f0f0;border-radius:12px;padding:12px;margin-bottom:8px;">
                        <div style="height:9px;width:<?php echo e($widths[0]); ?>;background:#1a1a1a;border-radius:4px;margin-bottom:6px;"></div>
                        <div style="height:7px;width:<?php echo e($widths[1]); ?>;background:#e4e4e4;border-radius:4px;margin-bottom:6px;"></div>
                        <div style="height:6px;width:50%;background:#f0f0f0;border-radius:4px;"></div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <!-- Fake editor -->
                <div class="preview-main" style="background:white;">
                    <div style="height:14px;width:55%;background:#1a1a1a;border-radius:5px;margin-bottom:10px;"></div>
                    <div style="height:8px;width:80px;background:#e4e4e4;border-radius:4px;margin-bottom:24px;"></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['95%','88%','72%','92%','65%','80%','50%']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div style="height:7px;width:<?php echo e($w); ?>;background:#f0f0f0;border-radius:4px;margin-bottom:9px;"></div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <section class="features" id="fitur">
        <h2 class="features-title">Semua yang kamu butuhkan</h2>
        <p class="features-subtitle">Dirancang untuk fokus, dibangun untuk kecepatan</p>

        <div class="features-grid">
            <?php
            $features = [
                ['icon' => '🔍', 'name' => 'Cari real-time', 'desc' => 'Temukan catatan apapun dalam hitungan detik dengan pencarian langsung yang highlight kata kunci di hasil.'],
                ['icon' => '📌', 'name' => 'Pin & Favorit', 'desc' => 'Tandai catatan penting dengan pin atau bintang agar selalu mudah ditemukan di bagian atas.'],
                ['icon' => '🗂️', 'name' => 'Folder & Organisasi', 'desc' => 'Kelompokkan catatan ke dalam folder dengan emoji custom. Rapi dan terstruktur.'],
                ['icon' => '🗑️', 'name' => 'Trash & Restore', 'desc' => 'Catatan terhapus masuk ke Trash dulu. Bisa di-restore kapan saja, atau hapus permanen.'],
                ['icon' => '🗃️', 'name' => 'Arsip', 'desc' => 'Simpan catatan yang tidak aktif ke arsip. Tetap aman, tidak mengganggu tampilan utama.'],
                ['icon' => '🖼️', 'name' => 'Foto Profil', 'desc' => 'Upload avatar atau foto profilmu untuk personalisasi akun AeshPadd kamu.'],
            ];
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="feature-card">
                <div class="feature-icon">
                    <span style="font-size:20px;"><?php echo e($f['icon']); ?></span>
                </div>
                <p class="feature-name"><?php echo e($f['name']); ?></p>
                <p class="feature-desc"><?php echo e($f['desc']); ?></p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <div style="padding:0 24px 80px;">
        <div class="cta-section">
            <h2>Mulai menulis sekarang.</h2>
            <p>Gratis selamanya. Tidak perlu kartu kredit.</p>
            <a href="<?php echo e(route('register')); ?>" class="btn-cta-white">
                Buat akun gratis →
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div style="display:flex;align-items:center;gap:8px;">
            <div style="width:24px;height:24px;background:#1a1a1a;border-radius:7px;display:flex;align-items:center;justify-content:center;">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <span style="font-weight:600;color:#444;">AeshPadd</span>
        </div>
        <span>&copy; <?php echo e(date('Y')); ?> AeshPadd. Crafted for simplicity.</span>
    </footer>

</body>
</html>
<?php /**PATH /Users/muhammadsahelfadillah/Downloads/mynotepad 2/resources/views/landing.blade.php ENDPATH**/ ?>