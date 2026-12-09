<?php
// =====================================================================
// inc/layout.php
// Bagian tampilan yang dipakai bersama oleh semua halaman:
// <head>, header + navigasi, flash message, dan footer.
// =====================================================================

require_once __DIR__ . '/functions.php';

function renderHead(string $judul, string $tambahanHead = ''): void
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> | LautKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?= $tambahanHead ?>
</head>
    <?php
}

function renderNav(string $aktif): void
{
    $menu = [
        'beranda' => ['index.php', 'Beranda'],
        'kesegaran' => ['program1_kesegaran_ikan.php', 'Kesegaran Ikan'],
        'pendapatan' => ['program2_kalkulator_pendapatan.php', 'Pendapatan'],
        'simulasi' => ['program3_simulasi_transaksi.php', 'Simulasi Transaksi'],
        'stok' => ['program4_manajemen_stok.php', 'Manajemen Stok'],
        'riwayat' => ['program5_riwayat_pesanan.php', 'Riwayat Pesanan'],
    ];
    ?>
    <nav class="order-3 flex w-full flex-wrap gap-1 rounded-full bg-slate-100 p-1 sm:order-none sm:w-auto" aria-label="Navigasi halaman">
        <?php foreach ($menu as $kunci => $item): ?>
            <?php if ($kunci === $aktif): ?>
                <a href="<?= e($item[0]) ?>" aria-current="page" class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-cyan-800 shadow-sm"><?= e($item[1]) ?></a>
            <?php else: ?>
                <a href="<?= e($item[0]) ?>" class="rounded-full px-4 py-2 text-xs font-medium text-slate-500 transition hover:bg-white hover:text-slate-900"><?= e($item[1]) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <?php
}

function renderHeader(string $aktif, string $badge, string $subjudul = 'Hasil laut langsung dari nelayan'): void
{
    ?>
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">
        <div>
            <p class="text-xl font-bold tracking-tight text-slate-900">Laut<span class="text-cyan-700">Kita</span></p>
            <p class="text-xs text-slate-500"><?= e($subjudul) ?></p>
        </div>
        <?php renderNav($aktif); ?>
        <span class="rounded-full bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-800"><?= e($badge) ?></span>
    </div>
</header>
    <?php
}

function renderFlash(): void
{
    $flash = ambilFlash();
    if ($flash === null) {
        return;
    }
    $peta = [
        'sukses' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'error' => 'border-rose-200 bg-rose-50 text-rose-800',
        'info' => 'border-cyan-200 bg-cyan-50 text-cyan-900',
    ];
    $kelas = $peta[$flash['tipe'] ?? 'info'] ?? $peta['info'];
    ?>
    <div class="mb-6 rounded-xl border px-4 py-3 text-sm font-medium <?= e($kelas) ?>" role="status">
        <?= e($flash['pesan'] ?? '') ?>
    </div>
    <?php
}

function renderFooter(string $catatan = ''): void
{
    ?>
<footer class="mt-10 border-t border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-6 py-6 text-center">
        <p class="text-xs text-slate-400">LautKita · Marketplace hasil laut Pangandaran</p>
        <?php if ($catatan !== ''): ?>
            <p class="mt-1 text-xs text-slate-500"><?= e($catatan) ?></p>
        <?php endif; ?>
    </div>
</footer>
</body>
</html>
    <?php
}
