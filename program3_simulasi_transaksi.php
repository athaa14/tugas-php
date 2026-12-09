<?php
// PROGRAM 3: Aritmatika, if-elseif-else, foreach, array,
// function berparameter, return value, parameter default,
// serta function yang memanggil function lain.
// Menggunakan GET (pilih pengiriman) dan POST (input jumlah pesanan).
require_once __DIR__ . '/inc/functions.php';
require_once __DIR__ . '/inc/layout.php';

$produkIkan = [
    ["nama" => "Ikan Tuna", "harga" => 45000, "stok" => 40],
    ["nama" => "Ikan Kakap", "harga" => 38000, "stok" => 25],
    ["nama" => "Udang Vaname", "harga" => 52000, "stok" => 30],
    ["nama" => "Cumi-cumi", "harga" => 40000, "stok" => 15]
];

// Parameter default digunakan jika jumlah tidak dikirimkan.
function hitungSubtotal($harga, $jumlah = 1) {
    return $harga * $jumlah;
}

function hitungDiskon($subtotal) {
    if ($subtotal >= 500000) {
        return $subtotal * 0.10;
    } elseif ($subtotal >= 250000) {
        return $subtotal * 0.05;
    } else {
        return 0;
    }
}

// Fungsi ini memanggil fungsi hitungSubtotal() dan hitungDiskon().
function hitungTotalPembelian($keranjang, $ongkir = 15000) {
    $subtotal = 0;

    foreach ($keranjang as $item) {
        $subtotal += hitungSubtotal($item["harga"], $item["jumlah"]);
    }

    $diskon = hitungDiskon($subtotal);
    $total = $subtotal - $diskon + $ongkir;

    return [
        "subtotal" => $subtotal,
        "diskon" => $diskon,
        "ongkir" => $ongkir,
        "total" => $total
    ];
}

// GET: menentukan opsi pengiriman lewat URL (?pengiriman=reguler|ekspres).
$pengiriman = isset($_GET["pengiriman"]) ? $_GET["pengiriman"] : "reguler";
if ($pengiriman === "ekspres") {
    $ongkirDipilih = 30000;
} else {
    $pengiriman = "reguler";
    $ongkirDipilih = 15000;
}

// Default jumlah pesanan (kg) untuk tiap produk.
$jumlahPesanan = [5, 0, 3, 2]; // Tuna, Kakap, Udang, Cumi
$pesanSukses = false;

// POST: ambil jumlah pesanan dari form.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $inputJumlah = isset($_POST["jumlah"]) && is_array($_POST["jumlah"]) ? $_POST["jumlah"] : [];
    $jumlahPesanan = [];
    foreach ($produkIkan as $index => $produk) {
        $nilai = isset($inputJumlah[$index]) ? (int) $inputJumlah[$index] : 0;
        if ($nilai < 0) { $nilai = 0; }
        if ($nilai > $produk["stok"]) { $nilai = $produk["stok"]; } // batasi ke stok
        $jumlahPesanan[$index] = $nilai;
    }
    $pesanSukses = true;
}

// GET: memuat kembali pesanan yang baru disimpan setelah redirect.
$kodePesanan = "";
if ($_SERVER["REQUEST_METHOD"] !== "POST" && isset($_GET["pesanan"])) {
    $pesananTersimpan = cariPesanan(muatPesanan(), (string) $_GET["pesanan"]);
    if ($pesananTersimpan !== null) {
        $kodePesanan = (string) $pesananTersimpan["kode"];
        foreach ($produkIkan as $index => $produk) {
            $jumlahPesanan[$index] = 0;
            foreach (($pesananTersimpan["items"] ?? []) as $item) {
                if ((string) ($item["nama"] ?? "") === $produk["nama"]) {
                    $jumlahPesanan[$index] = (int) ($item["jumlah"] ?? 0);
                }
            }
        }
        $pesanSukses = true;
    }
}

// Bangun keranjang dari produk yang jumlahnya > 0.
$keranjang = [];
foreach ($produkIkan as $index => $produk) {
    $jumlah = $jumlahPesanan[$index];
    if ($jumlah > 0) {
        $keranjang[] = [
            "nama" => $produk["nama"],
            "harga" => $produk["harga"],
            "jumlah" => $jumlah
        ];
    }
}

$hasil = hitungTotalPembelian($keranjang, $ongkirDipilih);

