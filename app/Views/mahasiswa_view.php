<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
</head>
<body>

<h2><?= esc($title) ?></h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($items as $mhs): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($mhs['nama']) ?></td>
                <td><?= esc($mhs['nim']) ?></td>
                <td><?= esc($mhs['jurusan']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
