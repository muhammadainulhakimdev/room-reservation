<!DOCTYPE html>
<html>
<head>
    <title>Buat Reservasi</title>
</head>
<body>

<h2>Buat Reservasi</h2>

<form method="post" action="/pelanggan/reservation/store">
    <?= csrf_field(); ?>

    <label>Pilih Room:</label><br>
    <select name="room_id" required>
        <?php foreach ($rooms as $room): ?>
            <option value="<?= $room['id'] ?>">
                <?= $room['room_name'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Tanggal Reservasi:</label><br>
    <input type="date" name="reservation_date" required>

    <br><br>

    <button type="submit">Book Now</button>
</form>

<br>
<a href="/pelanggan/reservation">← Kembali</a>

</body>
</html>