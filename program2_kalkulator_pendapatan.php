<?php
// PROGRAM 2: Operator aritmatika, If-Else If-Else,
// fungsi tanpa parameter dan tanpa return value.
// Form input menggunakan method POST.

function hitungPendapatanNelayan() {
    // Ambil data dari form POST (jika ada), jika tidak pakai nilai default.
    $beratIkan = isset($_POST["berat"]) ? (float) $_POST["berat"] : 45;
    $hargaPerKg = isset($_POST["harga"]) ? (float) $_POST["harga"] : 32000;
    $biayaOperasional = isset($_POST["biaya"]) ? (float) $_POST["biaya"] : 350000;

    // Validasi sederhana input POST.
    if ($_SERVER["REQUEST_METHOD"] === "POST" && ($beratIkan <= 0 || $hargaPerKg <= 0 || $biayaOperasional < 0)) {
        echo '<div class="mt-6 rounded-xl bg-rose-50 p-4 text-sm font-medium text-rose-700">Input tidak valid. Pastikan berat dan harga lebih dari 0, serta biaya tidak bernilai negatif.</div>';
        return;
    }

    $pendapatanKotor = $beratIkan * $hargaPerKg;
    $pendapatanBersih = $pendapatanKotor - $biayaOperasional;

    echo '<div class="mt-6 grid gap-4 sm:grid-cols-2">';
    echo '<div class="rounded-xl bg-slate-50 p-4"><p class="text-sm text-slate-500">Berat tangkapan</p><p class="mt-1 text-xl font-bold text-slate-900">' . $beratIkan . ' kg</p></div>';
    echo '<div class="rounded-xl bg-slate-50 p-4"><p class="text-sm text-slate-500">Harga jual per kg</p><p class="mt-1 text-xl font-bold text-slate-900">Rp ' . number_format($hargaPerKg, 0, ',', '.') . '</p></div>';
    echo '</div>';

    echo '<div class="mt-6 space-y-4">';
    echo '<div class="flex justify-between gap-4 border-b border-slate-100 pb-4 text-sm"><span class="text-slate-500">Pendapatan kotor</span><span class="font-semibold text-slate-800">Rp ' . number_format($pendapatanKotor, 0, ',', '.') . '</span></div>';
    echo '<div class="flex justify-between gap-4 border-b border-slate-100 pb-4 text-sm"><span class="text-slate-500">Biaya operasional</span><span class="font-semibold text-slate-800">Rp ' . number_format($biayaOperasional, 0, ',', '.') . '</span></div>';
    echo '<div class="flex justify-between gap-4 text-sm"><span class="font-semibold text-slate-900">Pendapatan bersih</span><span class="text-lg font-bold text-cyan-800">Rp ' . number_format($pendapatanBersih, 0, ',', '.') . '</span></div>';
    echo '</div>';

    if ($pendapatanBersih >= 1000000) {
        echo '<div class="mt-6 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-800">Pendapatan hari ini sangat baik.</div>';
    } elseif ($pendapatanBersih >= 500000) {
        echo '<div class="mt-6 rounded-xl bg-cyan-50 p-4 text-sm font-medium text-cyan-800">Pendapatan hari ini cukup baik.</div>';
    } else {
        echo '<div class="mt-6 rounded-xl bg-amber-50 p-4 text-sm font-medium text-amber-800">Pendapatan hari ini masih rendah.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Pendapatan | LautKita</title>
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
            <a href="program1_kesegaran_ikan.php" class="rounded-full px-4 py-2 text-xs font-medium text-slate-500 transition hover:bg-white hover:text-slate-900">Kesegaran Ikan</a>
            <a href="program2_kalkulator_pendapatan.php" aria-current="page" class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-cyan-800 shadow-sm">Pendapatan</a>
            <a href="program3_simulasi_transaksi.php" class="rounded-full px-4 py-2 text-xs font-medium text-slate-500 transition hover:bg-white hover:text-slate-900">Simulasi Transaksi</a>
        </nav>
        <span class="rounded-full bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-800">Program PHP 02</span>
    </div>
</header>
<main class="mx-auto max-w-5xl px-6 py-10">
    <div class="mb-8">
        <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-cyan-700">Catatan hasil melaut</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Kalkulator pendapatan nelayan</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Hitung perkiraan pendapatan dari hasil penjualan tangkapan setelah dikurangi biaya operasional.</p>
    </div>
    <div class="grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
        <section class="rounded-2xl bg-slate-900 p-6 text-white">
            <p class="text-sm font-medium text-cyan-200">Simulasi hari ini</p>
            <h2 class="mt-3 text-2xl font-bold leading-snug">Hasil tangkapan dan biaya melaut</h2>
            <p class="mt-3 text-sm leading-6 text-slate-300">Masukkan data tangkapan, lalu klik hitung untuk melihat hasilnya.</p>
            <form method="post" action="program2_kalkulator_pendapatan.php" class="mt-6 space-y-4">
                <div>
                    <label for="berat" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-300">Berat tangkapan (kg)</label>
                    <input type="number" id="berat" name="berat" min="1" step="0.1" required
                        value="<?= htmlspecialchars((string) (isset($_POST['berat']) ? $_POST['berat'] : 45)) ?>"
                        class="w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-sm text-white placeholder-slate-400 outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                </div>
                <div>
                    <label for="harga" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-300">Harga jual per kg (Rp)</label>
                    <input type="number" id="harga" name="harga" min="1" step="500" required
                        value="<?= htmlspecialchars((string) (isset($_POST['harga']) ? $_POST['harga'] : 32000)) ?>"
                        class="w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-sm text-white placeholder-slate-400 outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                </div>
                <div>
                    <label for="biaya" class="mb-1 block text-xs font-medium uppercase tracking-wider text-slate-300">Biaya operasional (Rp)</label>
                    <input type="number" id="biaya" name="biaya" min="0" step="1000" required
                        value="<?= htmlspecialchars((string) (isset($_POST['biaya']) ? $_POST['biaya'] : 350000)) ?>"
                        class="w-full rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-sm text-white placeholder-slate-400 outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                </div>
                <button type="submit" class="w-full rounded-lg bg-cyan-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-400">Hitung pendapatan</button>
            </form>

            <div class="mt-6 border-t border-white/15 pt-5">
                <p class="text-xs uppercase tracking-wider text-slate-400">Rumus yang digunakan</p>
                <p class="mt-2 text-sm font-medium text-white">Pendapatan bersih = (berat × harga) − biaya</p>
            </div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-cyan-700">Hasil perhitungan</p>
                <h2 class="mt-2 text-xl font-bold text-slate-900">Ringkasan pendapatan</h2>
            </div>
            <?php hitungPendapatanNelayan(); ?>
        </section>
    </div>
    <p class="mt-6 text-center text-xs text-slate-400">LautKita · Marketplace hasil laut Pangandaran</p>
    <p class="mt-2 text-center text-xs text-slate-500">
        <a href="program1_kesegaran_ikan.php" class="font-semibold text-cyan-700 hover:underline">← Sebelumnya: Data kesegaran ikan</a>
        <span class="mx-3 text-slate-300">|</span>
        <a href="program3_simulasi_transaksi.php" class="font-semibold text-cyan-700 hover:underline">Berikutnya: Simulasi transaksi →</a>
    </p>
</main>
</body>
</html>
