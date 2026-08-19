<?php

include "koneksi.php";


// ==========================================
// AMBIL KODE TAMU DARI URL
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
// CARI TAMU DI DATABASE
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


// ==========================================
// JIKA TAMU TIDAK ADA
// ==========================================

if (!$tamu) {
    die("Data tamu tidak ditemukan.");
}


$nama_tamu = $tamu["nama"];
$kode_tamu = $tamu["kode_tamu"];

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
        Terima Kasih - Taqlim & Yaya
    </title>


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

            background:
                linear-gradient(
                    135deg,
                    #f8f4f0,
                    #fceff3
                );

        }


        .container {

            width: 100%;

            max-width: 430px;

            background: white;

            padding: 40px 25px;

            border-radius: 25px;

            text-align: center;

            box-shadow:
                0 10px 35px
                rgba(0,0,0,0.12);

        }


        .icon {

            font-size: 55px;

            margin-bottom: 15px;

        }


        .label {

            font-size: 13px;

            letter-spacing: 3px;

            color: #9b6475;

            font-weight: bold;

        }


        h1 {

            margin: 10px 0;

            color: #8b6f5a;

            font-family: Georgia, serif;

            font-size: 30px;

        }


        .divider {

            width: 70px;

            height: 2px;

            background: #b9788b;

            margin: 20px auto;

        }


        .welcome {

            color: #777;

            line-height: 1.7;

            margin-bottom: 25px;

        }


        .guest-box {

            background: #f8f4f0;

            padding: 22px;

            border-radius: 18px;

            margin-top: 20px;

        }


        .guest-title {

            font-size: 13px;

            color: #888;

            margin-bottom: 8px;

        }


        .guest-name {

            font-size: 26px;

            font-weight: bold;

            color: #5c4636;

            margin-bottom: 15px;

        }


        .guest-code {

            display: inline-block;

            padding: 9px 15px;

            background: white;

            border-radius: 10px;

            color: #8b6f5a;

            font-weight: bold;

        }


        .thank-you {

            margin-top: 30px;

            font-family: Georgia, serif;

            font-size: 21px;

            color: #8b6f5a;

            font-weight: bold;

        }


        .souvenir {

            margin-top: 15px;

            color: #777;

            font-size: 14px;

            line-height: 1.6;

        }


    </style>

</head>


<body>


<div class="container">


    <div class="icon">
        💍
    </div>


    <div class="label">
        TAQLIM & YAYA
    </div>


    <h1>
        Terima Kasih
    </h1>


    <div class="divider"></div>


    <p class="welcome">

        Selamat datang di hari bahagia
        Taqlim & Yaya.

    </p>


    <!-- =========================
         DATA TAMU
    ========================== -->

    <div class="guest-box">


        <div class="guest-title">

            Nama Tamu

        </div>


        <div class="guest-name">

            <?= htmlspecialchars($nama_tamu) ?>

        </div>


        <div class="guest-code">

            Kode:

            <?= htmlspecialchars($kode_tamu) ?>

        </div>


    </div>


    <div class="thank-you">

        Terima kasih telah hadir ❤️

    </div>


    <div class="souvenir">

        QR Code Anda telah berhasil
        diverifikasi sebagai tamu undangan.

        <br><br>

        Silakan tunjukkan halaman ini
        kepada petugas untuk mengambil souvenir.

    </div>


</div>


</body>

</html>