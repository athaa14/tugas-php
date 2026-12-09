<?php
// =====================================================================
// inc/functions.php
// Kumpulan fungsi bantu (helper) untuk seluruh halaman LautKita.
// Berisi: format tampilan, session & flash message, keamanan CSRF,
// penyimpanan data JSON, validasi, pencarian, filter, sorting,
// paginasi, statistik, serta pengelolaan pesanan.
// =====================================================================

// ---------------------------------------------------------------------
// 1. KONFIGURASI & UTILITAS DASAR
// ---------------------------------------------------------------------

function folderData(): string
{
    return dirname(__DIR__) . '/data';
}

function pathData(string $nama): string
{
    return folderData() . '/' . $nama . '.json';
}

function pastikanFolderData(): bool
{
    $folder = folderData();
    if (is_dir($folder)) {
        return true;
    }
    return @mkdir($folder, 0775, true) || is_dir($folder);
}

// Escape output supaya aman dari XSS.
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka, bool $denganPrefix = true): string
{
    $teks = number_format((float) $angka, 0, ',', '.');
    return $denganPrefix ? 'Rp ' . $teks : $teks;
}

function formatTanggalIndonesia($waktu): string
{
    $ts = strtotime((string) $waktu);
    if ($ts === false) {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts)
        . ' · ' . date('H:i', $ts);
}

function redirect(string $tujuan): void
{
    if (!headers_sent()) {
        header('Location: ' . $tujuan);
        exit;
    }
    // Cadangan kalau header sudah terkirim.
    echo '<meta http-equiv="refresh" content="0;url=' . e($tujuan) . '">';
    echo '<script>window.location.href=' . json_encode($tujuan) . ';</script>';
    exit;
}

// Membuat URL halaman saat ini dengan parameter GET yang diubah.
function urlDengan(array $perubahan = [], string $file = ''): string
{
    $params = $_GET;
    foreach ($perubahan as $kunci => $nilai) {
        if ($nilai === null) {
            unset($params[$kunci]);
        } else {
            $params[$kunci] = $nilai;
        }
    }
    $params = array_filter($params, function ($nilai) {
        return $nilai !== '' && $nilai !== null;
    });
    if ($file === '') {
        $file = basename((string) ($_SERVER['PHP_SELF'] ?? 'index.php'));
    }
    $query = http_build_query($params);
    return $file . ($query !== '' ? '?' . $query : '');
}

// ---------------------------------------------------------------------
// 2. SESSION, FLASH MESSAGE, DAN CSRF
// ---------------------------------------------------------------------

function mulaiSession(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
}

