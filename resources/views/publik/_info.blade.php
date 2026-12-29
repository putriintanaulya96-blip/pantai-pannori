@php
    $punyaKoordinat = filled($wisata->latitude) && filled($wisata->longitude);
    $lat = (float) $wisata->latitude;
    $lng = (float) $wisata->longitude;
    $d = 0.01;
    $bbox = ($lng - $d).','.($lat - $d).','.($lng + $d).','.($lat + $d);
    $linkPeta = $punyaKoordinat
        ? 'https://www.google.com/maps?q='.$lat.','.$lng
        : 'https://www.google.com/maps/search/?api=1&query='.urlencode($wisata->nama_wisata.' '.$wisata->alamat);

    // Ikon kecil untuk tiap fasilitas, dipilih dari kata kunci namanya.
    $ikonFasilitas = function (string $nama): string {
        $n = mb_strtolower($nama);
        $daftar = [
            'toilet' => '🚻', 'wc' => '🚻', 'kamar mandi' => '🚿', 'bilas' => '🚿',
            'musala' => '🕌', 'mushola' => '🕌', 'masjid' => '🕌',
            'gazebo' => '🛖', 'saung' => '🛖', 'parkir' => '🅿️',
            'warung' => '🍜', 'kantin' => '🍜', 'makan' => '🍜',
            'penginapan' => '🛏️', 'camping' => '⛺', 'ayunan' => '🎠', 'foto' => '📸',
        ];
        foreach ($daftar as $kata => $ikon) {
            if (str_contains($n, $kata)) {
                return $ikon;
            }
        }

        return '✨';
    };

    // Teks umum: boleh diubah sesuai kebutuhan pengelola.
    $alur = [
        ['🚗', 'Tiba dan parkir', 'Parkirkan kendaraan di area parkir yang tersedia.'],
        ['🎟️', 'Bayar di loket', 'Bayar tiket masuk dan retribusi di loket petugas.'],
        ['🏖️', 'Nikmati pantai', 'Bersantai, berfoto, dan jelajahi tepian pantai.'],
    ];
    $tips = [
        ['☀️', 'Datang pagi atau sore agar lebih sejuk'],
        ['🧴', 'Bawa topi, tabir surya, dan air minum'],
        ['🗑️', 'Jaga kebersihan, buang sampah pada tempatnya'],
        ['🛟', 'Hati-hati di air dan ikuti arahan petugas'],
    ];

    $adaBand = $fasilitas->isNotEmpty() || $tiket->isNotEmpty();
    $gabung = $fasilitas->isNotEmpty() && $tiket->isNotEmpty();
    $idBand = $gabung ? 'fasilitas-tiket' : ($fasilitas->isNotEmpty() ? 'fasilitas' : 'tiket');
    $labelBand = $gabung ? 'Fasilitas & Tiket' : ($fasilitas->isNotEmpty() ? 'Fasilitas' : 'Tiket');

    $menu = [['tentang', 'Tentang']];
    if ($adaBand) { $menu[] = [$idBand, $labelBand]; }
    $menu[] = ['lokasi', 'Lokasi'];
@endphp

