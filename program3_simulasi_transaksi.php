<?php
// PROGRAM 3: Aritmatika, if-elseif-else, foreach, array,
// function berparameter, return value, parameter default,
// serta function yang memanggil function lain.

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

$keranjang = [
    ["nama" => "Ikan Tuna", "harga" => 45000, "jumlah" => 5],
    ["nama" => "Udang Vaname", "harga" => 52000, "jumlah" => 3],
    ["nama" => "Cumi-cumi", "harga" => 40000, "jumlah" => 2]
];

$hasil = hitungTotalPembelian($keranjang); // ongkir memakai nilai default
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
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <div>
                <p class="text-xl font-bold tracking-tight text-slate-900">Laut<span class="text-cyan-700">Kita</span></p>
                <p class="text-xs text-slate-500">Hasil laut langsung dari nelayan</p>
            </div>
            <span class="rounded-full bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-800">Simulasi transaksi</span>
        </div>
    </header>

    <main class="mx-auto grid max-w-6xl gap-8 px-6 py-10 lg:grid-cols-[1.4fr_0.8fr]">
        <section>
            <div class="mb-7">
                <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-cyan-700">Keranjang pembeli</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Ringkasan pesanan</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">Contoh perhitungan pembelian hasil tangkapan nelayan Pangandaran menggunakan data produk sederhana.</p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h2 class="font-semibold text-slate-900">Produk yang dipilih</h2>
                </div>
                <div class="divide-y divide-slate-100">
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

            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="font-semibold text-slate-900">Daftar produk tersedia</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($produkIkan as $produk): ?>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="font-medium text-slate-800"><?= htmlspecialchars($produk["nama"]) ?></p>
                            <p class="mt-1 text-sm text-cyan-800">Rp <?= number_format($produk["harga"], 0, ',', '.') ?>/kg</p>
                            <p class="mt-1 text-xs text-slate-500">Stok: <?= $produk["stok"] ?> kg</p>
                        </div>
                    <?php endforeach; ?>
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
                        <span class="text-slate-500">Ongkos kirim</span>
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
            </div>
        </aside>
    </main>
</body>
</html>
