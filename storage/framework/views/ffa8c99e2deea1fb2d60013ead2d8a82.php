
<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $missions = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $profile->mission ?? ''))));

    $demografi2025 = [
        ['age' => '0–4 tahun',   'm' => 61,  'f' => 48,  't' => 109, 'pct' => 2.3],
        ['age' => '5–9 tahun',   'm' => 189, 'f' => 213, 't' => 402, 'pct' => 8.3],
        ['age' => '10–14 tahun', 'm' => 232, 'f' => 209, 't' => 441, 'pct' => 9.2],
        ['age' => '15–19 tahun', 'm' => 241, 'f' => 199, 't' => 440, 'pct' => 9.1],
        ['age' => '20–24 tahun', 'm' => 224, 'f' => 200, 't' => 424, 'pct' => 8.8],
        ['age' => '25–29 tahun', 'm' => 187, 'f' => 178, 't' => 365, 'pct' => 7.6],
        ['age' => '30–34 tahun', 'm' => 195, 'f' => 188, 't' => 383, 'pct' => 8.0],
        ['age' => '35–39 tahun', 'm' => 174, 'f' => 180, 't' => 354, 'pct' => 7.4],
        ['age' => '40–44 tahun', 'm' => 228, 'f' => 205, 't' => 433, 'pct' => 9.0],
        ['age' => '45–49 tahun', 'm' => 171, 'f' => 176, 't' => 347, 'pct' => 7.2],
        ['age' => '50–54 tahun', 'm' => 164, 'f' => 147, 't' => 311, 'pct' => 6.5],
        ['age' => '55–59 tahun', 'm' => 142, 'f' => 144, 't' => 286, 'pct' => 5.9],
        ['age' => '60–64 tahun', 'm' => 101, 'f' => 96,  't' => 197, 'pct' => 4.1],
        ['age' => '65–69 tahun', 'm' => 64,  'f' => 77,  't' => 141, 'pct' => 2.9],
        ['age' => '70–74 tahun', 'm' => 46,  'f' => 52,  't' => 98,  'pct' => 2.0],
        ['age' => '>75 tahun',   'm' => 32,  'f' => 53,  't' => 85,  'pct' => 1.8],
    ];

    $riwayatKades = [
        ['no' => 1,  'nama' => 'Bariji',              'tahun' => '1977',          'ket' => 'Kades Definitif'],
        ['no' => 2,  'nama' => 'Iya Komara',          'tahun' => '1978',          'ket' => 'PJS'],
        ['no' => 3,  'nama' => 'Tatang Sumaryana',    'tahun' => '1979 – 1987',   'ket' => 'Kades Definitif'],
        ['no' => 4,  'nama' => 'Drs. Aceng Suwarsa',  'tahun' => '1988',          'ket' => 'PJS'],
        ['no' => 5,  'nama' => 'Tatang Sumaryana',    'tahun' => '1989 – 1997',   'ket' => 'Kades Definitif'],
        ['no' => 6,  'nama' => 'Cecep Suhendar',      'tahun' => '1998',          'ket' => 'PJS'],
        ['no' => 7,  'nama' => 'Uci Sanusi',          'tahun' => '1999 – 2008',   'ket' => 'Kades Definitif'],
        ['no' => 8,  'nama' => 'Hasan',               'tahun' => '2009 – 2012',   'ket' => 'Kades Definitif'],
        ['no' => 9,  'nama' => 'Feri Ainul Husni',    'tahun' => '2012 – 2013',   'ket' => 'PAW'],
        ['no' => 10, 'nama' => 'Uci Sanusi',          'tahun' => '2013',          'ket' => 'PJS'],
        ['no' => 11, 'nama' => 'Adhi Prasetyo',       'tahun' => '2013 – 2019',   'ket' => 'Kades Definitif'],
        ['no' => 12, 'nama' => 'H. Sepa, M.Si',       'tahun' => '2019 – 2021',   'ket' => 'PJS'],
        ['no' => 13, 'nama' => 'Ujang Saipudin',      'tahun' => '2021',          'ket' => 'PJS'],
        ['no' => 14, 'nama' => 'Engkos Kosasih, S.IP','tahun' => '2021 – Sekarang','ket' => 'Kades Definitif'],
    ];
?>