<main class="info-wisata" id="info-wisata">
    <nav class="iw-nav" aria-label="Bagian informasi wisata">
        <div class="iw-wadah iw-nav-isi">
            <strong class="iw-nav-merek">{{ $wisata->nama_wisata }}</strong>
            <div class="iw-nav-menu">
                @foreach ($menu as $m)
                    <a href="#{{ $m[0] }}" data-spy="{{ $m[0] }}">{{ $m[1] }}</a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- STRIP RINGKAS --}}
    <section class="iw-strip-luar" aria-label="Ringkasan">
        <div class="iw-wadah iw-strip" data-strip>
            <div class="iw-stat">
                <span class="iw-stat-ikon" style="--w: #e6f3fd">🕒</span>
                <div>
                    <small>Jam buka</small>
                    <strong>{{ $wisata->jam_operasional }}</strong>
                    <span class="iw-status" data-jam="{{ $wisata->jam_operasional }}" hidden></span>
                </div>
            </div>
            @if ($tiket->isNotEmpty())
                <a class="iw-stat iw-stat-tautan" href="#tiket-blok">
                    <span class="iw-stat-ikon" style="--w: #fef3c7">🎟️</span>
                    <div>
                        <small>Tiket mulai dari</small>
                        <strong>Rp {{ number_format($tiket->min('tarif'), 0, ',', '.') }}</strong>
                    </div>
                </a>
            @endif
            @if ($fasilitas->isNotEmpty())
                <a class="iw-stat iw-stat-tautan" href="#fasilitas-blok">
                    <span class="iw-stat-ikon" style="--w: #dcfce7">🏝️</span>
                    <div>
                        <small>Fasilitas</small>
                        <strong><b data-hitung="{{ $fasilitas->count() }}">{{ $fasilitas->count() }}</b> tersedia</strong>
                    </div>
                </a>
            @endif
        </div>
    </section>

    {{-- TENTANG --}}
    <section class="iw-bagian" id="tentang">
        <div class="iw-wadah iw-dua">
            <div>
                <header class="iw-judul">
                    <span>Tentang</span>
                    <h2>Kenali {{ $wisata->nama_wisata }}</h2>
                </header>
                <p class="iw-isi">{!! nl2br(e($wisata->deskripsi)) !!}</p>

                <h3 class="iw-sub">Alur kunjungan</h3>
                <ol class="iw-alur">
                    @foreach ($alur as $i => $a)
                        <li>
                            <span class="iw-alur-no">{{ $i + 1 }}</span>
                            <div>
                                <strong>{{ $a[0] }} {{ $a[1] }}</strong>
                                <small>{{ $a[2] }}</small>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="iw-samping">
                <a class="iw-kartu iw-kartu-tautan" href="{{ $linkPeta }}" target="_blank" rel="noopener">
                    <span class="iw-stat-ikon" style="--w: #e6f3fd">📍</span>
                    <div>
                        <small>Alamat</small>
                        <strong>{{ $wisata->alamat }}</strong>
                        <em>Buka di peta &rarr;</em>
                    </div>
                </a>
                <div class="iw-kartu iw-tips">
                    <h3 class="iw-sub">Tips berkunjung</h3>
                    <ul>
                        @foreach ($tips as $t)
                            <li><span>{{ $t[0] }}</span>{{ $t[1] }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- FASILITAS + TIKET (berdampingan) --}}
    @if ($adaBand)
    <section class="iw-bagian iw-alt" id="{{ $idBand }}">
        <div class="iw-wadah iw-rata {{ $gabung ? '' : 'iw-rata-satu' }}">
            @if ($fasilitas->isNotEmpty())
            <div id="fasilitas-blok">
                <header class="iw-judul">
                    <span>Fasilitas</span>
                    <h2>Yang bisa Anda nikmati</h2>
                </header>
                <ul class="iw-fasilitas">
                    @foreach ($fasilitas as $f)
                        <li>
                            <span class="iw-fas-ikon" aria-hidden="true">{{ $ikonFasilitas($f->nama_fasilitas) }}</span>
                            <div>
                                <strong>{{ $f->nama_fasilitas }}</strong>
                                @if (filled($f->keterangan)) <small>{{ $f->keterangan }}</small> @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if ($tiket->isNotEmpty())
            <div id="tiket-blok">
                <header class="iw-judul">
                    <span>Tiket</span>
                    <h2>Harga tiket dan retribusi</h2>
                </header>
                <ul class="iw-harga">
                    @foreach ($tiket as $t)
                        <li>
                            <span>{{ $t->nama_tiket }}</span>
                            <strong>Rp {{ number_format($t->tarif, 0, ',', '.') }}</strong>
                        </li>
                    @endforeach
                </ul>
                <p class="iw-catatan">Tarif dapat berubah sewaktu-waktu. Pembayaran dilakukan di loket.</p>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- LOKASI --}}
    <section class="iw-bagian" id="lokasi">
        <div class="iw-wadah">
            <header class="iw-judul">
                <span>Lokasi</span>
                <h2>Cara menuju ke sini</h2>
            </header>
            <div class="iw-lokasi {{ $punyaKoordinat ? '' : 'iw-lokasi-tanpa-peta' }}">
                @if ($punyaKoordinat)
                    <iframe class="iw-peta" title="Peta lokasi {{ $wisata->nama_wisata }}" loading="lazy"
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $bbox }}&amp;layer=mapnik&amp;marker={{ $lat }},{{ $lng }}"></iframe>
                @endif
                <div class="iw-lokasi-kartu">
                    <small>Alamat</small>
                    <strong data-alamat>{{ $wisata->alamat }}</strong>
                    <a class="iw-btn" href="{{ $linkPeta }}" target="_blank" rel="noopener">Petunjuk arah</a>
                    <button type="button" class="iw-btn-garis" data-salin>Salin alamat</button>
                    <button type="button" class="iw-btn-garis" data-bagikan data-judul="{{ $wisata->nama_wisata }}">Bagikan halaman ini</button>
                </div>
            </div>
        </div>
    </section>

    <footer class="iw-kaki">&copy; {{ date('Y') }} {{ $wisata->nama_wisata }}, Kabupaten Luwu</footer>

    <button type="button" class="iw-ke-atas" data-ke-atas aria-label="Kembali ke atas" hidden>&uarr;</button>

</main>

