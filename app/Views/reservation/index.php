<h2>Daftar Reservation</h2>

<a href="/reservation/create">+ Buat Reservation</a>

<table border="1" cellpadding="8">
    <tr>
        <th>Room</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Waktu</th>
        <th>Status</th>
    </tr>

    <?php foreach ($reservations as $r): ?>
    <tr>
        <td><?= $r['room_name'] ?></td>
        <td><?= $r['pelanggan_name'] ?></td>
        <td><?= $r['reservation_date'] ?></td>
        <td><?= $r['start_time'] ?> - <?= $r['end_time'] ?></td>
        <td><?= $r['status_name'] ?></td>
    </tr>
    <?php endforeach ?>
</table>