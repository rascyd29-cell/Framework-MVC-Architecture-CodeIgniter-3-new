<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f6fa;">

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>📊 Dashboard Laporan</h3>
        <a href="<?= base_url('index.php/auth/logout') ?>" class="btn btn-danger">Logout</a>
    </div>

    <!-- FORM -->
    <div class="card mb-4 shadow">
        <div class="card-header bg-primary text-white">
            Form Input Data
        </div>

        <div class="card-body">
            <form method="post" action="<?= base_url('index.php/dashboard/simpan') ?>" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= isset($edit->id) ? $edit->id : '' ?>">

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $edit->nama ?? '' ?>" required>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="<?= $edit->lokasi ?? '' ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Jenis</label>
                        <input type="text" name="jenis" class="form-control" value="<?= $edit->jenis ?? '' ?>">
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                </div>

                <div class="mb-2">
                    <label>Keterangan</label>
                    <textarea name="ket" class="form-control"><?= $edit->keterangan ?? '' ?></textarea>
                </div>

                <button class="btn btn-success">💾 Simpan</button>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Data Laporan
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Lokasi</th>
                    <th>Jenis</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1; foreach($laporan as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->nama ?></td>
                    <td><?= $row->lokasi ?></td>
                    <td><?= $row->jenis ?></td>
                    <td>
                        <?php if($row->foto): ?>
                            <img src="<?= base_url('uploads/'.$row->foto) ?>" width="70">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('index.php/dashboard/edit/'.$row->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= base_url('index.php/dashboard/hapus/'.$row->id) ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>