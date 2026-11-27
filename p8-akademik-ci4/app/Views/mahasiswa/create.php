
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>

    <?php $validation = $validation ?? null; ?>

    <form action="/mahasiswa/simpan" method="post">
        <?= csrf_field(); ?>

        NIM:
        <input type="text" name="nim" value="<?= old('nim'); ?>" required>
        <br>
        <?= $validation ? $validation->getError('nim') : ''; ?>
        <br><br>

        Nama:
        <input type="text" name="nama" value="<?= old('nama'); ?>" required>
        <br>
        <?= $validation ? $validation->getError('nama') : ''; ?>
        <br><br>

        Email:
        <input type="email" name="email" value="<?= old('email'); ?>" required>
        <br>
        <?= $validation ? $validation->getError('email') : ''; ?>
        <br><br>

        Prodi:
        <input type="text" name="prodi" value="<?= old('prodi'); ?>" required>
        <br>
        <?= $validation ? $validation->getError('prodi') : ''; ?>
        <br><br>

        Angkatan:
        <input type="text" name="angkatan" value="<?= old('angkatan'); ?>" required>
        <br>
        <?= $validation ? $validation->getError('angkatan') : ''; ?>
        <br><br>

        IPK:
        <input type="number" step="0.01" name="ipk" value="<?= old('ipk'); ?>" required>
        <br>
        <?= $validation ? $validation->getError('ipk') : ''; ?>
        <br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
