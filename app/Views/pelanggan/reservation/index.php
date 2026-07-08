<!DOCTYPE html>
<html>
<head>
    <title>Reservasi Saya - Room Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm p-4">

        <!-- NAVIGATION -->
        <div class="d-flex justify-content-between mb-4">
            <div>
                <a href="<?= base_url('pelanggan/rooms') ?>" class="btn btn-outline-primary btn-sm">
                    🏢 Daftar Ruangan
                </a>

                <a href="<?= base_url('pelanggan/reservation/create') ?>" class="btn btn-success btn-sm">
                    ➕ Buat Reservasi
                </a>
            </div>

            <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">
                🚪 Logout
            </a>
        </div>

        <h4 class="fw-bold mb-3">Reservasi Saya</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($reservations)): ?>
                        <?php foreach ($reservations as $reservation): ?>
                            <tr>
                                <td><?= esc($reservation['room_name']) ?></td>
                                <td><?= esc($reservation['reservation_date']) ?></td>
                                <td>
                                    <?php if ($reservation['approval_status'] == 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php elseif ($reservation['approval_status'] == 'rejected'): ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Booked</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Belum ada reservasi.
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