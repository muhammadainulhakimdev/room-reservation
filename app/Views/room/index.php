<h1>Daftar Room</h1>

<a href="/room/create">Tambah Room</a>

<ul>
<?php foreach ($rooms as $room): ?>
    <li>
        <?= $room['room_name']; ?> (<?= $room['room_code']; ?>)
        <a href="/room/edit/<?= $room['id']; ?>">Edit</a>
        <a href="/room/delete/<?= $room['id']; ?>">Hapus</a>
    </li>
<?php endforeach; ?>
</ul>