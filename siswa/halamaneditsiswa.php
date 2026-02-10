<?php 
// include 'koneksi.php'; // Aktifkan jika sudah ada koneksi DB

// Contoh data dummy untuk simulasi edit
$nisn = ""; $nama = ""; $email = ""; $jk = ""; $is_edit = false;

if(isset($_GET['edit'])) {
    $is_edit = true;
    // Di sini biasanya ambil data dari DB: SELECT * FROM siswa WHERE nisn = '$_GET[edit]'
    $nisn = "0334343"; 
    $nama = "Bagas";
    $email = "macho@gmail.com";
    $jk = "lanang";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Manajemen Data Siswa</title>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card mb-4 shadow-sm">
        <div class="card-header <?= $is_edit ? 'bg-warning' : 'bg-primary' ?> text-white">
            <h5 class="mb-0"><?= $is_edit ? 'Edit Data Siswa' : 'Tambah Data Siswa' ?></h5>
        </div>
        <div class="card-body">
            <form action="aksi_siswa.php" method="POST">
                <input type="hidden" name="aksi" value="<?= $is_edit ? 'update' : 'tambah' ?>">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Nisn</label>
                        <input type="text" name="nisn" class="form-control" value="<?= $nisn ?>" <?= $is_edit ? 'readonly' : '' ?> required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama" class="form-control" value="<?= $nama ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $email ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Jenis Kelamin</label>
                        <select name="jk" class="form-select">
                            <option value="lanang" <?= $jk == 'lanang' ? 'selected' : '' ?>>lanang</option>
                            <option value="wadon" <?= $jk == 'wadon' ? 'selected' : '' ?>>wadon</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn <?= $is_edit ? 'btn-warning' : 'btn-primary' ?>">
                    <?= $is_edit ? 'Update Data' : 'Simpan Data' ?>
                </button>
                <?php if($is_edit): ?>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover border">
                <thead class="table-light">
                    <tr>
                        <th>Nisn</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>Jenis Kelamin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>0334343</td>
                        <td>Bagas</td>
                        <td>macho@gmail.com</td>
                        <td>lanang</td>
                        <td>
                            <a href="index.php?edit=0334343" class="btn btn-primary btn-sm">edit</a>
                            <a href="aksi_siswa.php?hapus=0334343" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">hapus</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>