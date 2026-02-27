<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark"><h5>Edit Data Mahasiswa</h5></div>
        <div class="card-body">
            <form action="<?php echo e(route('mahasiswa.update', $mahasiswa->nim)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?> 

                <div class="mb-3">
                    <label>NIM (Tidak dapat diubah)</label>
                    <input type="text" class="form-control" value="<?php echo e($mahasiswa->nim); ?>" disabled>
                    <input type="hidden" name="nim" value="<?php echo e($mahasiswa->nim); ?>">
                </div>
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo e($mahasiswa->nama); ?>" required>
                </div>
                <div class="mb-3">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="<?php echo e($mahasiswa->kelas); ?>" required>
                </div>
                <div class="mb-3">
                    <label>Mata Kuliah</label>
                    <input type="text" name="matakuliah" class="form-control" value="<?php echo e($mahasiswa->matakuliah); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html><?php /**PATH C:\xampp4\htdocs\LATIHAN2_LRV\resources\views/mahasiswa/edit.blade.php ENDPATH**/ ?>