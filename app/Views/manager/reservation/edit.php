<!DOCTYPE html>
<html>
<head>
    <title>Edit Reservasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Edit Reservasi</h4>

        <!-- FIXED ROUTE -->
        <a href="<?= base_url('manager/reservation') ?>" class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm p-4">

        <form action="<?= base_url('manager/reservation/update/'.$reservation['id']) ?>" method="post">
            <?= csrf_field() ?>

            <!-- Pelanggan -->
            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <input type="text"
                       class="form-control"
                       value="<?= esc($reservation['pelanggan_name']) ?>"
                       readonly>
            </div>

            <!-- Ruangan -->
            <div class="mb-3">
                <label class="form-label">Ruangan</label>
                <input type="text"
                       class="form-control"
                       value="<?= esc($reservation['room_name']) ?>"
                       readonly>
            </div>

            <!-- Tanggal -->
            <div class="mb-3">
                <label class="form-label">Tanggal Reservasi</label>
                <input type="date"
                       name="reservation_date"
                       class="form-control"
                       value="<?= esc($reservation['reservation_date']) ?>"
                       required>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="approval_status" class="form-select">
                    <option value="">Pending</option>
                    <option value="approved"
                        <?= $reservation['approval_status'] == 'approved' ? 'selected' : '' ?>>
                        Approved
                    </option>
                    <option value="rejected"
                        <?= $reservation['approval_status'] == 'rejected' ? 'selected' : '' ?>>
                        Rejected
                    </option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    Update
                </button>

                <!-- FIXED ROUTE -->
                <a href="<?= base_url('manager/reservation') ?>" class="btn btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>