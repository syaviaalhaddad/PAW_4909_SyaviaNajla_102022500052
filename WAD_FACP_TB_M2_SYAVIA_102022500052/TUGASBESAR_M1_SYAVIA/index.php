<?php
require_once 'koneksi.php';

$search  = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;

// 1. PROSES SIMPAN & UPDATE SEKALIGUS (TANPA POP-UP)
if (isset($_POST['simpan'])) {
    $id    = (int)$_POST['id'];
    $kode  = mysqli_real_escape_string($koneksi, $_POST['kode_member']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $hp    = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $lvl   = (int)$_POST['id_level'];
    $stat  = mysqli_real_escape_string($koneksi, $_POST['status']);

    if ($id > 0) {
        mysqli_query($koneksi, "UPDATE tb_pelanggan SET nama_lengkap='$nama', email='$email', no_telepon='$hp', id_level=$lvl, status='$stat' WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_pelanggan (kode_member, nama_lengkap, email, no_telepon, id_level, status, alamat, total_transaksi) VALUES ('$kode', '$nama', '$email', '$hp', $lvl, '$stat', '', 0)");
    }
    header("Location: index.php?pesan=sukses");
    exit();
}

// 2. PROSES HAPUS (LANGSUNG DI SINI, TIDAK PERLU FILE hapus.php LAGI)
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tb_pelanggan WHERE id = $id_hapus");
    header("Location: index.php?pesan=sukses");
    exit();
}

// 3. KODE MEMBER SIMPEL & AMBIL DATA FORM EDIT
$edit_data = ['id' => 0, 'kode_member' => '', 'nama_lengkap' => '', 'email' => '', 'no_telepon' => '', 'id_level' => 1, 'status' => 'Aktif'];
if ($edit_id > 0) {
    $res = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan WHERE id = $edit_id");
    if ($row = mysqli_fetch_assoc($res)) $edit_data = $row;
} else {
    $total = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM tb_pelanggan"));
    $edit_data['kode_member'] = "M-" . ($total + 1);
}

$where = $search ? "WHERE (p.nama_lengkap LIKE '%$search%' OR p.kode_member LIKE '%$search%' OR p.email LIKE '%$search%')" : "";
$pelanggan = mysqli_query($koneksi, "SELECT p.*, l.nama_level FROM tb_pelanggan p JOIN tb_level_member l ON p.id_level = l.id_level $where ORDER BY p.id DESC");
$levels = mysqli_fetch_all(mysqli_query($koneksi, "SELECT * FROM tb_level_member ORDER BY id_level ASC"), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Membership Venue Olahraga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-white" href="index.php">Membership Venue Olahraga</a>
        </div>
    </nav>

    <div class="container my-4">
        <!-- NOTIFIKASI SUKSES DENGAN TOMBOL X BERSIH -->
        <?php if (isset($_GET['pesan'])): ?>
            <div class="alert alert-success py-2 d-flex justify-content-between align-items-center">
                <span>Data pelanggan berhasil diproses!</span>
                <a href="index.php" class="btn-close"></a>
            </div>
        <?php endif; ?>

        <!-- FORM SERBAGUNA: TAMBAH & EDIT (TANPA POP-UP) -->
        <div class="card shadow-sm border-0 mb-4 <?= ($edit_id > 0) ? 'border-warning border-2' : ''; ?>">
            <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                <strong class="<?= ($edit_id > 0) ? 'text-warning' : 'text-primary'; ?>">
                    <?= ($edit_id > 0) ? '✏️ Edit Data Member' : '+ Tambah Member Baru'; ?>
                </strong>
                <?php if ($edit_id > 0): ?><a href="index.php" class="btn btn-sm btn-link text-decoration-none">Batal Edit</a><?php endif; ?>
            </div>
            <div class="card-body p-3">
                <form method="POST" action="index.php">
                    <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
                    <input type="hidden" name="kode_member" value="<?= $edit_data['kode_member']; ?>">
                    <div class="row g-2">
                        <div class="col-md-2">
                            <label class="form-label small mb-1">Kode Member</label>
                            <input type="text" class="form-control form-control-sm font-monospace bg-light" value="<?= $edit_data['kode_member']; ?>" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control form-control-sm" value="<?= htmlspecialchars($edit_data['nama_lengkap']); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" value="<?= htmlspecialchars($edit_data['email']); ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small mb-1">No Telepon</label>
                            <input type="text" name="no_telepon" class="form-control form-control-sm" value="<?= htmlspecialchars($edit_data['no_telepon']); ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small mb-1">Level Member</label>
                            <select name="id_level" class="form-select form-select-sm">
                                <?php foreach ($levels as $lvl): ?>
                                    <option value="<?= $lvl['id_level']; ?>" <?= ($edit_data['id_level'] == $lvl['id_level']) ? 'selected' : ''; ?>><?= $lvl['nama_level']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <input type="hidden" name="status" value="<?= $edit_data['status']; ?>">
                        <button type="submit" name="simpan" class="btn btn-sm <?= ($edit_id > 0) ? 'btn-warning' : 'btn-success'; ?> px-4">
                            <?= ($edit_id > 0) ? 'Simpan Perubahan' : '+ Tambah Pelanggan'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DATA PELANGGAN -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Data Pelanggan</h5>
                <form method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari..." value="<?= htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Kode</th>
                            <th>Nama Lengkap</th>
                            <th>Kontak</th>
                            <th>Level Member</th>
                            <th>Status</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($pelanggan)): ?>
                            <tr class="<?= ($edit_id == $row['id']) ? 'table-warning' : ''; ?>">
                                <td class="text-center"><?= $no++; ?></td>
                                <td><span class="badge bg-light text-dark border font-monospace"><?= $row['kode_member']; ?></span></td>
                                <td><strong><?= htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                                <td><div><?= htmlspecialchars($row['email']); ?></div><div class="small text-muted"><?= htmlspecialchars($row['no_telepon']); ?></div></td>
                                <td><span class="badge badge-<?= strtolower($row['nama_level']); ?> px-3 py-2"><?= $row['nama_level']; ?></span></td>
                                <td><span class="badge bg-<?= ($row['status'] == 'Aktif') ? 'success' : 'danger'; ?>-subtle text-<?= ($row['status'] == 'Aktif') ? 'success' : 'danger'; ?> border"><?= $row['status']; ?></span></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="index.php?edit_id=<?= $row['id']; ?>" class="btn btn-outline-warning">Edit</a>
                                        <!-- LINK HAPUS LANGSUNG KE index.php (TIDAK BUTUH hapus.php) -->
                                        <a href="index.php?hapus=<?= $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>