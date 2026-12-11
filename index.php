<?php
session_start();
require 'koneksi.php';
$_SESSION['token'] = $_SESSION['token'] ?? bin2hex(random_bytes(16));

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Permintaan tidak valid.');
    $aksi = $_POST['aksi'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($aksi === 'hapus') {                       // DELETE
        $db->prepare('DELETE FROM buku WHERE id = ?')->execute([$id]);
        $pesan = 'Buku dihapus.';
    } else {
        $data = [
            trim($_POST['judul'] ?? ''),
            trim($_POST['penulis'] ?? ''),
            max(1, (int) ($_POST['edisi'] ?? 1)),
            max(0, (int) ($_POST['stok'] ?? 0)),
        ];
        if ($data[0] === '' || $data[1] === '') {
            $pesan = 'Judul dan penulis wajib diisi.';
        } elseif ($id > 0) {                       // UPDATE
            $data[] = $id;
            $db->prepare('UPDATE buku SET judul=?, penulis=?, edisi=?, stok=? WHERE id=?')->execute($data);
            $pesan = 'Perubahan disimpan.';
        } else {                                   // CREATE
            $db->prepare('INSERT INTO buku (judul, penulis, edisi, stok) VALUES (?,?,?,?)')->execute($data);
            $pesan = 'Buku ditambahkan.';
        }
    }
    $_SESSION['pesan'] = $pesan;
    header('Location: index.php');
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

// Data buku yang sedang diubah
$edit = null;
if (isset($_GET['edit'])) {
    $q = $db->prepare('SELECT * FROM buku WHERE id = ?');
    $q->execute([(int) $_GET['edit']]);
    $edit = $q->fetch() ?: null;
}

// READ + pencarian
$cari = trim($_GET['cari'] ?? '');
$q = $db->prepare('SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? ORDER BY judul');
$q->execute(["%$cari%", "%$cari%"]);
$daftar = $q->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perpustakaan - Data Buku</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Perpustakaan</h1><p>Pengelolaan data buku</p></header>
<main>
  <section class="panel">
    <h2><?= $edit ? 'Ubah buku' : 'Tambah buku' ?></h2>
    <form method="post">
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">
      <label>Judul buku <input name="judul" maxlength="150" required value="<?= e($edit['judul'] ?? '') ?>"></label>
      <label>Penulis <input name="penulis" maxlength="100" required value="<?= e($edit['penulis'] ?? '') ?>"></label>
      <label>Edisi <input name="edisi" type="number" min="1" required value="<?= e($edit['edisi'] ?? 1) ?>"></label>
      <label>Stok <input name="stok" type="number" min="0" required value="<?= e($edit['stok'] ?? 1) ?>"></label>
      <button><?= $edit ? 'Simpan perubahan' : 'Tambah buku' ?></button>
      <?php if ($edit): ?><a href="index.php">Batal</a><?php endif; ?>
    </form>
    <p role="status"><?= e($pesan) ?></p>
  </section>
  <section class="panel">
    <h2>Daftar buku</h2>
    <form method="get">
      <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari judul atau penulis, lalu tekan Enter">
    </form>
    <div class="gulir">
      <table>
        <tr><th>Judul</th><th>Penulis</th><th>Edisi</th><th>Stok</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $b): ?>
        <tr>
          <td><?= e($b['judul']) ?></td>
          <td><?= e($b['penulis']) ?></td>
          <td><?= e($b['edisi']) ?></td>
          <td><?= e($b['stok']) ?></td>
          <td class="aksi">
            <a href="?edit=<?= e($b['id']) ?>">Ubah</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Hapus buku ini?')">
              <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
              <input type="hidden" name="id" value="<?= e($b['id']) ?>">
              <button class="hapus" name="aksi" value="hapus">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><tr><td colspan="5">Tidak ada buku.</td></tr><?php endif; ?>
      </table>
    </div>
  </section>
</main>
<footer>Chelsea Wibisana Putri, NPM 5520125011</footer>
</body>
</html>
