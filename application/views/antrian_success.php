<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Antrian Berhasil</title>
    <style>
        /* Reset sederhana */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }

        h1 {
            color: #67308b;
            margin-bottom: 20px;
            font-size: 24px;
        }

        p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        strong {
            color: #ff6b6b;
            font-size: 22px;
        }

        a.button {
            display: inline-block;
            text-decoration: none;
            background-color: #67308b;
            color: #fff;
            padding: 12px 25px;
            border-radius: 6px;
            transition: background 0.3s ease;
        }

        a.button:hover {
            background-color: #53226e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Berhasil Ambil Nomor Antrian</h1>
        <p>Nomor antrian Anda: <strong><?= $no_antrian ?></strong></p>
        <a href="<?= base_url() ?>" class="button">Kembali</a>
    </div>
</body>
</html>
