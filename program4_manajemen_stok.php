<?php
// =====================================================================
// PROGRAM 4: Manajemen Stok Ikan (CRUD)
// Materi baru: penyimpanan data JSON, validasi form, session,
// flash message, keamanan CSRF, pagination, sorting, filter, ekspor CSV.
// Method: GET untuk menampilkan/mencari data, POST untuk tambah,
// ubah, dan hapus data.
// =====================================================================

require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/layout.php';

mulaiSession();

$errors = [];
$formData = formIkanKosong();
$modeEdit = false;

// ---------------------------------------------------------------------
// PROSES POST (tambah, ubah, hapus)
// ---------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');

    if (!csrfValid($_POST['csrf'] ?? null)) {
        setFlash('error', 'Sesi keamanan tidak valid. Silakan ulangi.');
        redirect('program4_manajemen_stok.php');
    }

    if ($aksi === 'hapus') {
        $id = (int) ($_POST['id'] ?? 0);
        if (hapusIkan($id)) {
            setFlash('sukses', 'Produk berhasil dihapus dari daftar stok.');
        } else {
            setFlash('error', 'Produk tidak ditemukan atau gagal dihapus.');
        }
        redirect('program4_manajemen_stok.php');
    }

    if ($aksi === 'simpan') {
        $editId = (int) ($_POST['id'] ?? 0);
        $formData = [
            'id' => $editId,
            'nama' => trim((string) ($_POST['nama'] ?? '')),
            'asal' => trim((string) ($_POST['asal'] ?? '')),
            'kesegaran' => (int) ($_POST['kesegaran'] ?? 0),
            'stok' => trim((string) ($_POST['stok'] ?? '')),
            'harga' => trim((string) ($_POST['harga'] ?? '')),
        ];
        $modeEdit = $editId > 0;
        $errors = validasiIkan($formData);

        if (count($errors) === 0) {
            if ($modeEdit) {
                $berhasil = ubahIkan($editId, $formData);
                $pesan = 'Data produk berhasil diperbarui.';
            } else {
                $idBaru = tambahIkan($formData);
                $berhasil = $idBaru !== null;
                $pesan = 'Produk baru berhasil ditambahkan.';
            }
            if ($berhasil) {
                setFlash('sukses', $pesan);
            } else {
                setFlash('error', 'Data gagal disimpan. Pastikan folder data/ dapat ditulis.');
            }
            redirect('program4_manajemen_stok.php');
        }
    }
} elseif (isset($_GET['edit'])) {
    // GET: menampilkan form ubah berdasarkan id.
    $produk = cariIkanById(muatIkan(), (int) $_GET['edit']);
    if ($produk !== null) {
        $formData = $produk;
        $modeEdit = true;
    } else {
        setFlash('error', 'Produk yang ingin diubah tidak ditemukan.');
    }
}

// ---------------------------------------------------------------------
// DATA UNTUK DITAMPILKAN (GET)
// ---------------------------------------------------------------------
$daftarIkan = muatIkan();
$statistik = statistikIkan($daftarIkan);

