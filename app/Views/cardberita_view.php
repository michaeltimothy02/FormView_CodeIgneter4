<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .container {
            display: flex;
            gap: 20px;
            justify-content: center;
        }
        .card {
            background: #fff;
            width: 280px;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-body {
            padding: 15px;
        }
        .card-body h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }
        .card-body p {
            font-size: 14px;
            color: #555;
        }
        .card-footer {
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .author {
            font-size: 12px;
            color: #777;
        }
        .btn {
            padding: 6px 12px;
            background: #000;
            color: #fff;
            text-decoration: none;
            font-size: 12px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2><?= esc($title) ?></h2>

<div class="container">
    <?php foreach ($berita as $item): ?>
        <div class="card">
            <img src="<?= base_url('images/' . $item['gambar']) ?>" alt="<?= esc($item['judul']) ?>">
            <div class="card-body">
                <h3><?= esc($item['judul']) ?></h3>
                <p><?= esc($item['deskripsi']) ?></p>
            </div>
            <div class="card-footer">
                <span class="author"><?= esc($item['penulis']) ?></span>
                <a href="#" class="btn">Read more</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