<script>
(function () {
    var akar = document.getElementById('info-wisata');
    if (!akar) { return; }
    var q = function (s, c) { return (c || akar).querySelector(s); };
    var qa = function (s, c) { return Array.prototype.slice.call((c || akar).querySelectorAll(s)); };
    var kurangGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* 1. Menu ikut menyorot bagian yang sedang dibaca */
    var tautan = qa('[data-spy]');
    var bagian = tautan.map(function (a) { return document.getElementById(a.getAttribute('data-spy')); }).filter(Boolean);
    if ('IntersectionObserver' in window) {
        var pengamat = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (e) {
                if (!e.isIntersecting) { return; }
                tautan.forEach(function (a) {
                    a.classList.toggle('aktif', a.getAttribute('data-spy') === e.target.id);
                });
            });
        }, { rootMargin: '-35% 0px -60% 0px' });
        bagian.forEach(function (s) { pengamat.observe(s); });
    }

    /* 2. Status buka / tutup dari jam operasional (zona WITA) */
    var status = q('.iw-status');
    if (status) {
        var m = (status.getAttribute('data-jam') || '').match(/(\d{1,2})[.:](\d{2})\s*[-–]\s*(\d{1,2})[.:](\d{2})/);
        if (m) {
            var buka = (+m[1]) * 60 + (+m[2]);
            var tutup = (+m[3]) * 60 + (+m[4]);
            var jam = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Makassar', hour: '2-digit', minute: '2-digit', hour12: false }).format(new Date()).split(':');
            var kini = (+jam[0]) * 60 + (+jam[1]);
            var terbuka = buka <= tutup ? (kini >= buka && kini < tutup) : (kini >= buka || kini < tutup);
            status.textContent = terbuka ? 'Sedang buka' : 'Sedang tutup';
            status.className = 'iw-status ' + (terbuka ? 'buka' : 'tutup');
            status.hidden = false;
        }
    }

    /* 3. Angka pada strip ringkas naik perlahan saat terlihat */
    var angka = qa('[data-hitung]');
    var jalankanAngka = function () {
        angka.forEach(function (el) {
            var target = +el.getAttribute('data-hitung');
            if (kurangGerak || target < 1) { el.textContent = String(target); return; }
            var mulai = null;
            var langkah = function (t) {
                if (mulai === null) { mulai = t; }
                var p = Math.min(1, (t - mulai) / 800);
                el.textContent = String(Math.round(target * (1 - Math.pow(1 - p, 3))));
                if (p < 1) { requestAnimationFrame(langkah); }
            };
            el.textContent = '0';
            requestAnimationFrame(langkah);
        });
    };
    var strip = q('[data-strip]');
    if (strip && angka.length && 'IntersectionObserver' in window) {
        var sekali = new IntersectionObserver(function (daftar, o) {
            if (daftar[0].isIntersecting) { jalankanAngka(); o.disconnect(); }
        }, { threshold: 0.4 });
        sekali.observe(strip);
    }

    /* 4. Salin alamat dan bagikan */
    var umpan = function (tombol, teks) {
        var asli = tombol.getAttribute('data-asli') || tombol.textContent;
        tombol.setAttribute('data-asli', asli);
        tombol.textContent = teks;
        setTimeout(function () { tombol.textContent = asli; }, 1800);
    };
    var salin = function (teks, tombol, pesan) {
        var selesai = function () { umpan(tombol, pesan); };
        if (navigator.clipboard && window.isSecureContext !== false) {
            navigator.clipboard.writeText(teks).then(selesai, function () { cadangan(); });
        } else { cadangan(); }
        function cadangan() {
            var t = document.createElement('textarea');
            t.value = teks; t.style.position = 'fixed'; t.style.opacity = '0';
            document.body.appendChild(t); t.select();
            try { document.execCommand('copy'); } catch (err) {}
            document.body.removeChild(t); selesai();
        }
    };
    var tombolSalin = q('[data-salin]');
    if (tombolSalin) {
        tombolSalin.addEventListener('click', function () {
            salin(q('[data-alamat]').textContent.trim(), tombolSalin, 'Alamat tersalin ✓');
        });
    }
    var tombolBagikan = q('[data-bagikan]');
    if (tombolBagikan) {
        tombolBagikan.addEventListener('click', function () {
            var url = location.href.split('#')[0];
            var judul = tombolBagikan.getAttribute('data-judul');
            if (navigator.share) {
                navigator.share({ title: judul, url: url }).catch(function () {});
            } else {
                salin(url, tombolBagikan, 'Tautan tersalin ✓');
            }
        });
    }

    /* 5. Tombol kembali ke atas */
    var keAtas = q('[data-ke-atas]');
    if (keAtas) {
        var atur = function () { keAtas.hidden = window.scrollY < 700; };
        window.addEventListener('scroll', atur, { passive: true });
        atur();
        keAtas.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    }
})();
</script>