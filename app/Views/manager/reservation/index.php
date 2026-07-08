<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Manager - Room Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Daftar Reservasi</h4>

        <a href="<?= base_url('logout') ?>"
           onclick="return confirm('Logout sekarang?')"
           class="btn btn-danger btn-sm">
            Logout
        </a>
    </div>

    <div class="card shadow-sm p-4">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($reservations as $r): ?>
                        <tr>
                            <td><?= esc($r['pelanggan_name']) ?></td>
                            <td><?= esc($r['room_name']) ?></td>
                            <td><?= esc($r['reservation_date']) ?></td>

                            <td>
                                <?php if (empty($r['approval_status'])): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif ($r['approval_status'] == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php endif ?>
                            </td>

                            <td>
                                <?php if (empty($r['approval_status'])): ?>

                                    <!-- Approve -->
                                    <form action="<?= base_url('manager/reservation/'.$r['id'].'/status') ?>"
                                          method="post"
                                          class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Approve
                                        </button>
                                    </form>

                                    <!-- Reject -->
                                    <form action="<?= base_url('manager/reservation/'.$r['id'].'/status') ?>"
                                          method="post"
                                          class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Reject
                                        </button>
                                    </form>

                                <?php endif ?>

                                <!-- Edit -->
                                <a href="<?= base_url('manager/reservation/edit/'.$r['id']) ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Delete -->
                                <form action="<?= base_url('manager/reservation/delete/'.$r['id']) ?>"
                                      method="post"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                    <?php endforeach ?>
                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>