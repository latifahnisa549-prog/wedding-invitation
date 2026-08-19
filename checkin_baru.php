<?php
include 'koneksi.php';

$pesan = "";
$berhasil = false;

$guest_code = "";
$nama = "";

/*
|--------------------------------------------------------------------------
| Jika halaman dibuka dari QR Dashboard
| Contoh:
| checkin.php?kode=TAMU3681
|--------------------------------------------------------------------------
*/
if (isset($_GET['kode']) && $_GET['kode'] != '') {

    $guest_code = trim($_GET['kode']);

    $query_get = "SELECT nama, kode_tamu, status
                  FROM tamu
                  WHERE kode_tamu = ?
                  LIMIT 1";

    $stmt_get = mysqli_prepare($koneksi, $query_get);

    if ($stmt_get) {

        mysqli_stmt_bind_param(
            $stmt_get,
            "s",
            $guest_code
        );

        mysqli_stmt_execute($stmt_get);

        $result_get = mysqli_stmt_get_result($stmt_get);

        if (mysqli_num_rows($result_get) > 0) {

            $tamu_get = mysqli_fetch_assoc($result_get);

            $nama = $tamu_get['nama'];
            $guest_code = $tamu_get['kode_tamu'];
        }

        mysqli_stmt_close($stmt_get);
    }
}