// POST: simpan pesanan ke riwayat, lalu redirect agar tidak dobel saat refresh.
if ($_SERVER["REQUEST_METHOD"] === "POST" && count($keranjang) > 0) {
    $kodeBaru = simpanPesanan($keranjang, $hasil, $pengiriman);
    if ($kodeBaru !== null) {
        redirect("program3_simulasi_transaksi.php?pengiriman=" . urlencode($pengiriman) . "&pesanan=" . urlencode($kodeBaru));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Transaksi | LautKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">
            <div>
                <p class="text-xl font-bold tracking-tight text-slate-900">Laut<span class="text-cyan-700">Kita</span></p>
                <p class="text-xs text-slate-500">Hasil laut langsung dari nelayan</p>
            </div>
            <?php renderNav('simulasi'); ?>
            <span class="rounded-full bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-800">Simulasi transaksi</span>
        </div>
    </header>

    <main class="mx-auto grid max-w-6xl gap-8 px-6 py-10 lg:grid-cols-[1.4fr_0.8fr]">
        <section>
            <div class="mb-7">
                <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-cyan-700">Keranjang pembeli</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Ringkasan pesanan</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">Isi jumlah pesanan dan pilih opsi pengiriman untuk menghitung total pembayaran.</p>
            </div>

            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-semibold text-slate-900">Pilih pengiriman</p>
                <p class="mt-1 text-xs text-slate-500">Pengiriman reguler atau ekspres.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="program3_simulasi_transaksi.php?pengiriman=reguler"
                       class="rounded-full px-4 py-2 text-xs font-semibold transition <?= $pengiriman === 'reguler' ? 'bg-cyan-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                        Reguler (Rp15.000)
                    </a>
                    <a href="program3_simulasi_transaksi.php?pengiriman=ekspres"
                       class="rounded-full px-4 py-2 text-xs font-semibold transition <?= $pengiriman === 'ekspres' ? 'bg-cyan-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                        Ekspres (Rp30.000)
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h2 class="font-semibold text-slate-900">Form pemesanan</h2>
                    <p class="mt-1 text-sm text-slate-500">Masukkan jumlah (kg) untuk tiap produk, lalu hitung total.</p>
                </div>
                <form method="post" action="program3_simulasi_transaksi.php?pengiriman=<?= htmlspecialchars($pengiriman) ?>">
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($produkIkan as $index => $produk): ?>
                            <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800"><?= htmlspecialchars($produk["nama"]) ?></p>
                                    <p class="mt-1 text-sm text-slate-500">Rp <?= number_format($produk["harga"], 0, ',', '.') ?>/kg · Stok <?= $produk["stok"] ?> kg</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <label for="jumlah_<?= $index ?>" class="text-xs text-slate-500">Jumlah (kg)</label>
                                    <input type="number" id="jumlah_<?= $index ?>" name="jumlah[<?= $index ?>]" min="0" max="<?= $produk["stok"] ?>"
                                        value="<?= (int) $jumlahPesanan[$index] ?>"
                                        class="w-24 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-center justify-end gap-4 border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <button type="submit" class="rounded-lg bg-cyan-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Hitung total</button>
                    </div>
                </form>
            </div>

            <?php if ($kodePesanan !== ""): ?>
                <div class="mt-4 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                    Pesanan <strong><?= e($kodePesanan) ?></strong> berhasil disimpan.
                    <a href="program5_riwayat_pesanan.php?baru=<?= urlencode($kodePesanan) ?>" class="font-semibold text-emerald-900 underline">Lihat riwayat →</a>
                </div>
            <?php elseif ($pesanSukses): ?>
                <div class="mt-4 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-800">Pesanan berhasil dihitung.</div>
            <?php endif; ?>

            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h2 class="font-semibold text-slate-900">Produk dalam keranjang</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    <?php if (count($keranjang) === 0): ?>
                        <div class="px-6 py-8 text-center text-sm text-slate-500">Belum ada produk dipilih. Isi jumlah di form lalu klik "Hitung total".</div>
                    <?php endif; ?>
                    <?php foreach ($keranjang as $item): ?>
                        <div class="flex items-center justify-between gap-4 px-6 py-5">
                            <div>
                                <p class="font-semibold text-slate-800"><?= htmlspecialchars($item["nama"]) ?></p>
                                <p class="mt-1 text-sm text-slate-500">
                                    <?= $item["jumlah"] ?> kg × Rp <?= number_format($item["harga"], 0, ',', '.') ?>
                                </p>
                            </div>
                            <p class="whitespace-nowrap font-semibold text-slate-900">
                                Rp <?= number_format(hitungSubtotal($item["harga"], $item["jumlah"]), 0, ',', '.') ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="bg-slate-50 px-6 py-4 text-xs leading-5 text-slate-500">
                    Harga dan jumlah pada halaman ini merupakan data simulasi untuk tugas PHP dasar.
                </div>
            </div>
        </section>

        <aside>
            <div class="sticky top-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Rincian pembayaran</h2>
                <div class="mt-6 space-y-4 text-sm">
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-medium">Rp <?= number_format($hasil["subtotal"], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Diskon</span>
                        <span class="font-medium text-emerald-700">− Rp <?= number_format($hasil["diskon"], 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500">Ongkos kirim <span class="text-xs text-slate-400">(<?= htmlspecialchars($pengiriman) ?>)</span></span>
                        <span class="font-medium">Rp <?= number_format($hasil["ongkir"], 0, ',', '.') ?></span>
                    </div>
                    <div class="border-t border-dashed border-slate-200 pt-4">
                        <div class="flex items-center justify-between gap-4">
                            <span class="font-semibold text-slate-900">Total pembayaran</span>
                            <span class="text-xl font-bold text-cyan-800">Rp <?= number_format($hasil["total"], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-xl bg-cyan-50 p-4">
                    <p class="text-sm font-semibold text-cyan-900">Informasi diskon</p>
                    <p class="mt-1 text-xs leading-5 text-cyan-800">Diskon 5% untuk subtotal minimal Rp250.000 dan 10% untuk subtotal minimal Rp500.000.</p>
                </div>

                <div class="mt-6 rounded-xl bg-slate-900 px-5 py-4 text-center text-sm font-semibold text-white">
                    Simulasi berhasil dihitung
                </div>
                <p class="mt-3 text-center text-xs text-slate-400">LautKita · Marketplace hasil laut Pangandaran</p>
                <p class="mt-2 text-center text-xs">
                    <a href="program2_kalkulator_pendapatan.php" class="font-semibold text-cyan-700 hover:underline">← Sebelumnya: Kalkulator pendapatan</a>
                    <span class="mx-2 text-slate-300">|</span>
                    <a href="program5_riwayat_pesanan.php" class="font-semibold text-cyan-700 hover:underline">Riwayat pesanan →</a>
                </p>
            </div>
        </aside>
    </main>
</body>
</html>
