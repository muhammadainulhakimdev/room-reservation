<!DOCTYPE html>
<html>
<head>
    <title>Daftar Ruangan - Room Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Daftar Ruangan</h4>

            <a href="<?= base_url('pelanggan/reservation') ?>" class="btn btn-secondary btn-sm">
                ← Reservasi Saya
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Ruangan</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($rooms)) : ?>
                        <?php foreach ($rooms as $room) : ?>
                            <tr>
                                <td><?= esc($room['room_code']) ?></td>
                                <td><?= esc($room['room_name']) ?></td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= esc($room['capacity']) ?> orang
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('pelanggan/reservation/create?room_id=' . $room['id']) ?>"
                                        class="btn btn-primary btn-sm">
                                        Booking
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada ruangan tersedia.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>