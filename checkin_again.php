<?php

include 'koneksi.php';

$pesan = "";
$berhasil = false;

$guest_code = "";
$nama = "";


// ==================================================
// PROSES CHECK-IN
// ==================================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $guest_code = trim($_POST["kode_tamu"]);


    if ($nama == "" || $guest_code == "") {

        $pesan = "Nama dan kode tamu wajib diisi.";

    } else {

        // ==========================================
        // CARI TAMU
        // ==========================================

        $query = "SELECT id, nama, kode_tamu
                  FROM tamu
                  WHERE nama = ? AND kode_tamu = ?
                  LIMIT 1";

        $stmt = mysqli_prepare(
            $koneksi,
            $query
        );


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ss",
                $nama,
                $guest_code
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);


            if (mysqli_num_rows($result) > 0) {

                $tamu = mysqli_fetch_assoc($result);

                $tamu_id = $tamu["id"];


                // ==========================================
                // CEK SUDAH CHECK-IN ATAU BELUM
                // ==========================================

                $cek = "SELECT id
                        FROM check_in
                        WHERE tamu_id = ?
                        LIMIT 1";

                $stmt_cek = mysqli_prepare(
                    $koneksi,
                    $cek
                );

                mysqli_stmt_bind_param(
                    $stmt_cek,
                    "i",
                    $tamu_id
                );

                mysqli_stmt_execute($stmt_cek);

                $hasil_cek = mysqli_stmt_get_result(
                    $stmt_cek
                );


                if (mysqli_num_rows($hasil_cek) > 0) {

                    // ==========================================
                    // SUDAH CHECK-IN
                    // ==========================================

                    $pesan =
                        "Tamu ini sudah melakukan check-in sebelumnya.";

                    $nama = $tamu["nama"];

                    $guest_code =
                        $tamu["kode_tamu"];

                    $berhasil = true;


                } else {

                    // ==========================================
                    // SIMPAN CHECK-IN
                    // ==========================================

                    $insert = "INSERT INTO check_in
                               (tamu_id, waktu_checkin)
                               VALUES (?, NOW())";

                    $stmt_insert = mysqli_prepare(
                        $koneksi,
                        $insert
                    );

                    mysqli_stmt_bind_param(
                        $stmt_insert,
                        "i",
                        $tamu_id
                    );


                    if (mysqli_stmt_execute($stmt_insert)) {


                        // ==========================================
                        // UPDATE STATUS TAMU
                        // ==========================================

                        $update = "UPDATE tamu
                                   SET status = 'Sudah Hadir'
                                   WHERE id = ?";

                        $stmt_update = mysqli_prepare(
                            $koneksi,
                            $update
                        );

                        mysqli_stmt_bind_param(
                            $stmt_update,
                            "i",
                            $tamu_id
                        );

                        mysqli_stmt_execute(
                            $stmt_update
                        );


                        $nama =
                            $tamu["nama"];

                        $guest_code =
                            $tamu["kode_tamu"];

                        $pesan =
                            "Check-in berhasil!";

                        $berhasil = true;


                        mysqli_stmt_close(
                            $stmt_update
                        );

                        mysqli_stmt_close(
                            $stmt_insert
                        );
                    }
                }


                mysqli_stmt_close(
                    $stmt_cek
                );


            } else {

                $pesan =
                    "Nama atau kode tamu tidak ditemukan.";
            }


            mysqli_stmt_close(
                $stmt
            );


        } else {

            $pesan =
                "Terjadi kesalahan database.";
        }
    }
}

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
    Check-in | Taqlim & Yaya
</title>


<!-- QR CODE LIBRARY -->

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


.checkin-box {

    width: 100%;

    max-width: 450px;

    background: white;

    padding: 35px 28px;

    border-radius: 25px;

    box-shadow:
        0 10px 35px rgba(0,0,0,0.15);

    text-align: center;
}


.icon {

    font-size: 50px;

    margin-bottom: 5px;
}


h1 {

    margin: 0;

    color: #9b6475;

    font-family: Georgia, serif;
}


.couple {

    color: #b9788b;

    font-family: Georgia, serif;

    font-size: 22px;

    margin-top: 8px;
}


.subtitle {

    color: #777;

    line-height: 1.6;

    margin-bottom: 25px;
}