function setFlash(string $tipe, string $pesan): void
{
    mulaiSession();
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambilFlash(): ?array
{
    mulaiSession();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function csrfToken(): string
{
    mulaiSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function csrfValid(?string $token): bool
{
    mulaiSession();
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// ---------------------------------------------------------------------
// 3. PENYIMPANAN DATA (JSON)
// ---------------------------------------------------------------------

function bacaJson(string $nama, array $default = []): array
{
    $file = pathData($nama);
    if (!is_file($file)) {
        return $default;
    }
    $isi = @file_get_contents($file);
    if ($isi === false || trim($isi) === '') {
        return $default;
    }
    $data = json_decode($isi, true);
    return is_array($data) ? $data : $default;
}

function tulisJson(string $nama, array $data): bool
{
    if (!pastikanFolderData()) {
        return false;
    }
    $json = json_encode(
        array_values($data),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    if ($json === false) {
        return false;
    }
    return @file_put_contents(pathData($nama), $json . PHP_EOL, LOCK_EX) !== false;
}

// ---------------------------------------------------------------------
// 4. DATA IKAN & OPERASI CRUD
// ---------------------------------------------------------------------

function dataIkanAwal(): array
{
    return [
        ['id' => 1, 'nama' => 'Ikan Tuna',    'asal' => 'Pangandaran', 'kesegaran' => 1, 'stok' => 35, 'harga' => 45000],
        ['id' => 2, 'nama' => 'Ikan Kakap',   'asal' => 'Cilacap',     'kesegaran' => 2, 'stok' => 0,  'harga' => 38000],
        ['id' => 3, 'nama' => 'Udang Vaname', 'asal' => 'Pangandaran', 'kesegaran' => 3, 'stok' => 12, 'harga' => 52000],
        ['id' => 4, 'nama' => 'Ikan Tongkol', 'asal' => 'Pangandaran', 'kesegaran' => 1, 'stok' => 8,  'harga' => 25000],
        ['id' => 5, 'nama' => 'Cumi-cumi',    'asal' => 'Ciamis',      'kesegaran' => 2, 'stok' => 18, 'harga' => 40000],
        ['id' => 6, 'nama' => 'Ikan Kerapu',  'asal' => 'Pangandaran', 'kesegaran' => 1, 'stok' => 6,  'harga' => 65000],
        ['id' => 7, 'nama' => 'Ikan Bandeng', 'asal' => 'Cilacap',     'kesegaran' => 3, 'stok' => 24, 'harga' => 22000],
    ];
}

function muatIkan(): array
{
    $file = pathData('ikan');
    if (!is_file($file)) {
        $awal = dataIkanAwal();
        tulisJson('ikan', $awal);
        return $awal;
    }
    $data = bacaJson('ikan', []);
    return is_array($data) ? $data : [];
}

function simpanIkan(array $daftar): bool
{
    return tulisJson('ikan', $daftar);
}

function idBerikutnya(array $daftar): int
{
    $maks = 0;
    foreach ($daftar as $item) {
        $id = (int) ($item['id'] ?? 0);
        if ($id > $maks) {
            $maks = $id;
        }
    }
    return $maks + 1;
}

function formIkanKosong(): array
{
    return [
        'id' => 0,
        'nama' => '',
        'asal' => '',
        'kesegaran' => 1,
        'stok' => '',
        'harga' => '',
    ];
}

function normalisasiIkan(array $input, int $id): array
{
    return [
        'id' => $id,
        'nama' => trim((string) ($input['nama'] ?? '')),
        'asal' => trim((string) ($input['asal'] ?? '')),
        'kesegaran' => (int) ($input['kesegaran'] ?? 1),
        'stok' => (int) ($input['stok'] ?? 0),
        'harga' => (int) ($input['harga'] ?? 0),
    ];
}

// Mengembalikan daftar pesan error per field. Kosong berarti valid.
function validasiIkan(array $input): array
{
    $errors = [];

    $nama = trim((string) ($input['nama'] ?? ''));
    if ($nama === '') {
        $errors['nama'] = 'Nama produk wajib diisi.';
    } elseif (strlen($nama) < 2) {
        $errors['nama'] = 'Nama produk minimal 2 karakter.';
    } elseif (strlen($nama) > 60) {
        $errors['nama'] = 'Nama produk maksimal 60 karakter.';
    }

    $kesegaran = (int) ($input['kesegaran'] ?? 0);
    if (!in_array($kesegaran, [1, 2, 3], true)) {
        $errors['kesegaran'] = 'Pilih tingkat kesegaran yang tersedia.';
    }

    $stok = trim((string) ($input['stok'] ?? ''));
    if ($stok === '') {
        $errors['stok'] = 'Stok wajib diisi.';
    } elseif (!ctype_digit($stok)) {
        $errors['stok'] = 'Stok harus berupa angka bulat 0 atau lebih.';
    } elseif ((int) $stok > 100000) {
        $errors['stok'] = 'Stok maksimal 100.000 kg.';
    }

    $harga = trim((string) ($input['harga'] ?? ''));
    if ($harga === '') {
        $errors['harga'] = 'Harga wajib diisi.';
    } elseif (!ctype_digit($harga)) {
        $errors['harga'] = 'Harga harus berupa angka bulat.';
    } elseif ((int) $harga <= 0) {
        $errors['harga'] = 'Harga harus lebih dari 0.';
    } elseif ((int) $harga > 10000000) {
        $errors['harga'] = 'Harga maksimal Rp 10.000.000 per kg.';
    }

    $asal = trim((string) ($input['asal'] ?? ''));
    if (strlen($asal) > 50) {
        $errors['asal'] = 'Asal produk maksimal 50 karakter.';
    }

    return $errors;
}

function cariIkanById(array $daftar, int $id): ?array
{
    foreach ($daftar as $ikan) {
        if ((int) ($ikan['id'] ?? 0) === $id) {
            return $ikan;
        }
    }
    return null;
}

function tambahIkan(array $input): ?int
{
    $daftar = muatIkan();
    $id = idBerikutnya($daftar);
    $daftar[] = normalisasiIkan($input, $id);
    return simpanIkan($daftar) ? $id : null;
}

function ubahIkan(int $id, array $input): bool
{
    $daftar = muatIkan();
    foreach ($daftar as $index => $ikan) {
        if ((int) ($ikan['id'] ?? 0) === $id) {
            $daftar[$index] = normalisasiIkan($input, $id);
            return simpanIkan($daftar);
        }
    }
    return false;
}

function hapusIkan(int $id): bool
{
    $daftar = muatIkan();
    $hasil = [];
    $ditemukan = false;
    foreach ($daftar as $ikan) {
        if ((int) ($ikan['id'] ?? 0) === $id) {
            $ditemukan = true;
            continue;
        }
        $hasil[] = $ikan;
    }
    if (!$ditemukan) {
        return false;
    }
    return simpanIkan($hasil);
}

// ---------------------------------------------------------------------
// 5. PENCARIAN, FILTER, SORTING, PAGINASI, STATISTIK
// ---------------------------------------------------------------------

function cariIkan(array $daftar, string $kataKunci): array
{
    $kataKunci = trim($kataKunci);
    if ($kataKunci === '') {
        return $daftar;
    }
    $kunci = strtolower($kataKunci);
    $hasil = [];
    foreach ($daftar as $ikan) {
        $nama = strtolower((string) ($ikan['nama'] ?? ''));
        $asal = strtolower((string) ($ikan['asal'] ?? ''));
        if (strpos($nama, $kunci) !== false || strpos($asal, $kunci) !== false) {
            $hasil[] = $ikan;
        }
    }
    return $hasil;
}

function filterKesegaran(array $daftar, string $filter): array
{
    if ($filter === 'semua' || $filter === '') {
        return $daftar;
    }
    $hasil = [];
    foreach ($daftar as $ikan) {
        if ((string) ($ikan['kesegaran'] ?? '') === $filter) {
            $hasil[] = $ikan;
        }
    }
    return $hasil;
}

function urutkanIkan(array $daftar, string $kolom, string $arah): array
{
    $kolomValid = ['nama', 'harga', 'stok', 'kesegaran'];
    if (!in_array($kolom, $kolomValid, true)) {
        $kolom = 'nama';
    }
    $arah = strtolower($arah) === 'desc' ? -1 : 1;

    usort($daftar, function (array $a, array $b) use ($kolom, $arah): int {
        if ($kolom === 'nama') {
            $banding = strcasecmp((string) ($a['nama'] ?? ''), (string) ($b['nama'] ?? ''));
        } else {
            $banding = (int) ($a[$kolom] ?? 0) <=> (int) ($b[$kolom] ?? 0);
        }
        if ($banding === 0) {
            return (int) ($a['id'] ?? 0) <=> (int) ($b['id'] ?? 0);
        }
        return $arah * $banding;
    });

    return $daftar;
}

function paginasi(array $data, int $halaman, int $perHalaman = 5): array
{
    $perHalaman = max(1, $perHalaman);
    $total = count($data);
    $totalHalaman = max(1, (int) ceil($total / $perHalaman));
    $halaman = min(max(1, $halaman), $totalHalaman);
    $offset = ($halaman - 1) * $perHalaman;

    return [
        'data' => array_slice($data, $offset, $perHalaman),
        'halaman' => $halaman,
        'total_halaman' => $totalHalaman,
        'total' => $total,
        'per_halaman' => $perHalaman,
        'mulai' => $total > 0 ? $offset + 1 : 0,
        'selesai' => min($total, $offset + $perHalaman),
        'offset' => $offset,
    ];
}

function labelKesegaran(int $nilai): string
{
    if ($nilai === 1) {
        return 'Sangat Segar';
    }
    if ($nilai === 2) {
        return 'Segar';
    }
    return 'Perlu Segera Dijual';
}

function kelasKesegaran(int $nilai): string
{
    if ($nilai === 1) {
        return 'bg-emerald-50 text-emerald-700';
    }
    if ($nilai === 2) {
        return 'bg-cyan-50 text-cyan-700';
    }
    return 'bg-amber-50 text-amber-700';
}

function statusStok(int $stok): array
{
    if ($stok > 20) {
        return ['label' => 'Stok banyak', 'kelas' => 'text-emerald-700', 'badge' => 'bg-emerald-50 text-emerald-700'];
    }
    if ($stok > 0) {
        return ['label' => 'Stok terbatas', 'kelas' => 'text-amber-700', 'badge' => 'bg-amber-50 text-amber-700'];
    }
    return ['label' => 'Stok habis', 'kelas' => 'text-rose-700', 'badge' => 'bg-rose-50 text-rose-700'];
}

function statistikIkan(array $daftar): array
{
    $jenis = count($daftar);
    $totalStok = 0;
    $nilaiPersediaan = 0;
    $stokKritis = 0;
    $stokHabis = 0;
    $sangatSegar = 0;

    foreach ($daftar as $ikan) {
        $stok = (int) ($ikan['stok'] ?? 0);
        $harga = (int) ($ikan['harga'] ?? 0);
        $totalStok += $stok;
        $nilaiPersediaan += $stok * $harga;

        if ($stok === 0) {
            $stokHabis++;
        } elseif ($stok <= 10) {
            $stokKritis++;
        }
        if ((int) ($ikan['kesegaran'] ?? 0) === 1) {
            $sangatSegar++;
        }
    }

    return [
        'jenis' => $jenis,
        'total_stok' => $totalStok,
        'nilai' => $nilaiPersediaan,
        'kritis' => $stokKritis,
        'habis' => $stokHabis,
        'sangat_segar' => $sangatSegar,
        'rata_stok' => $jenis > 0 ? (int) round($totalStok / $jenis) : 0,
    ];
}

// ---------------------------------------------------------------------
// 6. PESANAN (RIWAYAT TRANSAKSI)
// ---------------------------------------------------------------------

function muatPesanan(): array
{
    $data = bacaJson('pesanan', []);
    return is_array($data) ? $data : [];
}

function simpanDaftarPesanan(array $daftar): bool
{
    return tulisJson('pesanan', $daftar);
}

function kodePesananBaru(array $daftar): string
{
    $prefix = 'LK-' . date('Ymd') . '-';
    $urutan = 1;
    foreach ($daftar as $pesanan) {
        $kode = (string) ($pesanan['kode'] ?? '');
        if (strpos($kode, $prefix) === 0) {
            $nomor = (int) substr($kode, strlen($prefix));
            if ($nomor >= $urutan) {
                $urutan = $nomor + 1;
            }
        }
    }
    return $prefix . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
}

function simpanPesanan(array $keranjang, array $hasil, string $pengiriman): ?string
{
    if (count($keranjang) === 0) {
        return null;
    }

    $daftar = muatPesanan();
    $kode = kodePesananBaru($daftar);

    $items = [];
    foreach ($keranjang as $item) {
        $harga = (int) ($item['harga'] ?? 0);
        $jumlah = (int) ($item['jumlah'] ?? 0);
        $items[] = [
            'nama' => (string) ($item['nama'] ?? ''),
            'harga' => $harga,
            'jumlah' => $jumlah,
            'subtotal' => $harga * $jumlah,
        ];
    }

    $daftar[] = [
        'kode' => $kode,
        'waktu' => date('Y-m-d H:i:s'),
        'pengiriman' => $pengiriman,
        'subtotal' => (int) ($hasil['subtotal'] ?? 0),
        'diskon' => (int) ($hasil['diskon'] ?? 0),
        'ongkir' => (int) ($hasil['ongkir'] ?? 0),
        'total' => (int) ($hasil['total'] ?? 0),
        'items' => $items,
    ];

    // Batasi riwayat supaya file tidak membengkak.
    if (count($daftar) > 100) {
        $daftar = array_slice($daftar, -100);
    }

    return simpanDaftarPesanan($daftar) ? $kode : null;
}

function cariPesanan(array $daftar, string $kode): ?array
{
    foreach ($daftar as $pesanan) {
        if ((string) ($pesanan['kode'] ?? '') === $kode) {
            return $pesanan;
        }
    }
    return null;
}

function hapusPesanan(string $kode): bool
{
    $daftar = muatPesanan();
    $hasil = [];
    $ditemukan = false;
    foreach ($daftar as $pesanan) {
        if ((string) ($pesanan['kode'] ?? '') === $kode) {
            $ditemukan = true;
            continue;
        }
        $hasil[] = $pesanan;
    }
    if (!$ditemukan) {
        return false;
    }
    return simpanDaftarPesanan($hasil);
}

function kosongkanPesanan(): bool
{
    return simpanDaftarPesanan([]);
}

function filterRiwayat(array $daftar, string $kataKunci, string $dari, string $sampai): array
{
    $kunci = strtolower(trim($kataKunci));
    $hasil = [];

    foreach ($daftar as $pesanan) {
        $tanggal = substr((string) ($pesanan['waktu'] ?? ''), 0, 10);

        if ($dari !== '' && $tanggal < $dari) {
            continue;
        }
        if ($sampai !== '' && $tanggal > $sampai) {
            continue;
        }

        if ($kunci !== '') {
            $cocok = strpos(strtolower((string) ($pesanan['kode'] ?? '')), $kunci) !== false;
            if (!$cocok) {
                foreach (($pesanan['items'] ?? []) as $item) {
                    if (strpos(strtolower((string) ($item['nama'] ?? '')), $kunci) !== false) {
                        $cocok = true;
                        break;
                    }
                }
            }
            if (!$cocok) {
                continue;
            }
        }

        $hasil[] = $pesanan;
    }

    return $hasil;
}

function statistikPesanan(array $daftar): array
{
    $jumlahPesanan = count($daftar);
    $omzet = 0;
    $totalItem = 0;

    foreach ($daftar as $pesanan) {
        $omzet += (int) ($pesanan['total'] ?? 0);
        foreach (($pesanan['items'] ?? []) as $item) {
            $totalItem += (int) ($item['jumlah'] ?? 0);
        }
    }

    return [
        'jumlah' => $jumlahPesanan,
        'omzet' => $omzet,
        'item' => $totalItem,
        'rata' => $jumlahPesanan > 0 ? (int) round($omzet / $jumlahPesanan) : 0,
    ];
}

// ---------------------------------------------------------------------
// 7. EKSPOR CSV
// ---------------------------------------------------------------------

function kirimCsv(string $namaFile, array $header, array $baris): void
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $namaFile . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    if ($output === false) {
        return;
    }
    fputcsv($output, $header, ',', '"', '\\');
    foreach ($baris as $satuBaris) {
        fputcsv($output, $satuBaris, ',', '"', '\\');
    }
    fclose($output);
}
