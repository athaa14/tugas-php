<?php
// =====================================================================
// HALAMAN UTAMA (BERANDA)
// Menghubungkan seluruh program tugas menjadi satu aplikasi kecil.
// =====================================================================

require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/layout.php';

mulaiSession();

$daftarIkan = muatIkan();
$daftarPesanan = muatPesanan();
$statIkan = statistikIkan($daftarIkan);
$statPesanan = statistikPesanan($daftarPesanan);

$program = [
    [
        'nomor' => '01',
        'judul' => 'Kesegaran Ikan',
        'berkas' => 'program1_kesegaran_ikan.php',
        'deskripsi' => 'Menampilkan data hasil laut dengan filter kesegaran dan pencarian nama memakai method GET.',
        'materi' => ['if-elseif-else', 'foreach', 'GET', 'filter data'],
        'warna' => 'emerald',
    ],
    [
        'nomor' => '02',
        'judul' => 'Kalkulator Pendapatan',
        'berkas' => 'program2_kalkulator_pendapatan.php',
        'deskripsi' => 'Menghitung pendapatan kotor dan bersih nelayan dari berat, harga, dan biaya operasional.',
        'materi' => ['POST', 'aritmatika', 'fungsi tanpa parameter'],
        'warna' => 'cyan',
    ],
    [
        'nomor' => '03',
        'judul' => 'Simulasi Transaksi',
        'berkas' => 'program3_simulasi_transaksi.php',
        'deskripsi' => 'Keranjang pembelian dengan diskon bertingkat, ongkos kirim, dan rincian pembayaran.',
        'materi' => ['POST + GET', 'fungsi berparameter', 'array'],
        'warna' => 'slate',
    ],
    [
        'nomor' => '04',
        'judul' => 'Manajemen Stok',
        'berkas' => 'program4_manajemen_stok.php',
        'deskripsi' => 'CRUD produk hasil laut: tambah, ubah, hapus, cari, urutkan, pagination, dan ekspor CSV.',
        'materi' => ['CRUD', 'validasi', 'JSON', 'pagination'],
        'warna' => 'amber',
    ],
    [
        'nomor' => '05',
        'judul' => 'Riwayat Pesanan',
        'berkas' => 'program5_riwayat_pesanan.php',
        'deskripsi' => 'Arsip transaksi dari halaman simulasi, lengkap dengan filter tanggal dan statistik omzet.',
        'materi' => ['session', 'filter tanggal', 'statistik'],
        'warna' => 'rose',
    ],
];

function warnaKartu(string $warna): array
{
    $peta = [
        'emerald' => ['badge' => 'bg-emerald-50 text-emerald-700', 'garis' => 'group-hover:border-emerald-300'],
        'cyan' => ['badge' => 'bg-cyan-50 text-cyan-700', 'garis' => 'group-hover:border-cyan-300'],
        'slate' => ['badge' => 'bg-slate-100 text-slate-700', 'garis' => 'group-hover:border-slate-400'],
        'amber' => ['badge' => 'bg-amber-50 text-amber-700', 'garis' => 'group-hover:border-amber-300'],
        'rose' => ['badge' => 'bg-rose-50 text-rose-700', 'garis' => 'group-hover:border-rose-300'],
    ];
    return $peta[$warna] ?? $peta['cyan'];
}
?>
<?php renderHead('Beranda'); ?>
<body class="min-h-screen bg-slate-50 text-slate-800">
<?php renderHeader('beranda', 'Tugas Kelompok PHP'); ?>
<main class="mx-auto max-w-6xl px-6 py-10">
    <section class="overflow-hidden rounded-3xl bg-slate-900 px-8 py-12 text-white sm:px-12">
        <p class="text-sm font-semibold uppercase tracking-wider text-cyan-300">Marketplace hasil laut Pangandaran</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
            Laut<span class="text-cyan-400">Kita</span>
        </h1>
        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">
            Aplikasi simulasi pengelolaan hasil laut nelayan. Dibuat untuk tugas PHP dasar dengan
            method <strong class="text-white">GET</strong>, <strong class="text-white">POST</strong>,
            perulangan, percabangan, fungsi, dan penyimpanan data sederhana.
        </p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="program1_kesegaran_ikan.php" class="rounded-lg bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-400">Mulai dari Program 01</a>
            <a href="program4_manajemen_stok.php" class="rounded-lg border border-white/20 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Kelola stok</a>
            <a href="program3_simulasi_transaksi.php" class="rounded-lg border border-white/20 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Buat pesanan</a>
        </div>
    </section>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Jenis produk</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $statIkan['jenis'] ?></p>
            <p class="mt-1 text-xs text-slate-400"><?= (int) $statIkan['sangat_segar'] ?> sangat segar</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total stok</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= number_format((int) $statIkan['total_stok'], 0, ',', '.') ?> <span class="text-sm font-medium text-slate-500">kg</span></p>
            <p class="mt-1 text-xs text-slate-400">Rata-rata <?= (int) $statIkan['rata_stok'] ?> kg/produk</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Nilai persediaan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= formatRupiah((int) $statIkan['nilai']) ?></p>
            <p class="mt-1 text-xs text-slate-400"><?= (int) $statIkan['kritis'] ?> stok kritis, <?= (int) $statIkan['habis'] ?> habis</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total omzet</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= formatRupiah((int) $statPesanan['omzet']) ?></p>
            <p class="mt-1 text-xs text-slate-400"><?= (int) $statPesanan['jumlah'] ?> pesanan tercatat</p>
        </div>
    </section>

    <section class="mt-10">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-cyan-700">Daftar program</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Lima halaman tugas</h2>
            </div>
            <p class="text-sm text-slate-500">Klik kartu untuk membuka program.</p>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-2">
            <?php foreach ($program as $item): ?>
                <?php $warna = warnaKartu($item['warna']); ?>
                <a href="<?= e($item['berkas']) ?>" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md <?= e($warna['garis']) ?>">
                    <div class="flex items-start justify-between gap-4">
                        <span class="rounded-lg px-2.5 py-1 text-xs font-bold <?= e($warna['badge']) ?>">Program <?= e($item['nomor']) ?></span>
                        <span class="text-sm font-semibold text-slate-300 transition group-hover:text-cyan-600">Buka →</span>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-slate-900"><?= e($item['judul']) ?></h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500"><?= e($item['deskripsi']) ?></p>
                    <div class="mt-4 flex flex-wrap gap-1.5">
                        <?php foreach ($item['materi'] as $materi): ?>
                            <span class="rounded-full bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-500 ring-1 ring-slate-200"><?= e($materi) ?></span>
                        <?php endforeach; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-slate-900">Cara menjalankan</h2>
                <p class="mt-1 text-sm text-slate-500">Letakkan folder ini di <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">htdocs</code>, jalankan Apache, lalu buka salah satu halaman.</p>
            </div>
            <div class="rounded-xl bg-slate-50 px-4 py-3 text-xs leading-6 text-slate-600">
                <p><span class="font-semibold text-slate-800">XAMPP:</span> http://localhost/tugas-php/index.php</p>
                <p><span class="font-semibold text-slate-800">Data:</span> tersimpan otomatis di folder <code>data/</code></p>
            </div>
        </div>
    </section>
</main>
<?php renderFooter('Tugas PHP Dasar · if-else, foreach, fungsi, GET, POST, session, dan JSON'); ?>
