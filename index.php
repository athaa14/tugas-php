<?php
// =====================================================================
// HALAMAN UTAMA (BERANDA)
// Beranda marketplace hasil laut.
// =====================================================================

require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/layout.php';

mulaiSession();

$daftarIkan = muatIkan();
$daftarPesanan = muatPesanan();
$statIkan = statistikIkan($daftarIkan);
$statPesanan = statistikPesanan($daftarPesanan);

?>
<?php renderHead('Beranda'); ?>
<body class="min-h-screen bg-slate-50 text-slate-800">
<?php renderHeader('beranda', 'Pangandaran'); ?>
<main class="mx-auto max-w-6xl px-6 py-10">
    <section class="overflow-hidden rounded-3xl bg-slate-900 px-8 py-12 text-white sm:px-12">
        <p class="text-sm font-semibold uppercase tracking-wider text-cyan-300">Marketplace hasil laut Pangandaran</p>
        <h1 class="mt-3 max-w-3xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
            Laut<span class="text-cyan-400">Kita</span>
        </h1>
        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">
            Pantau kesegaran hasil laut, kelola persediaan, dan simulasikan pesanan dalam satu tempat.
        </p>
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="program1_kesegaran_ikan.php" class="rounded-lg bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-400">Lihat hasil laut</a>
            <a href="program4_manajemen_stok.php" class="rounded-lg border border-white/20 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Kelola persediaan</a>
            <a href="program3_simulasi_transaksi.php" class="rounded-lg border border-white/20 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Simulasikan pesanan</a>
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

</main>
<?php renderFooter(); ?>
