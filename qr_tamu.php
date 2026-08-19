<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Tamu</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f4f0;
            margin: 0;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #8b6f5a;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .card {
            background: white;
            width: 230px;
            padding: 20px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin-bottom: 5px;
            color: #5c4636;
        }

        .kode {
            font-size: 13px;
            color: #777;
            margin-bottom: 15px;
        }

        .qr {
            display: flex;
            justify-content: center;
            margin: 15px 0;
        }

        .btn-print {
            padding: 10px 15px;
            border: none;
            background: #8b6f5a;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #6f5746;
        }

        @media print {
            .btn-print {
                display: none;
            }

            body {
                background: white;
            }
        }
    </style>
</head>

<body>

<h1>QR Code Tamu Undangan</h1>

<div class="container">

<?php while ($tamu = mysqli_fetch_assoc($query)) { ?>

    <div class="card">

        <h3>
            <?= htmlspecialchars($tamu['nama']); ?>
        </h3>

        <div class="kode">
            Kode: <?= htmlspecialchars($tamu['kode_tamu']); ?>
        </div>

        <div
            class="qr"
            id="qr-<?= $tamu['id']; ?>">
        </div>

        <button
            class="btn-print"
            onclick="window.print()">
            Cetak QR
        </button>

    </div>

    <script>
        new QRCode(
            document.getElementById("qr-<?= $tamu['id']; ?>"),
            {
                text: "https://weddinginvitationyaya.free.nf/checkin.php?kode=<?= urlencode($tamu['kode_tamu']); ?>",
                width: 150,
                height: 150
            }
        );
    </script>

<?php } ?>

</div>

</body>
</html>