<!DOCTYPE html>
<html>
<head>
    <title>Buat Reservasi - Room Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-sm p-4" style="width: 450px; border-radius: 15px;">

    <div class="mb-4 text-center">
        <h4 class="fw-bold mb-0">Buat Reservasi</h4>
        <small class="text-muted">Silakan isi data reservasi</small>
    </div>

    <form method="post" action="/pelanggan/reservation/store">
        <?= csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Pilih Room</label>
            <select name="room_id" class="form-select" required>
                <?php foreach ($rooms as $room): ?>
                    <option value="<?= $room['id'] ?>">
                        <?= esc($room['room_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Reservasi</label>
            <input type="date" name="reservation_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Book Now
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="/pelanggan/reservation" class="text-decoration-none">
            ← Kembali ke Reservasi Saya
        </a>
    </div>

</div>

</body>
</html>