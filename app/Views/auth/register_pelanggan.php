<!DOCTYPE html>
<html>
<head>
    <title>Register Pelanggan - Room Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width: 450px; border-radius: 15px;">

    <div class="text-center mb-4">
        <h4 class="fw-bold">Register Pelanggan</h4>
        <p class="text-muted mb-0">Buat akun untuk melakukan reservasi</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif ?>

    <form action="<?= base_url('register') ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No Telepon</label>
            <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor telepon" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-success w-100">
            Register
        </button>
    </form>

    <div class="text-center mt-3">
        <p class="mb-1">Sudah punya akun?</p>
        <a href="/login/pelanggan" class="text-decoration-none">
            Login di sini
        </a>
    </div>

    <div class="text-center mt-2">
        <a href="/login" class="text-decoration-none">← Kembali</a>
    </div>

</div>

</body>
</html>