<section class="hero">
    <div class="hero-shade"></div>
    <div class="hero-content">
        <p class="eyebrow light">KABUPATEN PURWAKARTA · JAWA BARAT</p>
        <h1>Wilujeng Sumping<br>ti Desa Anjun.</h1>
        <p class="hero-copy">Mengenal desa, menjaga potensi, dan membangun informasi yang terbuka untuk masyarakat.</p>
        <div class="hero-actions">
            <a class="btn btn-light" href="#profil">Jelajahi Desa <span>↓</span></a>
            <a class="hero-text-link" href="<?php echo e(route('news.index')); ?>">Informasi terbaru <span>↗</span></a>
        </div>
    </div>
    <div class="hero-caption">
        <span class="caption-line"></span>
        <span>DESA ANJUN · KECAMATAN PLERED</span>
    </div>
</section>

<section class="welcome section-wrap" id="profil">
    <div class="sb">
        <div class="sb-foto">
            <img src="<?php echo e(asset('images/sotk/kades-sambutan.png')); ?>" alt="Kepala Desa Anjun">
        </div>
        <div>
            <h2>Sambutan Kepala Desa Anjun</h2>
            <strong><?php echo e($profile->head_name ?? 'Engkos Kosasih, S.IP'); ?></strong><br>
            <small>Kepala Desa Anjun (Periode 2021 – Sekarang)</small>
            <div class="sb-teks" tabindex="0">
                <?php $__currentLoopData = preg_split('/\r\n|\r|\n/', $profile->welcome_text ?? 'Sambutan belum diisi.'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baris): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(str_starts_with($baris, '- ')): ?>
                        <?php
                            [$judul, $isi] = array_pad(explode(':', substr($baris, 2), 2), 2, '');
                        ?>
                        <p style="margin:0 0 4px 18px">• <b><?php echo e($judul); ?><?php echo e($isi ? ':' : ''); ?></b><?php echo e($isi); ?></p>
                    <?php elseif(trim($baris) !== ''): ?>
                        <p><?php echo e($baris); ?></p>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <style>
    .sb{display:grid;grid-template-columns:360px 1fr;gap:48px;align-items:center;margin-top:24px}
    .sb-foto{position:relative;width:100%;max-width:360px;aspect-ratio:1;margin:auto}
    .sb-foto::before{content:"";position:absolute;inset:0;border-radius:50%;background:#eef1ec;box-shadow:0 16px 36px #0001}
    .sb-foto img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:bottom;border-radius:0 0 50% 50%}
    .sb h2{color:#1f4d39;margin:0 0 10px}
    .sb-teks{height:230px;overflow-y:auto;margin-top:18px;padding-right:14px;line-height:1.8}
    @media(max-width:760px){.sb{grid-template-columns:1fr;gap:24px}.sb-foto{max-width:260px}}
    </style>

    <script>
    (() => {
        const box = document.querySelector('.sb-teks');
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        let stop = false, wait = 0;
        ['mouseenter','touchstart','focus'].forEach(e => box.addEventListener(e, () => stop = true));
        ['mouseleave','touchend','blur'].forEach(e => box.addEventListener(e, () => stop = false));
        setInterval(() => {
            if (stop) return;
            const bawah = box.scrollTop + box.clientHeight >= box.scrollHeight - 1;
            if (bawah) { if (++wait > 40) { box.scrollTop = 0; wait = 0; } }
            else box.scrollTop += 1;
        }, 60);
    })();
    </script>

    <div class="vm">
        <div class="vm-visi">
            <h3>Visi</h3>
            <p><?php echo e($profile->vision ?? 'Gotong Royong Membangun Desa Yang Jujur, Adil, Makmur Sejahtera Menuju Perubahan Dan Kemandirian.'); ?></p>
        </div>
        <div>
            <h3>Misi</h3>
            <ol class="vm-misi">
                <?php $__currentLoopData = $missions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $misi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><b><?php echo e($loop->iteration); ?></b><span><?php echo e($misi); ?></span></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </div>
    </div>

    <style>
    .vm{max-width:900px;margin:72px auto 0;padding-top:40px;border-top:1px solid #e2e8e0}
    .vm h3{font:700 13px Manrope,sans-serif;letter-spacing:2px;text-transform:uppercase;color:#4b7560;margin:0 0 14px;text-align:center}
    .vm-visi{text-align:center;margin-bottom:44px}
    .vm-visi p{font:600 20px/1.7 Manrope,sans-serif;color:#2b332d;max-width:640px;margin:0 auto}
    .vm-misi{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:1fr 1fr;column-gap:32px}
    .vm-misi li{display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #e8ede6}
    .vm-misi b{flex:0 0 30px;height:30px;border-radius:50%;background:#eef1ec;color:#1f4d39;font-size:13px;display:grid;place-items:center}
    @media(max-width:760px){.vm{margin-top:48px}.vm-visi p{font-size:18px}.vm-misi{grid-template-columns:1fr}}
    </style>
</section>

<section class="stats-band">
    <div class="stats-inner stats-five">
        <div>
            <span class="stat-number"><?php echo e(number_format($profile->population_total ?? 4816, 0, ',', '.')); ?></span>
            <span class="stat-label">Jumlah penduduk <small>Profil Desa 2025</small></span>
        </div>
        <div>
            <span class="stat-number"><?php echo e(number_format($profile->population_male ?? 2451, 0, ',', '.')); ?></span>
            <span class="stat-label">Laki-laki <small>50,9% penduduk</small></span>
        </div>
        <div>
            <span class="stat-number"><?php echo e(number_format($profile->population_female ?? 2365, 0, ',', '.')); ?></span>
            <span class="stat-label">Perempuan <small>49,1% penduduk</small></span>
        </div>
        <div>
            <span class="stat-number"><?php echo e(number_format($profile->area_hectares ?? 97, 0, ',', '.')); ?> <i>Ha</i></span>
            <span class="stat-label">Luas wilayah <small>0,97 km²</small></span>
        </div>
        <div>
            <span class="stat-number">2</span>
            <span class="stat-label">Dusun <small>4 RW · 20 RT</small></span>
        </div>
    </div>
</section>

<section class="section-wrap village-info">
    <div class="section-heading">
        <div>
            <div class="section-kicker">MENGENAL DESA KAMI</div>
            <h2>Desa dengan cerita<br>dan potensi.</h2>
        </div>
        <p>Kenali sejarah, kondisi geografis, serta komposisi demografi masyarakat Desa Anjun secara transparan.</p>
    </div>
    <div class="info-grid">
        <article class="info-panel">
            <span class="panel-index">01 / SEJARAH</span>
            <h3>Berawal dari tradisi tanah liat.</h3>
            <p><?php echo e(\Illuminate\Support\Str::limit($profile->history ?? 'Desa Anjun memiliki sejarah dan tradisi kerajinan tanah liat.', 260)); ?></p>
            <a href="#sejarah" class="inline-link">Baca sejarah & riwayat Kades <span>↗</span></a>
        </article>
        <article class="info-panel">
            <span class="panel-index">02 / WILAYAH & DEMOGRAFI</span>
            <h3>Kenali geografis & penduduk Anjun.</h3>
            <p>Berada di jalur strategis Plered–Sukatani dengan luas 97 Ha, 2 kedusunan (4 RW & 20 RT), serta populasi 4.816 jiwa berdasarkan data 2025.</p>
            <div class="inline-link-group">
                <a href="#geografis" class="inline-link">Peta & batas wilayah <span>↗</span></a>
                <a href="#demografi" class="inline-link">Data demografi 2025 <span>↗</span></a>
            </div>
        </article>
    </div>
</section>

<section class="section-wrap geo-section" id="geografis">
    <div class="section-heading">
        <div>
            <div class="section-kicker">KONDISI GEOGRAFIS &amp; WILAYAH</div>
            <h2>Peta interaktif dan batas<br>administratif desa.</h2>
        </div>
        <p>Menampilkan peta wilayah dan titik lokasi penting (Interest Point) Desa Anjun berdasarkan Perda Kab. Purwakarta No. 76.A Tahun 2023.</p>
    </div>

    <div class="geo-map-card geo-map-wide">
        <div class="map-toolbar">
            <div class="map-search-box">
                <input type="text" id="map-search" placeholder="Telusuri Peta..." autocomplete="off">
                <span class="map-search-icon">⌕</span>
            </div>
            <select id="map-filter" class="map-filter-select" aria-label="Filter kategori lokasi">
                <option value="all">Lihat Semua</option>
                <option value="Pemerintahan">Pemerintahan</option>
                <option value="Potensi Ekonomi">Potensi Ekonomi</option>
                <option value="Wilayah Administratif">Wilayah Administratif</option>
            </select>
        </div>

        <div id="anjun-map" class="leaflet-box leaflet-wide"></div>

        <div class="map-bottom-controls">
            <button type="button" id="map-toggle-layer" class="map-pill-btn">Peta Jalan</button>
            <button type="button" id="map-recenter" class="map-icon-btn" title="Kembali ke tengah Desa Anjun">⌖</button>
        </div>

        <div class="geo-map-caption">
            <span>Peta Interaktif Desa Anjun · Klik pin untuk informasi lokasi</span>
            <a href="<?php echo e(asset('images/peta-wilayah-anjun.png')); ?>" target="_blank" class="map-img-link">Lihat Peta Batas Resmi ↗</a>
        </div>
    </div>

    <div class="geo-info-row">
        <div class="geo-card">
            <span class="panel-index">BATAS WILAYAH</span>
            <dl class="geo-dl">
                <dt>Utara</dt><dd>Desa Liunggunung</dd>
                <dt>Timur</dt><dd>Desa Cianting &amp; Desa Cianting Utara</dd>
                <dt>Selatan</dt><dd>Desa Babakansari &amp; Desa Plered</dd>
                <dt>Barat</dt><dd>Desa Liunggunung &amp; Desa Linggarsari</dd>
            </dl>
        </div>

        <div class="geo-card">
            <span class="panel-index">PEMBAGIAN WILAYAH &amp; AKSES</span>
            <ul class="geo-list">
                <li><strong>Dusun I:</strong> 48,8 Ha (2 RW &amp; 10 RT)</li>
                <li><strong>Dusun II:</strong> 48,2 Ha (2 RW &amp; 10 RT)</li>
                <li><strong>Jarak ke Kec. Plered:</strong> 0,40 km (sebelah Timur kantor kecamatan)</li>
                <li><strong>Jarak ke Kab. Purwakarta:</strong> 12 km (sebelah Selatan ibu kota kabupaten)</li>
                <li><strong>Topografi:</strong> Perbukitan (±290 mdpl), kemiringan 0–8% (42 Ha), 8–15% (25 Ha), 15–25% (15 Ha), 25–40% (10 Ha), &gt;40% (5 Ha)</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-wrap demo-section" id="demografi">
    <div class="section-heading">
        <div>
            <div class="section-kicker">DEMOGRAFI PENDUDUK 2025</div>
            <h2>Sebaran penduduk<br>berdasarkan usia.</h2>
        </div>
        <p>Total 4.816 jiwa terdiri dari 2.451 laki-laki dan 2.365 perempuan sesuai data Profil Desa Anjun tahun 2025.</p>
    </div>

    <div class="demo-tabs">
        <button type="button" class="demo-tab-btn active" data-target="tab-grafik">Grafik Interaktif</button>
        <button type="button" class="demo-tab-btn" data-target="tab-tabel">Tabel Rincian</button>
    </div>

    <!-- PANEL 1: GRAFIK (Default Aktif) -->
    <div id="tab-grafik" class="demo-tab-panel active">
        <div class="demo-charts-grid">
            <div class="demo-card">
                <div class="demo-card-head">
                    <h3>Distribusi Kelompok Umur</h3>
                    <span>Perbandingan Laki-Laki &amp; Perempuan (Jiwa)</span>
                </div>
                <div class="demo-canvas-bar">
                    <canvas id="chartKelompokUmur"></canvas>
                </div>
            </div>

            <div class="demo-card">
                <div class="demo-card-head">
                    <h3>Komposisi Jenis Kelamin</h3>
                    <span>Total 4.816 Jiwa (Data 2025)</span>
                </div>
                <div class="demo-canvas-donut">
                    <canvas id="chartJenisKelamin"></canvas>
                </div>
                <div class="demo-gender-summary">
                    <div><span class="dot-male"></span><span>Laki-Laki</span><strong>2.451 (50,9%)</strong></div>
                    <div><span class="dot-female"></span><span>Perempuan</span><strong>2.365 (49,1%)</strong></div>
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL 2: TABEL RINCIAN -->
    <div id="tab-tabel" class="demo-tab-panel">
        <div class="demo-panel">
            <div class="table-wrap">
                <table class="demo-table">
                    <thead>
                        <tr>
                            <th>Kelompok Umur</th>
                            <th>Laki-laki</th>
                            <th>Perempuan</th>
                            <th>Jumlah</th>
                            <th>Proporsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $demografi2025; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><strong><?php echo e($row['age']); ?></strong></td>
                                <td><?php echo e(number_format($row['m'], 0, ',', '.')); ?></td>
                                <td><?php echo e(number_format($row['f'], 0, ',', '.')); ?></td>
                                <td><strong><?php echo e(number_format($row['t'], 0, ',', '.')); ?></strong></td>
                                <td class="bar-cell">
                                    <div class="bar-track">
                                        <span class="bar-fill" style="width: <?php echo e(min($row['pct'] * 10, 100)); ?>%"></span>
                                    </div>
                                    <span class="bar-pct"><?php echo e(number_format($row['pct'], 1, ',', '.')); ?>%</span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total Keseluruhan</th>
                            <th>2.451 Jiwa</th>
                            <th>2.365 Jiwa</th>
                            <th>4.816 Jiwa</th>
                            <th>100%</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?php
    $perangkatDesa = collect([
        [$profile->head_name ?? 'Engkos Kosasih, S.IP', 'Kepala Desa', 'kades', 'EK'],
        ['Yogi Sihabulmillah', 'Sekretaris Desa', 'sekdes', 'YS'],
        ['Eliska Krismawati', 'Kasi Pemerintahan', 'kasi-pemerintahan', 'EK'],
        ['Iis Risne', 'Kasi Kesejahteraan', 'kasi-kesejahteraan', 'IR'],
        ['Febi Febriani', 'Kasi Pelayanan', 'kasi-pelayanan', 'FF'],
        ['Sri Karismawati', 'Kaur Keuangan', 'kaur-keuangan', 'SK'],
        ['Padli Samsa', 'Kaur TU & Umum', 'kaur-umum', 'PS'],
        ['Idzhar Ahmad Mubarok', 'Kaur Perencanaan', 'kaur-perencanaan', 'IA'],
        ['M. Gilang Saputra', 'Kepala Dusun I', 'kadus-1', 'GS'],
        ['Tahyudin', 'Kepala Dusun II', 'kadus-2', 'TY'],
    ])->map(fn ($p) => [
        'nama' => $p[0], 'jabatan' => $p[1],
        'foto' => "images/sotk/{$p[2]}.png", 'inisial' => $p[3],
    ]);
?>

<section class="section-wrap governance-section" id="sotk">
    <div class="section-heading sotk-heading">
        <div>
            <div class="section-kicker">SOTK PEMERINTAH DESA</div>
            <h2>Struktur organisasi &amp;<br>perangkat desa.</h2>
        </div>
        <div class="sotk-controls">
            <button type="button" class="sotk-btn" id="sotk-prev" aria-label="Geser kiri">←</button>
            <button type="button" class="sotk-btn" id="sotk-next" aria-label="Geser kanan">→</button>
        </div>
    </div>

    <div class="sotk-track" id="sotk-track">
        <?php $__currentLoopData = $perangkatDesa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $aparat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="sotk-card">
                <div class="sotk-photo">
                    <?php if(!empty($aparat['foto']) && file_exists(public_path($aparat['foto']))): ?>
                        <img src="<?php echo e(asset($aparat['foto'])); ?>" alt="<?php echo e($aparat['nama']); ?> - <?php echo e($aparat['jabatan']); ?>">
                    <?php else: ?>
                        <div class="sotk-placeholder">
                            <span><?php echo e($aparat['inisial']); ?></span>
                            <small>Foto belum tersedia</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="sotk-info">
                    <h3><?php echo e($aparat['nama']); ?></h3>
                    <span><?php echo e($aparat['jabatan']); ?></span>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <p class="sotk-hint">Geser ke samping untuk melihat seluruh perangkat desa. <?php echo e($profile->sotk_text); ?></p>
</section>

<section class="section-wrap governance-section" id="sejarah">
    <div class="section-heading">
        <div>
            <div class="section-kicker">SEJARAH DESA</div>
            <h2>Asal-usul dan riwayat<br>kepemimpinan desa.</h2>
        </div>
        <p>Berawal dari tradisi Panjunan hingga resmi mekar menjadi Desa Anjun pada tahun 1977.</p>
    </div>

    <div class="governance-card">
        <span class="panel-index">LEGENDA &amp; PEMEKARAN DESA ANJUN</span>
        <p><?php echo e($profile->history ?? 'Informasi sejarah Desa Anjun.'); ?></p>
    </div>

    <details class="kades-accordion">
        <summary>
            <span><strong>Urutan Pejabat Kepala Desa Anjun (1977 – Sekarang)</strong> <small>14 Periode Kepemimpinan</small></span>
            <span class="accordion-icon">+</span>
        </summary>
        <div class="table-wrap kades-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pejabat</th>
                        <th>Masa Jabatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $riwayatKades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($k['no']); ?></td>
                            <td><strong><?php echo e($k['nama']); ?></strong></td>
                            <td><?php echo e($k['tahun']); ?></td>
                            <td><span class="status <?php echo e($k['tahun'] === '2021 – Sekarang' ? 'status-selesai' : ''); ?>"><?php echo e($k['ket']); ?></span></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </details>
</section>

<section class="section-wrap potential-section">
    <div class="section-heading">
        <div>
            <div class="section-kicker">POTENSI DESA</div>
            <h2>Hal yang menjadi<br>kebanggaan Anjun.</h2>
        </div>
        <a class="inline-link" href="<?php echo e(route('potentials.index')); ?>">Lihat semua potensi <span>↗</span></a>
    </div>
    <div class="potential-grid">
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
                        <a href="<?php echo e(route('potentials.show', $item->slug)); ?>" class="inline-link">Detail <span>↗</span></a>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Informasi potensi desa sedang disiapkan.</p>
        <?php endif; ?>
    </div>
</section>

<section class="section-wrap news-section">
    <div class="section-heading">
        <div>
            <div class="section-kicker">KABAR DESA</div>
            <h2>Berita dan kegiatan.</h2>
        </div>
        <a class="inline-link" href="<?php echo e(route('news.index')); ?>">Lihat semua berita <span>↗</span></a>
    </div>
    <div class="news-grid">
        <?php $__empty_1 = true; $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="news-card">
                <a href="<?php echo e(route('news.show', $item)); ?>" class="news-thumb">
                    <?php if($item->image): ?>
                        <img src="<?php echo e(asset('storage/'.$item->image)); ?>" alt="<?php echo e($item->title); ?>">
                    <?php else: ?>
                        <div class="image-placeholder"><span>ANJUN</span></div>
                    <?php endif; ?>
                </a>
                <div class="news-meta"><?php echo e(optional($item->published_at)->translatedFormat('d F Y')); ?></div>
                <h3><a href="<?php echo e(route('news.show', $item)); ?>"><?php echo e($item->title); ?></a></h3>
                <p><?php echo e($item->excerpt); ?></p>
                <a href="<?php echo e(route('news.show', $item)); ?>" class="inline-link">Baca selengkapnya <span>↗</span></a>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">Belum ada berita yang dipublikasikan.</div>
        <?php endif; ?>
    </div>
</section>

<section class="callout">
    <div>
        <div class="section-kicker light">RUANG ASPIRASI WARGA</div>
        <h2>Ada yang ingin<br>disampaikan?</h2>
        <p>Sampaikan masukan atau laporan melalui kanal pengaduan resmi desa.</p>
    </div>
    <div style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
        <a href="<?php echo e(route('complaints.create')); ?>" class="btn btn-light">Sampaikan Pengaduan <span>↗</span></a>
        <a href="<?php echo e(route('complaints.track')); ?>" class="btn" style="color:#fff; border:1px solid rgba(255,255,255,.55); background:transparent;">Cek Status Tiket <span>↗</span></a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('anjun-map');
    if (mapEl && typeof L !== 'undefined') {
        const centerAnjun = [-6.632222, 107.395833];

        // Layer Satelit Hybrid (Citra Satelit + Label Nama Tempat)
        const satelitFoto = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Citra &copy; Esri, Maxar'
        });
        const satelitLabel = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19
        });
        const petaSatelitHybrid = L.layerGroup([satelitFoto, satelitLabel]);

        const petaJalan = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        });

        const map = L.map('anjun-map', {
            center: centerAnjun,
            zoom: 15,
            zoomControl: false,
            scrollWheelZoom: false,
            layers: [petaSatelitHybrid]
        });

        // Tombol Zoom pindah ke kanan atas ala DIGIDES
        L.control.zoom({ position: 'topright' }).addTo(map);

        // Gaya batas wilayah: garis putih bersih + arsiran hijau transparan
        const gayaBatas = {
            color: '#ffffff',
            weight: 2.2,
            opacity: 0.95,
            fillColor: '#4caf50',
            fillOpacity: 0.32
        };

        let activeBounds = null;

        function pasangBatas(layer, labelPopup) {
            layer.addTo(map);
            layer.bindPopup(labelPopup);
            layer.bindTooltip('Desa Anjun', {
                permanent: true,
                direction: 'center',
                className: 'map-village-label'
            });
            layer.on('mouseover', function () {
                this.setStyle({ fillOpacity: 0.45, weight: 3 });
            });
            layer.on('mouseout', function () {
                this.setStyle({ fillOpacity: 0.32, weight: 2.2 });
            });
            if (typeof layer.getBounds === 'function' && layer.getBounds().isValid()) {
                activeBounds = layer.getBounds();
                map.fitBounds(activeBounds, { padding: [35, 35] });
            }
        }

        function pasangBatasSementara() {
            const koordinatSementara = [
                [-6.6282, 107.3922],
                [-6.6279, 107.3976],
                [-6.6308, 107.3996],
                [-6.6352, 107.3988],
                [-6.6361, 107.3935],
                [-6.6326, 107.3912]
            ];
            const batasSementara = L.polygon(koordinatSementara, gayaBatas);
            pasangBatas(batasSementara, '<strong>Wilayah Desa Anjun</strong><br><small>Estimasi sementara — taruh file public/data/batas-anjun.geojson untuk batas presisi.</small>');
        }

        <?php if(file_exists(public_path('data/batas-anjun.geojson'))): ?>
            fetch("<?php echo e(asset('data/batas-anjun.geojson')); ?>")
                .then(function (res) { return res.json(); })
                .then(function (geojsonData) {
                    const batasResmi = L.geoJSON(geojsonData, { style: gayaBatas });
                    if (batasResmi.getLayers().length > 0) {
                        pasangBatas(batasResmi, '<strong>Wilayah Administratif Desa Anjun</strong><br>Luas ±97 Ha · Kec. Plered, Purwakarta');
                    } else {
                        pasangBatasSementara();
                    }
                })
                .catch(function () {
                    pasangBatasSementara();
                });
        <?php else: ?>
            pasangBatasSementara();
        <?php endif; ?>

        // Data titik Interest Point (bisa ditambah lokasi lain: SDN, Masjid, Taman Pelangi, dll.)
        const lokasiPenting = [
            {
                nama: 'Kantor Desa Anjun',
                kategori: 'Pemerintahan',
                coords: [-6.6382315, 107.3915586],
                ket: 'Pusat pelayanan administrasi Pemerintah Desa Anjun, Kec. Plered.'
            },
            {
                nama: 'Wisata Hutan Pelangi',
                kategori: 'Potensi Ekonomi',
                coords: [-6.634352563799183, 107.39749976499951],
                ket: 'Kawasan pengrajin tanah liat khas Desa Anjun (Panjunan).'
            },
            {
                nama: 'Gunung Cupu',
                kategori: 'Potensi Ekonomi',
                coords: [-6.6322091514206125, 107.39890109015431],
                ket: 'Bukit hijau di Desa Anjun, dengan Hutan Pelangi di bagian kakinya.'
            }
        ];

        const markerGroup = L.layerGroup().addTo(map);
        const allMarkers = lokasiPenting.map(function (loc) {
            const marker = L.marker(loc.coords).bindPopup(
                '<div style="font-family:DM Sans,sans-serif;min-width:170px">' +
                '<div style="font-size:10px;font-weight:700;color:#38634b;letter-spacing:.08em;text-transform:uppercase">' + loc.kategori + '</div>' +
                '<strong style="font-size:14px;display:block;margin:2px 0 4px">' + loc.nama + '</strong>' +
                '<span style="font-size:12px;color:#555">' + loc.ket + '</span>' +
                '</div>'
            );
            marker.addTo(markerGroup);
            return { data: loc, marker: marker };
        });

        // Fungsi Pencarian & Filter Kategori
        const searchInput = document.getElementById('map-search');
        const filterSelect = document.getElementById('map-filter');

        function filterMarkers(autoZoom) {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const kategori = filterSelect ? filterSelect.value : 'all';
            const matched = [];

            markerGroup.clearLayers();
            allMarkers.forEach(function (item) {
                const matchCat = kategori === 'all' || item.data.kategori === kategori;
                const matchText = !keyword ||
                    item.data.nama.toLowerCase().includes(keyword) ||
                    item.data.ket.toLowerCase().includes(keyword);

                if (matchCat && matchText) {
                    item.marker.addTo(markerGroup);
                    matched.push(item);
                }
            });

            if (autoZoom && matched.length === 1) {
                map.setView(matched[0].data.coords, 16);
                matched[0].marker.openPopup();
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () { filterMarkers(false); });
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    filterMarkers(true);
                }
            });
        }
        if (filterSelect) {
            filterSelect.addEventListener('change', function () { filterMarkers(true); });
        }

        // Tombol Ganti Satelit / Peta Jalan (kiri bawah)
        const toggleLayerBtn = document.getElementById('map-toggle-layer');
        let isSatellite = true;
        if (toggleLayerBtn) {
            toggleLayerBtn.addEventListener('click', function () {
                if (isSatellite) {
                    map.removeLayer(petaSatelitHybrid);
                    petaJalan.addTo(map);
                    toggleLayerBtn.textContent = 'Satelit';
                } else {
                    map.removeLayer(petaJalan);
                    petaSatelitHybrid.addTo(map);
                    toggleLayerBtn.textContent = 'Peta Jalan';
                }
                isSatellite = !isSatellite;
            });
        }

        // Tombol Recenter (kiri bawah)
        const recenterBtn = document.getElementById('map-recenter');
        if (recenterBtn) {
            recenterBtn.addEventListener('click', function () {
                if (activeBounds) {
                    map.fitBounds(activeBounds, { padding: [35, 35] });
                } else {
                    map.setView(centerAnjun, 15);
                }
            });
        }
    }

    // Tombol Geser Slider SOTK
    const track = document.getElementById('sotk-track');
    const prevBtn = document.getElementById('sotk-prev');
    const nextBtn = document.getElementById('sotk-next');

    if (track && prevBtn && nextBtn) {
        const scrollStep = 280;
        prevBtn.addEventListener('click', () => track.scrollBy({ left: -scrollStep, behavior: 'smooth' }));
        nextBtn.addEventListener('click', () => track.scrollBy({ left: scrollStep, behavior: 'smooth' }));
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Logika Pindah Tab
    document.querySelectorAll('.demo-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.demo-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.demo-tab-panel').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(btn.dataset.target)?.classList.add('active');
        });
    });

    if (typeof Chart === 'undefined') return;

    const dataUmur = [
        { umur: '0–4',   l: 61,  p: 48 },  { umur: '5–9',   l: 189, p: 213 },
        { umur: '10–14', l: 232, p: 209 }, { umur: '15–19', l: 241, p: 199 },
        { umur: '20–24', l: 224, p: 200 }, { umur: '25–29', l: 187, p: 178 },
        { umur: '30–34', l: 195, p: 188 }, { umur: '35–39', l: 174, p: 180 },
        { umur: '40–44', l: 228, p: 205 }, { umur: '45–49', l: 171, p: 176 },
        { umur: '50–54', l: 164, p: 147 }, { umur: '55–59', l: 142, p: 144 },
        { umur: '60–64', l: 101, p: 96 },  { umur: '65–69', l: 64,  p: 77 },
        { umur: '70–74', l: 46,  p: 52 },  { umur: '>75',   l: 32,  p: 53 }
    ];

    const ctxBar = document.getElementById('chartKelompokUmur');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: dataUmur.map(d => d.umur),
                datasets: [
                    { label: 'Laki-Laki', data: dataUmur.map(d => d.l), backgroundColor: '#1f6f50', borderRadius: 4 },
                    { label: 'Perempuan', data: dataUmur.map(d => d.p), backgroundColor: '#d97706', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', align: 'end' },
                    tooltip: {
                        callbacks: {
                            afterBody: items => 'Total: ' + items.reduce((s, i) => s + i.parsed.y, 0) + ' jiwa'
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } }
                }
            }
        });
    }

    const ctxDonut = document.getElementById('chartJenisKelamin');
    if (ctxDonut) {
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['Laki-Laki', 'Perempuan'],
                datasets: [{ data: [2451, 2365], backgroundColor: ['#1f6f50', '#d97706'], borderWidth: 2, borderColor: '#fff' }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\website-desa-anjun\resources\views/home.blade.php ENDPATH**/ ?>