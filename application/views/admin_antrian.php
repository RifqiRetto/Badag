<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Antrian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 30px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #67308b;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #67308b;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #eaeaea;
        }

        a.button {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            color: #fff;
            background-color: #67308b;
            margin: 2px;
            display: inline-block;
            transition: background 0.3s ease;
        }

        a.button:hover {
            background-color: #53226e;
        }

        .status {
            text-transform: capitalize;
            font-weight: bold;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Daftar Antrian</h1>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($list as $row): ?>
            <tr>
                <td><?= $row->no_antrian ?></td>
                <td><?= htmlspecialchars($row->nama_pasien) ?></td>
                <td class="status"><?= $row->status ?></td>
                <td>
                    <?php if($row->status == 'menunggu'): ?>
                        <a href="<?= base_url('panggil/'.$row->id) ?>" class="button">Panggil</a>
                    <?php endif; ?>
                    <?php if($row->status != 'selesai'): ?>
                        <a href="<?= base_url('selesai/'.$row->id) ?>" class="button">Selesai</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
