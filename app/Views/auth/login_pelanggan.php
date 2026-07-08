<!DOCTYPE html>
<html>
<head>
    <title>Login Pelanggan - Room Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width: 400px; border-radius: 15px;">

    <div class="text-center mb-4">
        <h4 class="fw-bold">Login Pelanggan</h4>
        <p class="text-muted mb-0">Silakan masuk sebagai Pelanggan</p>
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

    <form method="post" action="/login">
        <?= csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">
            Login
        </button>
    </form>

    <div class="text-center mt-3">
        <p class="mb-1">Belum punya akun?</p>
        <a href="/register" class="btn btn-outline-secondary btn-sm">
            Register
        </a>
    </div>

    <div class="text-center mt-3">
        <a href="/login" class="text-decoration-none">← Kembali</a>
    </div>

</div>

</body>
</html>