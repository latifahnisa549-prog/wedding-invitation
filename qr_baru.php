<?php

include "koneksi.php";


// ==========================================
// AMBIL KODE TAMU
// ==========================================

$kode = isset($_GET["kode"])
    ? trim($_GET["kode"])
    : "";


// ==========================================
// CEK KODE
// ==========================================

if ($kode == "") {
    die("Kode tamu tidak ditemukan.");
}


// ==========================================
// CARI DATA TAMU
// ==========================================

$query = "SELECT * FROM tamu WHERE kode_tamu = ? LIMIT 1";

$stmt = mysqli_prepare(
    $koneksi,
    $query
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $kode
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$tamu = mysqli_fetch_assoc($result);


if (!$tamu) {
    die("Data tamu tidak ditemukan.");
}


$nama_tamu = $tamu["nama"];
$kode_tamu = $tamu["kode_tamu"];


// ==========================================
// URL YANG AKAN DISIMPAN DI QR
// ==========================================

$url_qr =
    "https://weddinginvitationyaya.free.nf/qr_hasil.php?kode="
    . urlencode($kode_tamu);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        QR Tamu - <?= htmlspecialchars($nama_tamu) ?>
    </title>


    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js">
    </script>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 20px;

            font-family: Arial, sans-serif;

            background: #f8f4f0;

        }


        .container {

            width: 100%;

            max-width: 430px;

            background: white;

            padding: 30px;

            border-radius: 25px;

            text-align: center;

            box-shadow:
                0 10px 35px
                rgba(0,0,0,0.12);

        }


        .icon {

            font-size: 45px;

        }


        h1 {

            color: #8b6f5a;

            font-family: Georgia, serif;

        }


        .subtitle {

            color: #777;

        }


        .guest-box {

            background: #f8f4f0;

            border-radius: 15px;

            padding: 15px;

            margin: 20px 0;

        }


        .guest-name {

            font-size: 23px;

            font-weight: bold;

            color: #5c4636;

            margin-bottom: 8px;

        }


        .guest-code {

            color: #777;

        }


        .qr-box {

            padding: 20px;

            border: 2px dashed #8b6f5a;

            border-radius: 18px;

            background: white;

        }


        #qrcode {

            display: flex;

            justify-content: center;

            margin: 10px auto;

        }


        #qrcode img {

            width: 250px !important;

            height: 250px !important;

        }


        .instruction {

            margin-top: 15px;

            color: #777;

            font-size: 14px;

            line-height: 1.6;

        }


        button {

            margin-top: 20px;

            padding: 12px 20px;

            border: none;

            border-radius: 10px;

            background: #8b6f5a;

            color: white;

            cursor: pointer;

        }


        @media print {

            button {

                display: none;

            }

        }

    </style>

</head>


<body>


<div class="container">


    <div class="icon">
        💍
    </div>


    <h1>
        QR Tamu
    </h1>


    <p class="subtitle">
        Taqlim & Yaya Wedding
    </p>


    <div class="guest-box">


        <div class="guest-name">

            <?= htmlspecialchars($nama_tamu) ?>

        </div>


        <div class="guest-code">

            Kode Tamu:

            <strong>
                <?= htmlspecialchars($kode_tamu) ?>
            </strong>

        </div>


    </div>


    <div class="qr-box">


        <div id="qrcode"></div>


        <div class="instruction">

            Scan QR ini untuk membuka
            halaman verifikasi tamu.

        </div>


    </div>


    <button onclick="window.print()">

        🖨 Cetak QR

    </button>


</div>


<script>


// ==========================================
// URL WEBSITE UNTUK QR
// ==========================================

const urlQR =
    <?= json_encode($url_qr) ?>;


// ==========================================
// BUAT QR
// ==========================================

new QRCode(

    document.getElementById("qrcode"),

    {

        text: urlQR,

        width: 250,

        height: 250,

        correctLevel: QRCode.CorrectLevel.M

    }

);

</script>


</body>

</html>