<?php
// =====================================================================
// PROGRAM 5: Riwayat Pesanan
// Menampilkan transaksi yang dibuat dari halaman Simulasi Transaksi.
// Materi: membaca data JSON, filter tanggal, pencarian, foreach,
// statistik, session, CSRF, dan method POST untuk menghapus riwayat.
// =====================================================================

require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/layout.php';

mulaiSession();

// ---------------------------------------------------------------------
// PROSES POST (hapus satu pesanan / kosongkan riwayat)
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid($_POST['csrf'] ?? null)) {
        setFlash('error', 'Sesi keamanan tidak valid. Silakan ulangi.');
        redirect('program5_riwayat_pesanan.php');
    }

    $aksi = (string) ($_POST['aksi'] ?? '');

    if ($aksi === 'hapus') {
        $kode = (string) ($_POST['kode'] ?? '');
        if (hapusPesanan($kode)) {
            setFlash('sukses', 'Pesanan ' . $kode . ' berhasil dihapus dari riwayat.');
        } else {
            setFlash('error', 'Pesanan tidak ditemukan.');
        }
        redirect('program5_riwayat_pesanan.php');
    }

    if ($aksi === 'kosongkan') {
        if (kosongkanPesanan()) {
            setFlash('sukses', 'Seluruh riwayat pesanan berhasil dikosongkan.');
        } else {
            setFlash('error', 'Riwayat pesanan gagal dikosongkan.');
        }
        redirect('program5_riwayat_pesanan.php');
    }
}

// ---------------------------------------------------------------------
// FILTER & PAGINASI (GET)
// ---------------------------------------------------------------------
$daftarPesanan = muatPesanan();
$statistik = statistikPesanan($daftarPesanan);

$q = trim((string) ($_GET['q'] ?? ''));
$dari = trim((string) ($_GET['dari'] ?? ''));
$sampai = trim((string) ($_GET['sampai'] ?? ''));
$adaFilter = $q !== '' || $dari !== '' || $sampai !== '';

$daftarSaring = filterRiwayat($daftarPesanan, $q, $dari, $sampai);
$daftarSaring = array_reverse($daftarSaring); // Terbaru tampil lebih dulu.

$halaman = isset($_GET['hal']) ? (int) $_GET['hal'] : 1;
$pager = paginasi($daftarSaring, $halaman, 5);