/*
|--------------------------------------------------------------------------
| PROSES CHECK-IN
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $kode_tamu = trim($_POST["kode_tamu"]);

    $guest_code = $kode_tamu;

    if ($nama == "" || $kode_tamu == "") {

        $pesan = "Nama dan kode tamu wajib diisi.";

    } else {

        /*
        | Cari tamu berdasarkan nama dan kode tamu
        */
        $query = "SELECT id, nama, kode_tamu, status
                  FROM tamu
                  WHERE nama = ? AND kode_tamu = ?
                  LIMIT 1";

        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ss",
                $nama,
                $kode_tamu
            );

            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {

                $tamu = mysqli_fetch_assoc($result);

                $tamu_id = $tamu["id"];

                /*
                |--------------------------------------------------------------------------
                | Cek apakah sudah pernah check-in
                |--------------------------------------------------------------------------
                */
                $cek = "SELECT id
                        FROM check_in
                        WHERE tamu_id = ?
                        LIMIT 1";

                $stmt_cek = mysqli_prepare($koneksi, $cek);

                mysqli_stmt_bind_param(
                    $stmt_cek,
                    "i",
                    $tamu_id
                );

                mysqli_stmt_execute($stmt_cek);

                $hasil_cek = mysqli_stmt_get_result($stmt_cek);

                if (mysqli_num_rows($hasil_cek) > 0) {

                    $pesan = "Tamu ini sudah melakukan check-in sebelumnya. ❤️";

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | Masukkan data ke tabel check_in
                    |--------------------------------------------------------------------------
                    */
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

                        /*
                        |--------------------------------------------------------------------------
                        | Ubah status tamu
                        |--------------------------------------------------------------------------
                        */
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

                        mysqli_stmt_execute($stmt_update);

                        /*
                        |--------------------------------------------------------------------------
                        | Pesan berhasil
                        |--------------------------------------------------------------------------
                        */
                        $pesan = "Check-in berhasil! Selamat datang, "
                               . htmlspecialchars($tamu["nama"])
                               . " ❤️";

                        /*
                        |--------------------------------------------------------------------------
                        | Gunakan kode_tamu dari database
                        |--------------------------------------------------------------------------
                        */
                        $guest_code = $tamu["kode_tamu"];

                        $berhasil = true;

                        mysqli_stmt_close($stmt_update);
                        mysqli_stmt_close($stmt_insert);
                    }
                }

                mysqli_stmt_close($stmt_cek);

            } else {

                $pesan = "Nama atau kode tamu tidak ditemukan.";
            }

            mysqli_stmt_close($stmt);

        } else {

            $pesan = "Terjadi kesalahan pada database.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Check-in | Taqlim & Yaya</title>

    <!-- QR CODE LIBRARY -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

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
                    rgba(255, 235, 242, 0.88),
                    rgba(255, 245, 248, 0.92)
                ),
                url("background.jpg");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .checkin-box {
            width: 100%;
            max-width: 450px;

            background: rgba(255,255,255,0.97);

            padding: 35px 28px;

            border-radius: 25px;

            box-shadow:
                0 15px 45px rgba(0,0,0,0.20);

            text-align: center;
        }

        .icon {
            font-size: 55px;
            margin-bottom: 5px;
        }

        h1 {
            margin: 0;

            color: #9b6475;

            font-family: Georgia, serif;

            font-size: 32px;
        }

        .couple {
            margin-top: 8px;
            margin-bottom: 8px;

            color: #b9788b;

            font-family: Georgia, serif;

            font-size: 22px;
        }

        .subtitle {
            color: #777;

            margin-bottom: 25px;

            line-height: 1.6;
        }

        label {
            display: block;

            text-align: left;

            margin-top: 16px;
            margin-bottom: 7px;

            font-weight: bold;

            color: #555;
        }

        input {
            width: 100%;

            padding: 14px 15px;

            border: 1px solid #ddd;

            border-radius: 12px;

            font-size: 16px;

            outline: none;
        }

        input:focus {
            border-color: #b9788b;

            box-shadow:
                0 0 0 3px rgba(185,120,139,0.15);
        }

        button {
            width: 100%;

            margin-top: 25px;

            padding: 15px;

            border: none;

            border-radius: 14px;

            background: #b9788b;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        button:hover {
            background: #995f72;

            transform: translateY(-2px);
        }

        .pesan {
            margin-top: 20px;

            padding: 15px;

            border-radius: 12px;

            background: #f8e5eb;

            color: #79505d;

            font-weight: bold;

            line-height: 1.5;
        }

        .success {
            background: #e7f7ed;

            color: #35704a;
        }

        .back {
            display: inline-block;

            margin-top: 20px;

            color: #9b6475;

            text-decoration: none;

            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        /*
        |--------------------------------------------------------------------------
        | BOX QR CODE
        |--------------------------------------------------------------------------
        */

        .qr-container {
            margin-top: 20px;

            padding: 20px;

            border: 2px dashed #b9788b;

            border-radius: 16px;

            background: #fffcfd;
        }

        .qr-hint {
            font-size: 14px;

            color: #666;

            line-height: 1.5;
        }

        /*
        |--------------------------------------------------------------------------
        | TEMPAT QR CODE
        |--------------------------------------------------------------------------
        */

        #qrcode {
            display: flex;

            justify-content: center;

            align-items: center;

            margin: 20px auto;
        }

        #qrcode img,
        #qrcode canvas {
            width: 200px !important;

            height: 200px !important;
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


    <!-- =========================================================
         HASIL CHECK-IN BERHASIL
         ========================================================= -->

    <?php if ($berhasil): ?>

        <?php if ($pesan != ""): ?>

            <div class="pesan success">
                <?= $pesan ?>
            </div>

        <?php endif; ?>


        <div class="qr-container">

            <p class="qr-hint">

                Silakan
                <strong>screenshot/simpan</strong>
                halaman ini dan tunjukkan QR Code di bawah
                kepada petugas untuk mengambil souvenir:

            </p>


            <!-- =================================================
                 QR CODE TAMU
                 QR INI SAMA DENGAN QR DI DASHBOARD
                 ================================================= -->

            <div id="qrcode"></div>


            <script>

                new QRCode(
                    document.getElementById("qrcode"),
                    {
                        text:
                            "https://weddinginvitationyaya.free.nf/checkin.php?kode=<?= urlencode($guest_code); ?>",

                        width: 200,

                        height: 200
                    }
                );

            </script>


            <h3
                style="
                    color: #555;
                    letter-spacing: 1px;
                    margin: 5px 0;
                "
            >

                <?= htmlspecialchars($guest_code) ?>

            </h3>

        </div>


        <a
            class="back"
            href="checkin.php"
        >

            ← Selesai / Kembali

        </a>


    <!-- =========================================================
         FORM CHECK-IN
         ========================================================= -->

    <?php else: ?>


        <p class="subtitle">

            Silakan masukkan nama dan kode tamu<br>

            untuk melakukan check-in.

        </p>


        <form method="POST">

            <label>
                Nama Tamu
            </label>

            <input
                type="text"
                name="nama"
                placeholder="Contoh: Budi"
                value="<?= htmlspecialchars($nama ?? '') ?>"
                required
            >


            <label>
                Kode Tamu
            </label>

            <input
                type="text"
                name="kode_tamu"
                placeholder="Contoh: TMY001"
                value="<?= htmlspecialchars($guest_code ?? '') ?>"
                required
            >


            <button type="submit">

                ✓ CHECK-IN SEKARANG

            </button>

        </form>


        <?php if ($pesan != ""): ?>

            <div class="pesan">

                <?= $pesan ?>

            </div>

        <?php endif; ?>


        <a
            class="back"
            href="index.php"
        >

            ← Kembali ke Undangan

        </a>


    <?php endif; ?>

</div>

</body>

</html>