label {

    display: block;

    text-align: left;

    margin-top: 15px;

    margin-bottom: 7px;

    font-weight: bold;

    color: #555;
}


input {

    width: 100%;

    padding: 14px;

    border: 1px solid #ddd;

    border-radius: 12px;

    font-size: 16px;
}


button {

    width: 100%;

    padding: 15px;

    margin-top: 25px;

    border: none;

    border-radius: 12px;

    background: #b9788b;

    color: white;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;
}


button:hover {

    background: #995f72;
}


.pesan {

    margin-top: 20px;

    padding: 15px;

    border-radius: 12px;

    background: #f8e5eb;

    color: #79505d;

    font-weight: bold;
}


.success {

    background: #e7f7ed;

    color: #35704a;
}


/* ==========================================
   QR SOUVENIR
========================================== */

.qr-container {

    margin-top: 25px;

    padding: 25px 15px;

    border: 2px dashed #b9788b;

    border-radius: 18px;

    background: #fffafb;
}


.qr-title {

    color: #9b6475;

    font-family: Georgia, serif;

    font-size: 23px;

    font-weight: bold;

    margin-bottom: 10px;
}


.qr-info {

    color: #777;

    font-size: 14px;

    line-height: 1.6;

    margin-bottom: 20px;
}


#qrcode {

    display: flex;

    justify-content: center;

    align-items: center;

    margin: 20px auto;

    min-height: 250px;
}


#qrcode img {

    width: 250px !important;

    height: 250px !important;

    display: block;
}


.qr-note {

    color: #777;

    font-size: 13px;

    line-height: 1.5;

    margin-top: 15px;
}


.back {

    display: inline-block;

    margin-top: 20px;

    color: #9b6475;

    text-decoration: none;

    font-weight: bold;
}

</style>

</head>


<body>


<div class="checkin-box">


<div class="icon">
    💍
</div>


<h1>
    Check-in Tamu
</h1>


<div class="couple">
    Taqlim & Yaya
</div>


<?php if (!$berhasil) { ?>


<p class="subtitle">

    Silakan masukkan nama dan kode tamu
    untuk melakukan check-in.

</p>


<form method="POST">


<label>
    Nama Tamu
</label>


<input
    type="text"
    name="nama"
    placeholder="Masukkan nama tamu"
    value="<?= htmlspecialchars($nama) ?>"
    required
>


<label>
    Kode Tamu
</label>


<input
    type="text"
    name="kode_tamu"
    placeholder="Masukkan kode tamu"
    value="<?= htmlspecialchars($guest_code) ?>"
    required
>


<button type="submit">

    ✓ CHECK-IN SEKARANG

</button>


</form>


<?php if ($pesan != "") { ?>

<div class="pesan">

    <?= htmlspecialchars($pesan) ?>

</div>

<?php } ?>


<?php } else { ?>


<!-- ==========================================
     CHECK-IN BERHASIL
========================================== -->

<div class="pesan success">

    ✓ CHECK-IN BERHASIL!

</div>


<div class="qr-container">


<div class="qr-title">

    🎁 QR SOUVENIR

</div>


<div class="qr-info">

    Silakan tunjukkan QR Code ini
    kepada petugas untuk mengambil souvenir.

</div>


<!-- ==========================================
     QR CODE
========================================== -->

<div id="qrcode"></div>


<div class="qr-note">

    QR Code ini akan membuka halaman
    khusus tamu Anda.

</div>


</div>


<a
    href="index.php"
    class="back"
>

    ← Kembali ke Undangan

</a>


<script>

// ==================================================
// DATA TAMU
// ==================================================

var kodeTamu =
    <?= json_encode(
        $guest_code,
        JSON_UNESCAPED_UNICODE
    ) ?>;


// ==================================================
// URL WEBSITE HASIL SCAN
// ==================================================
//
// PENTING:
// INI HARUS SAMA DENGAN QR DI qr_baru.php
//

var urlQR =
    "https://weddinginvitationyaya.free.nf/qr_hasil.php?kode="
    + encodeURIComponent(kodeTamu);


// ==================================================
// BUAT QR
// ==================================================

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


<?php } ?>


</div>


</body>

</html>