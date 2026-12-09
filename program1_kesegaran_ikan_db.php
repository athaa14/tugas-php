<?php
// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ikan";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function statusKesegaran($nilai) {
    if ($nilai == 1) {
        return "Sangat Segar";
    } elseif ($nilai == 2) {
        return "Segar";
    } else {
        return "Perlu Segera Dijual";
    }
}

$filterKesegaran = isset($_GET["kesegaran"]) ? $_GET["kesegaran"] : "semua";
$kataKunci = isset($_GET["q"]) ? trim($_GET["q"]) : "";

// Ambil data dari database (dengan filter)
$sql = "SELECT id, nama, kesegaran, stok FROM ikan WHERE 1=1";
$params = [];
$types = "";

if ($filterKesegaran !== "semua" && in_array($filterKesegaran, ["1", "2", "3"], true)) {
    $sql .= " AND kesegaran = ?";
    $params[] = (int) $filterKesegaran;
    $types .= "i";
} else {
    $filterKesegaran = "semua";
}

if ($kataKunci !== "") {
    $sql .= " AND nama LIKE ?";
    $params[] = "%" . $kataKunci . "%";
    $types .= "s";
}

$sql .= " ORDER BY id ASC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$ikanTampil = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row["kesegaran"] = (int) $row["kesegaran"];
    $row["stok"] = (int) $row["stok"];
    $ikanTampil[] = $row;
}

// Data ringkasan (dari seluruh tabel)
$ringkasan = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah_produk, COALESCE(SUM(stok),0) AS total_stok, SUM(CASE WHEN stok > 0 THEN 1 ELSE 0 END) AS produk_tersedia FROM ikan");
$ringkasanData = mysqli_fetch_assoc($ringkasan);
$jumlahProduk = (int) $ringkasanData["jumlah_produk"];
$totalStok = (int) $ringkasanData["total_stok"];
$produkTersedia = (int) $ringkasanData["produk_tersedia"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kesegaran Ikan (DB) | LautKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">
        <div>
            <p class="text-xl font-bold tracking-tight text-slate-900">Laut<span class="text-cyan-700">Kita</span></p>
            <p class="text-xs text-slate-500">Hasil laut langsung dari nelayan</p>
        </div>
        <nav class="order-3 flex w-full flex-wrap gap-1 rounded-full bg-slate-100 p-1 sm:order-none sm:w-auto" aria-label="Navigasi halaman">
            <a href="program1_kesegaran_ikan_db.php" aria-current="page" class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-cyan-800 shadow-sm">Kesegaran Ikan</a>
            <a href="program2_kalkulator_pendapatan.php" class="rounded-full px-4 py-2 text-xs font-medium text-slate-500 transition hover:bg-white hover:text-slate-900">Pendapatan</a>
            <a href="program3_simulasi_transaksi.php" class="rounded-full px-4 py-2 text-xs font-medium text-slate-500 transition hover:bg-white hover:text-slate-900">Simulasi Transaksi</a>
        </nav>
        <span class="rounded-full bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-800">Program PHP 01 · MySQL</span>
    </div>
</header>
<main class="mx-auto max-w-6xl px-6 py-10">
    <div class="mb-8">
        <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-cyan-700">Informasi hasil tangkapan</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Data kesegaran ikan</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Data diambil langsung dari database MySQL (<span class="font-medium text-slate-700">db_ikan</span>).</p>
    </div>

    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Filter produk</h2>
                <p class="mt-1 text-sm text-slate-500">Cari nama produk atau pilih tingkat kesegaran.</p>
            </div>
            <?php if ($filterKesegaran !== "semua" || $kataKunci !== ""): ?>
                <a href="program1_kesegaran_ikan_db.php" class="text-sm font-medium text-slate-500 hover:text-cyan-700 hover:underline">Reset filter</a>
            <?php endif; ?>
        </div>
        <form method="get" action="program1_kesegaran_ikan_db.php" class="mt-4 grid gap-4 sm:grid-cols-[1fr_220px_auto]">
            <div>
                <label for="q" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Cari nama produk</label>
                <input type="text" id="q" name="q" value="<?= htmlspecialchars($kataKunci) ?>" placeholder="Contoh: Tuna"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
            </div>
            <div>
                <label for="kesegaran" class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Tingkat kesegaran</label>
                <select id="kesegaran" name="kesegaran" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                    <option value="semua" <?= $filterKesegaran === "semua" ? "selected" : "" ?>>Semua</option>
                    <option value="1" <?= $filterKesegaran === "1" ? "selected" : "" ?>>Sangat Segar</option>
                    <option value="2" <?= $filterKesegaran === "2" ? "selected" : "" ?>>Segar</option>
                    <option value="3" <?= $filterKesegaran === "3" ? "selected" : "" ?>>Perlu Segera Dijual</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-lg bg-cyan-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Terapkan</button>
            </div>
        </form>
    </section>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Jenis produk</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= $jumlahProduk ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Total stok</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= $totalStok ?> <span class="text-sm font-medium text-slate-500">kg</span></p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Produk tersedia</p>
            <p class="mt-2 text-2xl font-bold text-slate-900"><?= $produkTersedia ?> <span class="text-sm font-medium text-slate-500">produk</span></p>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-5">
            <div>
                <h2 class="font-semibold text-slate-900">Daftar hasil tangkapan</h2>
                <p class="mt-1 text-sm text-slate-500">Data diambil dari tabel <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">ikan</code>.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600"><?= count($ikanTampil) ?> ditampilkan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">ID</th>
                        <th class="px-6 py-4 font-semibold">Nama produk</th>
                        <th class="px-6 py-4 font-semibold">Kesegaran</th>
                        <th class="px-6 py-4 font-semibold">Stok</th>
                        <th class="px-6 py-4 font-semibold">Status stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (count($ikanTampil) === 0): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada produk yang cocok dengan filter.</td>
                    </tr>
                    <?php endif; ?>
                    <?php foreach ($ikanTampil as $ikan): ?>
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-6 py-4 text-slate-500"><?= $ikan["id"] ?></td>
                        <td class="px-6 py-4 font-medium text-slate-800"><?= htmlspecialchars($ikan["nama"]) ?></td>
                        <td class="px-6 py-4">
                            <?php $kesegaran = statusKesegaran($ikan["kesegaran"]); ?>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                <?= $ikan["kesegaran"] == 1 ? "bg-emerald-50 text-emerald-700" : ($ikan["kesegaran"] == 2 ? "bg-cyan-50 text-cyan-700" : "bg-amber-50 text-amber-700") ?>">
                                <?= $kesegaran ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600"><?= $ikan["stok"] ?> kg</td>
                        <td class="px-6 py-4">
                            <?php
                            if ($ikan["stok"] > 20) {
                                echo '<span class="font-medium text-emerald-700">Stok banyak</span>';
                            } elseif ($ikan["stok"] > 0) {
                                echo '<span class="font-medium text-amber-700">Stok terbatas</span>';
                            } else {
                                echo '<span class="font-medium text-rose-700">Stok habis</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 bg-slate-50 px-6 py-4 text-xs leading-5 text-slate-500">
            Keterangan: tingkat kesegaran 1 = sangat segar, 2 = segar, dan 3 = perlu segera dijual.
        </div>
    </section>
    <p class="mt-6 text-center text-xs text-slate-400">LautKita · Marketplace hasil laut Pangandaran</p>
</main>
</body>
</html>
<?php mysqli_close($koneksi); ?>