$q = trim((string) ($_GET['q'] ?? ''));
$filter = (string) ($_GET['kesegaran'] ?? 'semua');
if (!in_array($filter, ['semua', '1', '2', '3'], true)) {
    $filter = 'semua';
}
$urut = (string) ($_GET['urut'] ?? 'nama');
if (!in_array($urut, ['nama', 'harga', 'stok', 'kesegaran'], true)) {
    $urut = 'nama';
}
$arah = strtolower((string) ($_GET['arah'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';

$daftarSaring = cariIkan($daftarIkan, $q);
$daftarSaring = filterKesegaran($daftarSaring, $filter);
$daftarSaring = urutkanIkan($daftarSaring, $urut, $arah);

// Ekspor CSV memakai data yang sudah difilter & diurutkan.
if (isset($_GET['aksi']) && $_GET['aksi'] === 'ekspor') {
    $baris = [];
    foreach ($daftarSaring as $ikan) {
        $baris[] = [
            $ikan['id'] ?? '',
            $ikan['nama'] ?? '',
            $ikan['asal'] ?? '',
            labelKesegaran((int) ($ikan['kesegaran'] ?? 0)),
            $ikan['stok'] ?? 0,
            $ikan['harga'] ?? 0,
            (int) ($ikan['stok'] ?? 0) * (int) ($ikan['harga'] ?? 0),
        ];
    }
    kirimCsv(
        'stok-ikan-' . date('Ymd') . '.csv',
        ['ID', 'Nama Produk', 'Asal', 'Kesegaran', 'Stok (kg)', 'Harga/kg', 'Nilai Persediaan'],
        $baris
    );
    exit;
}

$halaman = isset($_GET['hal']) ? (int) $_GET['hal'] : 1;
$pager = paginasi($daftarSaring, $halaman, 5);
$adaFilter = $q !== '' || $filter !== 'semua';
?>
<?php renderHead('Manajemen Stok Ikan'); ?>
<body class="min-h-screen bg-slate-50 text-slate-800">
<?php renderHeader('stok', 'Program PHP 04'); ?>
<main class="mx-auto max-w-6xl px-6 py-10">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-cyan-700">Kelola persediaan</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Manajemen stok ikan</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Tambah, ubah, cari, dan hapus data hasil laut. Semua perubahan langsung tersimpan ke
                <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs text-slate-700">data/ikan.json</code>.
            </p>
        </div>
        <a href="program5_riwayat_pesanan.php" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
            Lihat riwayat pesanan
        </a>
    </div>

    <?php renderFlash(); ?>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Jenis produk</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $statistik['jenis'] ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total stok</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= number_format((int) $statistik['total_stok'], 0, ',', '.') ?> <span class="text-sm font-medium text-slate-500">kg</span></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Nilai persediaan</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= formatRupiah((int) $statistik['nilai']) ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Stok kritis / habis</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $statistik['kritis'] ?> <span class="text-slate-300">/</span> <?= (int) $statistik['habis'] ?></p>
            <p class="mt-1 text-xs text-slate-400">Kritis = stok 1–10 kg</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <!-- FORM TAMBAH / UBAH -->
        <section id="form-ikan" class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-cyan-700"><?= $modeEdit ? 'Ubah produk' : 'Tambah produk' ?></p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900"><?= $modeEdit ? 'Perbarui data ikan' : 'Data ikan baru' ?></h2>
                </div>
                <?php if ($modeEdit): ?>
                    <a href="<?= e(urlDengan(['edit' => null], 'program4_manajemen_stok.php')) ?>" class="text-xs font-semibold text-slate-500 hover:text-rose-600">Batal</a>
                <?php endif; ?>
            </div>

            <form method="post" action="program4_manajemen_stok.php" class="mt-5 space-y-4">
                <input type="hidden" name="aksi" value="simpan">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int) $formData['id'] ?>">

                <div>
                    <label for="nama" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Nama produk</label>
                    <input type="text" id="nama" name="nama" value="<?= e($formData['nama']) ?>" placeholder="Contoh: Ikan Tuna"
                        class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-cyan-500 <?= isset($errors['nama']) ? 'border-rose-400 focus:border-rose-400' : 'border-slate-300 focus:border-cyan-500' ?>">
                    <?php if (isset($errors['nama'])): ?><p class="mt-1 text-xs text-rose-600"><?= e($errors['nama']) ?></p><?php endif; ?>
                </div>

                <div>
                    <label for="asal" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Asal produk <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input type="text" id="asal" name="asal" value="<?= e($formData['asal']) ?>" placeholder="Contoh: Pangandaran"
                        class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-cyan-500 <?= isset($errors['asal']) ? 'border-rose-400 focus:border-rose-400' : 'border-slate-300 focus:border-cyan-500' ?>">
                    <?php if (isset($errors['asal'])): ?><p class="mt-1 text-xs text-rose-600"><?= e($errors['asal']) ?></p><?php endif; ?>
                </div>

                <div>
                    <label for="kesegaran" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Tingkat kesegaran</label>
                    <select id="kesegaran" name="kesegaran"
                        class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-cyan-500 <?= isset($errors['kesegaran']) ? 'border-rose-400 focus:border-rose-400' : 'border-slate-300 focus:border-cyan-500' ?>">
                        <option value="1" <?= (int) $formData['kesegaran'] === 1 ? 'selected' : '' ?>>1 — Sangat Segar</option>
                        <option value="2" <?= (int) $formData['kesegaran'] === 2 ? 'selected' : '' ?>>2 — Segar</option>
                        <option value="3" <?= (int) $formData['kesegaran'] === 3 ? 'selected' : '' ?>>3 — Perlu Segera Dijual</option>
                    </select>
                    <?php if (isset($errors['kesegaran'])): ?><p class="mt-1 text-xs text-rose-600"><?= e($errors['kesegaran']) ?></p><?php endif; ?>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="stok" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Stok (kg)</label>
                        <input type="number" id="stok" name="stok" min="0" step="1" value="<?= e($formData['stok']) ?>"
                            class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-cyan-500 <?= isset($errors['stok']) ? 'border-rose-400 focus:border-rose-400' : 'border-slate-300 focus:border-cyan-500' ?>">
                        <?php if (isset($errors['stok'])): ?><p class="mt-1 text-xs text-rose-600"><?= e($errors['stok']) ?></p><?php endif; ?>
                    </div>
                    <div>
                        <label for="harga" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Harga / kg (Rp)</label>
                        <input type="number" id="harga" name="harga" min="1" step="500" value="<?= e($formData['harga']) ?>"
                            class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:ring-1 focus:ring-cyan-500 <?= isset($errors['harga']) ? 'border-rose-400 focus:border-rose-400' : 'border-slate-300 focus:border-cyan-500' ?>">
                        <?php if (isset($errors['harga'])): ?><p class="mt-1 text-xs text-rose-600"><?= e($errors['harga']) ?></p><?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-800">
                    <?= $modeEdit ? 'Simpan perubahan' : 'Tambah produk' ?>
                </button>
            </form>

            <div class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500">
                Data disimpan sebagai JSON, jadi tidak perlu database. Halaman ini memakai method
                <strong class="text-slate-700">POST</strong> untuk mengubah data dan <strong class="text-slate-700">GET</strong> untuk pencarian/filter.
            </div>
        </section>

        <!-- DAFTAR PRODUK -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">Daftar stok hasil laut</h2>
                        <p class="mt-1 text-sm text-slate-500"><?= (int) $pager['total'] ?> produk cocok dengan filter saat ini.</p>
                    </div>
                    <a href="<?= e(urlDengan(['aksi' => 'ekspor', 'hal' => null], 'program4_manajemen_stok.php')) ?>"
                       class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-cyan-500 hover:text-cyan-700">
                        ⬇ Ekspor CSV
                    </a>
                </div>

                <form method="get" action="program4_manajemen_stok.php" class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_150px_150px_120px_auto]">
                    <div>
                        <label for="q" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Cari</label>
                        <input type="text" id="q" name="q" value="<?= e($q) ?>" placeholder="Nama atau asal"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                    </div>
                    <div>
                        <label for="kesegaran-filter" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Kesegaran</label>
                        <select id="kesegaran-filter" name="kesegaran" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                            <option value="semua" <?= $filter === 'semua' ? 'selected' : '' ?>>Semua</option>
                            <option value="1" <?= $filter === '1' ? 'selected' : '' ?>>Sangat Segar</option>
                            <option value="2" <?= $filter === '2' ? 'selected' : '' ?>>Segar</option>
                            <option value="3" <?= $filter === '3' ? 'selected' : '' ?>>Perlu Dijual</option>
                        </select>
                    </div>
                    <div>
                        <label for="urut" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Urutkan</label>
                        <select id="urut" name="urut" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                            <option value="nama" <?= $urut === 'nama' ? 'selected' : '' ?>>Nama</option>
                            <option value="harga" <?= $urut === 'harga' ? 'selected' : '' ?>>Harga</option>
                            <option value="stok" <?= $urut === 'stok' ? 'selected' : '' ?>>Stok</option>
                            <option value="kesegaran" <?= $urut === 'kesegaran' ? 'selected' : '' ?>>Kesegaran</option>
                        </select>
                    </div>
                    <div>
                        <label for="arah" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Arah</label>
                        <select id="arah" name="arah" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                            <option value="asc" <?= $arah === 'asc' ? 'selected' : '' ?>>Naik</option>
                            <option value="desc" <?= $arah === 'desc' ? 'selected' : '' ?>>Turun</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Terapkan</button>
                        <?php if ($adaFilter): ?>
                            <a href="program4_manajemen_stok.php" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-500 transition hover:border-slate-400">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Produk</th>
                            <th class="px-6 py-4 font-semibold">Kesegaran</th>
                            <th class="px-6 py-4 font-semibold">Harga</th>
                            <th class="px-6 py-4 font-semibold">Stok</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (count($pager['data']) === 0): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                    Tidak ada produk yang cocok. Coba ubah kata kunci atau filter.
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($pager['data'] as $ikan): ?>
                            <?php $status = statusStok((int) ($ikan['stok'] ?? 0)); ?>
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800"><?= e($ikan['nama'] ?? '') ?></p>
                                    <p class="mt-0.5 text-xs text-slate-500"><?= e($ikan['asal'] ?? '-') ?> · ID <?= (int) ($ikan['id'] ?? 0) ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold <?= e(kelasKesegaran((int) ($ikan['kesegaran'] ?? 0))) ?>">
                                        <?= e(labelKesegaran((int) ($ikan['kesegaran'] ?? 0))) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600"><?= formatRupiah((int) ($ikan['harga'] ?? 0)) ?></td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-700"><?= number_format((int) ($ikan['stok'] ?? 0), 0, ',', '.') ?> kg</p>
                                    <p class="mt-0.5 text-xs font-medium <?= e($status['kelas']) ?>"><?= e($status['label']) ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="<?= e(urlDengan(['edit' => (int) ($ikan['id'] ?? 0), 'aksi' => null], 'program4_manajemen_stok.php')) ?>"
                                           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-cyan-500 hover:text-cyan-700">Ubah</a>
                                        <form method="post" action="program4_manajemen_stok.php" onsubmit="return confirm('Hapus produk ini dari daftar stok?');">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) ($ikan['id'] ?? 0) ?>">
                                            <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
                <p class="text-xs text-slate-500">
                    Menampilkan <?= (int) $pager['mulai'] ?>–<?= (int) $pager['selesai'] ?> dari <?= (int) $pager['total'] ?> produk
                </p>
                <?php if ($pager['total_halaman'] > 1): ?>
                    <div class="flex flex-wrap items-center gap-1">
                        <?php for ($i = 1; $i <= $pager['total_halaman']; $i++): ?>
                            <a href="<?= e(urlDengan(['hal' => $i], 'program4_manajemen_stok.php')) ?>"
                               class="rounded-lg px-3 py-1.5 text-xs font-semibold transition <?= $i === $pager['halaman'] ? 'bg-cyan-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <p class="mt-8 text-center text-xs text-slate-400">
        Keterangan: stok kritis adalah produk dengan stok 1–10 kg. Data contoh dapat diubah atau dihapus.
    </p>
</main>
<?php renderFooter('Program 4 · CRUD dengan penyimpanan JSON, validasi, dan pagination'); ?>
