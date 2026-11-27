<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>

    <?php $validation = $validation ?? null; ?>

    <form action="/mahasiswa/update/<?= $mahasiswa['id']; ?>" method="post">
        <?= csrf_field(); ?>

        NIM:
        <input type="text" name="nim" value="<?= old('nim', $mahasiswa['nim']); ?>" required>
        <br>
        <?= $validation ? $validation->getError('nim') : ''; ?>
        <br><br>

        Nama:
        <input type="text" name="nama" value="<?= old('nama', $mahasiswa['nama']); ?>" required>
        <br>
        <?= $validation ? $validation->getError('nama') : ''; ?>
        <br><br>

        Email:
        <input type="email" name="email" value="<?= old('email', $mahasiswa['email'] ?? ''); ?>" required>
        <br>
        <?= $validation ? $validation->getError('email') : ''; ?>
        <br><br>

        Prodi:
        <input type="text" name="prodi" value="<?= old('prodi', $mahasiswa['prodi']); ?>" required>
        <br>
        <?= $validation ? $validation->getError('prodi') : ''; ?>
        <br><br>

        Angkatan:
        <input type="text" name="angkatan" value="<?= old('angkatan', $mahasiswa['angkatan']); ?>" required>
        <br>
        <?= $validation ? $validation->getError('angkatan') : ''; ?>
        <br><br>

        IPK:
        <input type="number" step="0.01" name="ipk" value="<?= old('ipk', $mahasiswa['ipk']); ?>" required>
        <br>
        <?= $validation ? $validation->getError('ipk') : ''; ?>
        <br><br>

        <button type="submit">Update</button>
        <a href="/mahasiswa">Kembali</a>
    </form>
</body>
</html>