$kodeBaru = (string) ($_GET['baru'] ?? '');
$pesananBaru = $kodeBaru !== '' ? cariPesanan($daftarPesanan, $kodeBaru) : null;
?>
<?php renderHead('Riwayat Pesanan'); ?>
<body class="min-h-screen bg-slate-50 text-slate-800">
<?php renderHeader('riwayat', 'Program PHP 05'); ?>
<main class="mx-auto max-w-6xl px-6 py-10">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-cyan-700">Arsip transaksi</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Riwayat pesanan</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Setiap pesanan yang dihitung di halaman Simulasi Transaksi otomatis tersimpan di sini.
            </p>
        </div>
        <a href="program3_simulasi_transaksi.php" class="inline-flex items-center gap-2 rounded-lg bg-cyan-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">
            + Buat pesanan baru
        </a>
    </div>

    <?php renderFlash(); ?>

    <?php if ($pesananBaru !== null): ?>
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            Pesanan <strong><?= e($kodeBaru) ?></strong> berhasil disimpan dengan total
            <strong><?= formatRupiah((int) ($pesananBaru['total'] ?? 0)) ?></strong>.
        </div>
    <?php endif; ?>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Jumlah pesanan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $statistik['jumlah'] ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total omzet</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= formatRupiah((int) $statistik['omzet']) ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total item terjual</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= number_format((int) $statistik['item'], 0, ',', '.') ?> <span class="text-sm font-medium text-slate-500">kg</span></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Rata-rata / pesanan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= formatRupiah((int) $statistik['rata']) ?></p>
        </div>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-slate-900">Cari riwayat</h2>
                <p class="mt-1 text-sm text-slate-500">Cari berdasarkan kode pesanan atau nama produk, dan batasi tanggal.</p>
            </div>
            <?php if (count($daftarPesanan) > 0): ?>
                <form method="post" action="program5_riwayat_pesanan.php" onsubmit="return confirm('Kosongkan seluruh riwayat pesanan? Tindakan ini tidak dapat dibatalkan.');">
                    <input type="hidden" name="aksi" value="kosongkan">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                        Kosongkan riwayat
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <form method="get" action="program5_riwayat_pesanan.php" class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_170px_170px_auto]">
            <div>
                <label for="q" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Kata kunci</label>
                <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="Kode atau nama produk"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
            </div>
            <div>
                <label for="dari" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Dari tanggal</label>
                <input type="date" id="dari" name="dari" value="<?= e($dari) ?>"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
            </div>
            <div>
                <label for="sampai" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Sampai tanggal</label>
                <input type="date" id="sampai" name="sampai" value="<?= e($sampai) ?>"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Terapkan</button>
                <?php if ($adaFilter): ?>
                    <a href="program5_riwayat_pesanan.php" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-500 transition hover:border-slate-400">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <div class="mt-6 space-y-4">
        <?php if (count($pager['data']) === 0): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <p class="text-lg font-semibold text-slate-800">Belum ada pesanan</p>
                <p class="mt-2 text-sm text-slate-500">
                    <?= $adaFilter ? 'Tidak ada pesanan yang cocok dengan filter.' : 'Hitung pesanan di halaman Simulasi Transaksi, lalu riwayatnya akan muncul di sini.' ?>
                </p>
                <a href="program3_simulasi_transaksi.php" class="mt-4 inline-block rounded-lg bg-cyan-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Buat pesanan</a>
            </div>
        <?php endif; ?>

        <?php foreach ($pager['data'] as $pesanan): ?>
            <?php
            $items = is_array($pesanan['items'] ?? null) ? $pesanan['items'] : [];
            $totalKg = 0;
            foreach ($items as $item) {
                $totalKg += (int) ($item['jumlah'] ?? 0);
            }
            $pengiriman = (string) ($pesanan['pengiriman'] ?? 'reguler');
            $sedangBaru = $kodeBaru !== '' && $kodeBaru === (string) ($pesanan['kode'] ?? '');
            ?>
            <article class="overflow-hidden rounded-2xl border <?= $sedangBaru ? 'border-emerald-300 ring-2 ring-emerald-100' : 'border-slate-200' ?> bg-white shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 px-6 py-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-bold tracking-tight text-slate-900"><?= e($pesanan['kode'] ?? '-') ?></p>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $pengiriman === 'ekspres' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600' ?>">
                                <?= e(ucfirst($pengiriman)) ?>
                            </span>
                            <?php if ($sedangBaru): ?>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Baru</span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-1 text-sm text-slate-500"><?= e(formatTanggalIndonesia($pesanan['waktu'] ?? '')) ?> · <?= count($items) ?> jenis produk · <?= $totalKg ?> kg</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs uppercase tracking-wider text-slate-400">Total bayar</p>
                            <p class="text-xl font-bold text-cyan-800"><?= formatRupiah((int) ($pesanan['total'] ?? 0)) ?></p>
                        </div>
                        <form method="post" action="program5_riwayat_pesanan.php" onsubmit="return confirm('Hapus pesanan ini dari riwayat?');">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="kode" value="<?= e($pesanan['kode'] ?? '') ?>">
                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">Hapus</button>
                        </form>
                    </div>
                </div>

                <details class="px-6 py-4" <?= $sedangBaru ? 'open' : '' ?>>
                    <summary class="cursor-pointer text-sm font-semibold text-cyan-700">Lihat rincian produk</summary>
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full min-w-[480px] text-left text-sm">
                            <thead class="text-xs uppercase tracking-wide text-slate-400">
                                <tr>
                                    <th class="pb-2 font-semibold">Produk</th>
                                    <th class="pb-2 font-semibold">Harga/kg</th>
                                    <th class="pb-2 font-semibold">Jumlah</th>
                                    <th class="pb-2 text-right font-semibold">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="py-2 font-medium text-slate-800"><?= e($item['nama'] ?? '') ?></td>
                                        <td class="py-2 text-slate-600"><?= formatRupiah((int) ($item['harga'] ?? 0)) ?></td>
                                        <td class="py-2 text-slate-600"><?= (int) ($item['jumlah'] ?? 0) ?> kg</td>
                                        <td class="py-2 text-right font-semibold text-slate-800"><?= formatRupiah((int) ($item['subtotal'] ?? 0)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="font-medium text-slate-800"><?= formatRupiah((int) ($pesanan['subtotal'] ?? 0)) ?></span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Diskon</span>
                            <span class="font-medium text-emerald-700">− <?= formatRupiah((int) ($pesanan['diskon'] ?? 0)) ?></span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Ongkos kirim</span>
                            <span class="font-medium text-slate-800"><?= formatRupiah((int) ($pesanan['ongkir'] ?? 0)) ?></span>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-dashed border-slate-200 pt-2">
                            <span class="font-semibold text-slate-900">Total</span>
                            <span class="font-bold text-cyan-800"><?= formatRupiah((int) ($pesanan['total'] ?? 0)) ?></span>
                        </div>
                    </div>
                </details>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($pager['total_halaman'] > 1): ?>
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-6 py-4">
            <p class="text-xs text-slate-500">Menampilkan <?= (int) $pager['mulai'] ?>–<?= (int) $pager['selesai'] ?> dari <?= (int) $pager['total'] ?> pesanan</p>
            <div class="flex flex-wrap items-center gap-1">
                <?php for ($i = 1; $i <= $pager['total_halaman']; $i++): ?>
                    <a href="<?= e(urlDengan(['hal' => $i], 'program5_riwayat_pesanan.php')) ?>"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold transition <?= $i === $pager['halaman'] ? 'bg-cyan-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>

    <p class="mt-8 text-center text-xs text-slate-400">Riwayat disimpan di folder <code class="rounded bg-slate-100 px-1.5 py-0.5">data/pesanan.json</code>. Maksimal 100 pesanan terakhir.</p>
</main>
<?php renderFooter('Program 5 · Riwayat transaksi dan filter tanggal'); ?>
