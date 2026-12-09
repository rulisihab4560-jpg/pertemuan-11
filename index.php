<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/BukuRepository.php';

$pesan = '';
$error = '';

try {
    $database = new Database();
    $repo = new BukuRepository($database);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = (string) ($_POST['aksi'] ?? 'tambah');

        if ($aksi === 'tambah') {
            $judul = trim((string) ($_POST['judul'] ?? ''));
            $penulis = trim((string) ($_POST['penulis'] ?? ''));
            $tahun = (int) ($_POST['tahun'] ?? 0);

            if ($judul === '' || $penulis === '' || $tahun <= 0) {
                $error = 'Judul, penulis, dan tahun wajib diisi dengan benar.';
            } else {
                $repo->create($judul, $penulis, $tahun);
                $pesan = 'Data buku berhasil ditambahkan.';
            }
        } elseif ($aksi === 'hapus') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && $repo->delete($id)) {
                $pesan = 'Data buku berhasil dihapus.';
            }
        }
    }

    $daftarBuku = $repo->all();
} catch (Throwable $e) {
    $error = 'Kesalahan database: ' . $e->getMessage();
    $daftarBuku = [];
}

function e(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pertemuan 11 - CRUD Buku (PDO)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; max-width: 820px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .form-group { margin-bottom: 10px; }
        .msg { padding: 10px; background: #e6f7ed; border: 1px solid #2e7d32; margin-bottom: 12px; }
        .err { padding: 10px; background: #fdecea; border: 1px solid #c62828; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Manajemen Data Buku (PDO)</h1>

    <?php if ($pesan !== ''): ?>
        <div class="msg"><?= e($pesan) ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="err"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="aksi" value="tambah">
        <div class="form-group">
            <label>Judul Buku:</label><br>
            <input type="text" name="judul" required>
        </div>
        <div class="form-group">
            <label>Penulis:</label><br>
            <input type="text" name="penulis" required>
        </div>
        <div class="form-group">
            <label>Tahun Terbit:</label><br>
            <input type="number" name="tahun" min="1900" max="2099" required>
        </div>
        <button type="submit">Simpan Buku</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBuku as $buku): ?>
                <tr>
                    <td><?= e((string) $buku['id']) ?></td>
                    <td><?= e((string) $buku['judul']) ?></td>
                    <td><?= e((string) $buku['penulis']) ?></td>
                    <td><?= e((string) $buku['tahun']) ?></td>
                    <td>
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= e((string) $buku['id']) ?>">
                            <button type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
