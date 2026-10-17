<?php
require_once 'koneksi.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

$query = "SELECT p.*, l.nama_level 
          FROM tb_pelanggan p
          JOIN tb_level_member l ON p.id_level = l.id_level";

if (!empty($search)) {
    $query .= " WHERE (p.nama_lengkap LIKE '%$search%' OR p.kode_member LIKE '%$search%' OR p.email LIKE '%$search%')";
}

$query .= " ORDER BY p.id DESC";
$result = mysqli_query($koneksi, $query);

$query_level = mysqli_query($koneksi, "SELECT * FROM tb_level_member ORDER BY id_level ASC");

$query_last = mysqli_query($koneksi, "SELECT kode_member FROM tb_pelanggan ORDER BY id DESC LIMIT 1");
$row_last = mysqli_fetch_assoc($query_last);
$next_code = $row_last ? 'MBR-' . str_pad(((int) substr($row_last['kode_member'], 4)) + 1, 3, '0', STR_PAD_LEFT) : 'MBR-001';


$error_modal = '';
if (isset($_POST['simpan_pelanggan'])) {
    $kode_member    = mysqli_real_escape_string($koneksi, $_POST['kode_member']);
    $nama_lengkap   = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email          = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_telepon     = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $id_level       = (int) $_POST['id_level'];
    $status         = mysqli_real_escape_string($koneksi, $_POST['status']);
    $alamat         = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    
    $cek_email = mysqli_query($koneksi, "SELECT id FROM tb_pelanggan WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $error_modal = 'Email sudah digunakan oleh pelanggan lain!';
    } else {
        $insert_sql = "INSERT INTO tb_pelanggan 
            (kode_member, nama_lengkap, email, no_telepon, id_level, status, alamat, total_transaksi) 
            VALUES 
            ('$kode_member', '$nama_lengkap', '$email', '$no_telepon', $id_level, '$status', '$alamat', 0)";

        if (mysqli_query($koneksi, $insert_sql)) {
            header("Location: index.php?pesan=tambah_berhasil");
            exit();
        } else {
            $error_modal = 'Gagal menyimpan: ' . mysqli_error($koneksi);
        }
    }
}

if (isset($_POST['update_pelanggan'])) {
    $id             = (int) $_POST['id'];
    $nama_lengkap   = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email          = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_telepon     = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $id_level       = (int) $_POST['id_level'];
    $status         = mysqli_real_escape_string($koneksi, $_POST['status']);
    $alamat         = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $cek_email = mysqli_query($koneksi, "SELECT id FROM tb_pelanggan WHERE email = '$email' AND id != $id");
    if (mysqli_num_rows($cek_email) > 0) {
        $error_modal = 'Email sudah digunakan oleh pelanggan lain!';
    } else {
        $update_sql = "UPDATE tb_pelanggan SET 
            nama_lengkap   = '$nama_lengkap',
            email          = '$email',
            no_telepon     = '$no_telepon',
            id_level       = $id_level,
            status         = '$status',
            alamat         = '$alamat'
            WHERE id = $id";

        if (mysqli_query($koneksi, $update_sql)) {
            header("Location: index.php?pesan=edit_berhasil");
            exit();
        } else {
            $error_modal = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
    }
}

$pelanggan_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pelanggan_list[] = $row;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Venue Olahraga</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    

    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-4">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2 text-white" href="index.php">
                <div>
                    <span class="d-block lh-1 text-white fw-bolder">Membership Venue Olahraga</span>
                </div>
            </a>
        </div>
    </nav>

    <div class="container my-4">
        
        <?php if (isset($_GET['pesan'])): ?>
            <?php if ($_GET['pesan'] == 'tambah_berhasil'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data pelanggan baru berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['pesan'] == 'hapus_berhasil'): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    Data pelanggan berhasil dihapus dari sistem!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <form method="GET" class="d-flex gap-2 align-items-center">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama, kode member, email..." value="<?= htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-outline-secondary">Cari</button>
                        <?php if(!empty($search)): ?>
                            <a href="index.php" class="btn btn-light text-muted">Reset</a>
                        <?php endif; ?>
                    </form>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
                            + Tambah Pelanggan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Daftar Data Pelanggan</h5>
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
                            <th class="text-center" width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pelanggan_list) > 0): ?>
                            <?php $no = 1; foreach ($pelanggan_list as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace">
                                            <?= $row['kode_member']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_lengkap']); ?></strong>
                                        
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars($row['email']); ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($row['no_telepon']); ?></div>
                                    </td>
                                    <td>
                                        <?php if ($row['nama_level'] == 'VIP'): ?>
                                            <span class="badge badge-vip px-3 py-2">VIP</span>
                                        <?php elseif ($row['nama_level'] == 'Gold'): ?>
                                            <span class="badge badge-gold px-3 py-2">Gold</span>
                                        <?php else: ?>
                                            <span class="badge badge-basic px-3 py-2">Basic</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            
                                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id']; ?>" title="Edit Data Pelanggan">
                                                Edit
                                            </button>
                                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menghapus pelanggan <?= htmlspecialchars($row['nama_lengkap']); ?>?')" title="Hapus Data">
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Tidak ada data pelanggan yang cocok dengan pencarian.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="modalTambahLabel">
                        Pendaftaran Pelanggan / Member Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="index.php">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kode Member</label>
                                <input type="text" name="kode_member" class="form-control font-monospace bg-light" value="<?= $next_code; ?>" readonly required>
                                <small class="text-muted">Kode otomatis oleh sistem.</small>
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Nama Lengkap Pelanggan *</label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Budi Santoso" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nomor WhatsApp / HP *</label>
                                <input type="text" name="no_telepon" class="form-control" placeholder="08123456789" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jenis Membership *</label>
                                <select name="id_level" class="form-select" required>
                                    <?php 
                                    mysqli_data_seek($query_level, 0);
                                    while ($lvl = mysqli_fetch_assoc($query_level)): 
                                    ?>
                                        <option value="<?= $lvl['id_level']; ?>">
                                            <?= $lvl['nama_level']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Status Akun</label>
                                <select name="status" class="form-select">
                                    <option value="Aktif" selected>Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat domisili pelanggan..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_pelanggan" class="btn btn-success px-4">
                            Simpan Pelanggan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach ($pelanggan_list as $row): ?>


        <!-- MODAL POP-UP EDIT PELANGGAN ID <?= $row['id']; ?> -->
        <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title fw-bold">
                            Edit Data Pelanggan (<?= $row['kode_member']; ?>)
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="index.php">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Kode Member</label>
                                    <input type="text" class="form-control font-monospace bg-light" value="<?= $row['kode_member']; ?>" readonly>
                                    <small class="text-muted">Kode member permanen.</small>
                                </div>
                                
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Nama Lengkap Pelanggan *</label>
                                    <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($row['nama_lengkap']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email *</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor WhatsApp / HP *</label>
                                    <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($row['no_telepon']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jenis Membership *</label>
                                    <select name="id_level" class="form-select" required>
                                        <?php 
                                        mysqli_data_seek($query_level, 0);
                                        while ($lvl = mysqli_fetch_assoc($query_level)): 
                                        ?>
                                            <option value="<?= $lvl['id_level']; ?>" <?= ($row['id_level'] == $lvl['id_level']) ? 'selected' : ''; ?>>
                                                <?= $lvl['nama_level']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Status Akun</label>
                                    <select name="status" class="form-select">
                                        <option value="Aktif" <?= ($row['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="Nonaktif" <?= ($row['status'] == 'Nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($row['alamat']); ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="update_pelanggan" class="btn btn-warning px-4">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>