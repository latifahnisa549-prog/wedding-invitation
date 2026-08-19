<?php

include "koneksi.php";

$pesan = "";


// ==================================================
// TAMBAH TAMU
// ==================================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);

    if ($nama == "") {

        $pesan = "Nama tamu wajib diisi.";

    } else {

        // Membuat kode tamu otomatis
        $kode_tamu = "TAMU" . rand(1000, 9999);

        $status = "Belum Hadir";

        $query = "INSERT INTO tamu
                  (nama, kode_tamu, status)
                  VALUES (?, ?, ?)";

        $stmt = mysqli_prepare(
            $koneksi,
            $query
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama,
            $kode_tamu,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {

            $pesan = "Tamu berhasil ditambahkan!";

        } else {

            $pesan = "Gagal menambahkan tamu.";

        }

        mysqli_stmt_close($stmt);
    }
}


// ==================================================
// AMBIL DATA TAMU
// ==================================================

$data_tamu = mysqli_query(
    $koneksi,
    "SELECT * FROM tamu ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Data Tamu Wedding</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            padding: 30px 20px;

            font-family: Arial, sans-serif;

            background: #fceff3;

        }


        .container {

            max-width: 1000px;

            margin: auto;

        }


        .box {

            background: white;

            padding: 30px;

            border-radius: 20px;

            box-shadow:
                0 10px 30px rgba(0,0,0,0.10);

            margin-bottom: 25px;

        }


        h1 {

            text-align: center;

            color: #9b6475;

            font-family: Georgia, serif;

            margin-top: 0;

        }


        h2 {

            color: #9b6475;

            margin-top: 0;

        }


        label {

            display: block;

            margin-bottom: 8px;

            font-weight: bold;

            color: #555;

        }


        input {

            width: 100%;

            padding: 13px;

            border: 1px solid #ddd;

            border-radius: 10px;

            font-size: 16px;

        }


        button {

            width: 100%;

            margin-top: 15px;

            padding: 13px;

            border: none;

            border-radius: 10px;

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

            margin-top: 15px;

            padding: 12px;

            text-align: center;

            background: #f8e5eb;

            border-radius: 10px;

            color: #79505d;

        }


        /* =========================
           TABEL
           ========================= */

        .table-wrapper {

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            margin-top: 15px;

            min-width: 700px;

        }


        th {

            background: #b9788b;

            color: white;

            padding: 13px;

        }


        td {

            padding: 13px;

            border-bottom: 1px solid #eee;

            text-align: center;

        }


        tr:hover {

            background: #fff7f9;

        }


        /* =========================
           STATUS
           ========================= */

        .belum {

            color: #b9788b;

            font-weight: bold;

        }


        .hadir {

            color: #3d8b5c;

            font-weight: bold;

        }


        /* =========================
           TOMBOL QR
           ========================= */

        .btn-qr {

            display: inline-block;

            padding: 9px 14px;

            background: #8b6f5a;

            color: white;

            text-decoration: none;

            border-radius: 8px;

            font-size: 14px;

            font-weight: bold;

            transition: 0.3s;

        }


        .btn-qr:hover {

            background: #6f5746;

            transform: translateY(-2px);

        }


        /* =========================
           RESPONSIVE
           ========================= */

        @media (max-width: 600px) {

            body {

                padding: 15px 10px;

            }


            .box {

                padding: 20px;

            }


            th,
            td {

                font-size: 13px;

                padding: 10px;

            }

        }

    </style>

</head>


<body>


<div class="container">


    <!-- =========================
         JUDUL
         ========================= -->

    <div class="box">

        <h1>

            💌 Data Tamu Wedding

        </h1>

    </div>



    <!-- =========================
         TAMBAH TAMU
         ========================= -->

    <div class="box">

        <h2>

            + Tambah Tamu

        </h2>


        <form method="POST">

            <label>

                Nama Tamu

            </label>


            <input
                type="text"
                name="nama"
                placeholder="Contoh: Zahra"
                required
            >


            <button type="submit">

                + TAMBAH TAMU

            </button>

        </form>


        <?php if ($pesan != "") { ?>

            <div class="pesan">

                <?= htmlspecialchars($pesan) ?>

            </div>

        <?php } ?>

    </div>



    <!-- =========================
         DAFTAR TAMU
         ========================= -->

    <div class="box">

        <h2>

            👥 Daftar Tamu

        </h2>


        <div class="table-wrapper">

            <table>

                <tr>

                    <th>
                        No
                    </th>

                    <th>
                        Nama
                    </th>

                    <th>
                        Kode Tamu
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        QR
                    </th>

                </tr>


                <?php

                $no = 1;

                while (
                    $tamu = mysqli_fetch_assoc(
                        $data_tamu
                    )
                ) {

                ?>

                    <tr>

                        <td>

                            <?= $no++ ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $tamu["nama"]
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $tamu["kode_tamu"]
                            ) ?>

                        </td>


                        <td>

                            <?php if (
                                $tamu["status"]
                                == "Sudah Hadir"
                            ) { ?>

                                <span class="hadir">

                                    ✓ Sudah Hadir

                                </span>

                            <?php } else { ?>

                                <span class="belum">

                                    ○ Belum Hadir

                                </span>

                            <?php } ?>

                        </td>


                        <td>

                            <!--
                            ==========================================
                            SUDAH DIGANTI DARI:

                            qr_tamu.php

                            MENJADI:

                            qr_baru.php
                            ==========================================
                            -->

                            <a
                                href="qr_baru.php?kode=<?= urlencode($tamu["kode_tamu"]) ?>"
                                class="btn-qr"
                            >

                                📱 Lihat QR

                            </a>

                        </td>

                    </tr>

                <?php } ?>


            </table>

        </div>

    </div>


</div>


</body>

</html>