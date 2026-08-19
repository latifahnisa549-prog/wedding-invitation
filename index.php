<?php
include "koneksi.php";

$pengantin = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM pengantin LIMIT 1")
);

$acara = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM acara LIMIT 1")
);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Taqlim & Yaya Wedding</title>

    <link rel="stylesheet" href="style.css">

</head>


<body>


<!-- ================= BACKSOUND ================= -->

<audio id="backsound" loop>
    <source src="backsound.mp3" type="audio/mpeg">
</audio>



<!-- ================= COVER ================= -->

<section class="cover">

    <div class="cover-content">

        <p class="pre-title">
            THE WEDDING OF
        </p>

        <h1>
            Taqlim
            <span>&</span>
            Yaya
        </h1>


        <?php if ($acara) { ?>

            <p class="cover-date">

                <?= date(
                    "d • m • Y",
                    strtotime($acara['tanggal'])
                ) ?>

            </p>

        <?php } ?>


        <button
            class="open-button"
            onclick="bukaUndangan()"
        >

            💌 Buka Undangan

        </button>

    </div>

</section>



<!-- ================= ISI UNDANGAN ================= -->

<main id="undangan">



<!-- ================= PEMBUKA ================= -->

<section class="opening">

    <div class="ornament">
        ❀
    </div>


    <p class="section-label">
        ASSALAMU'ALAIKUM
    </p>


    <h2>
        Warahmatullahi Wabarakatuh
    </h2>


    <p>

        Dengan memohon rahmat dan ridho Allah SWT,
        kami bermaksud mengundang Bapak/Ibu/Saudara/i
        untuk hadir dalam acara pernikahan kami.

    </p>

</section>



<!-- ================= MEMPELAI ================= -->

<section class="section">

    <p class="section-label">
        THE BRIDE & GROOM
    </p>


    <h2>
        Mempelai
    </h2>


    <div class="divider"></div>


    <div class="couple">


        <!-- MEMPELAI PRIA -->

        <div class="couple-card">

            <div class="photo-circle">

                <img
                    src="taqlim.jpeg"
                    alt="Taqlim"
                >

            </div>


            <h3>
                Taqlim
            </h3>


            <p>
                Putra dari
            </p>


            <?php if (
                $pengantin &&
                isset($pengantin['orang_tua_pria'])
            ) { ?>

                <strong>

                    <?= htmlspecialchars(
                        $pengantin['orang_tua_pria']
                    ) ?>

                </strong>

            <?php } ?>

        </div>



        <div class="and">
            &
        </div>



        <!-- MEMPELAI WANITA -->

        <div class="couple-card">

            <div class="photo-circle">

                <img
                    src="yaya.jpeg"
                    alt="Yaya"
                >

            </div>


            <h3>
                Yaya
            </h3>


            <p>
                Putri dari
            </p>


            <?php if (
                $pengantin &&
                isset($pengantin['orang_tua_wanita'])
            ) { ?>

                <strong>

                    <?= htmlspecialchars(
                        $pengantin['orang_tua_wanita']
                    ) ?>

                </strong>

            <?php } ?>

        </div>


    </div>

</section>



<!-- ================= COUNTDOWN ================= -->

<section class="countdown-section">

    <p class="section-label">
        SAVE THE DATE
    </p>


    <h2>
        Menuju Hari Bahagia
    </h2>


    <div class="divider"></div>


    <?php if ($acara) { ?>

        <div
            id="countdown"
            data-date="<?= htmlspecialchars(
                $acara['tanggal']
            ) ?>"
            data-time="<?= htmlspecialchars(
                $acara['waktu_resepsi']
            ) ?>"
        >

            <div class="count-card">

                <span id="days">
                    00
                </span>

                <small>
                    Hari
                </small>

            </div>


            <div class="count-card">

                <span id="hours">
                    00
                </span>

                <small>
                    Jam
                </small>

            </div>


            <div class="count-card">

                <span id="minutes">
                    00
                </span>

                <small>
                    Menit
                </small>

            </div>


            <div class="count-card">

                <span id="seconds">
                    00
                </span>

                <small>
                    Detik
                </small>

            </div>

        </div>

    <?php } ?>

</section>



<!-- ================= DETAIL ACARA ================= -->

<section class="section">

    <p class="section-label">
        WEDDING EVENT
    </p>


    <h2>
        Detail Acara
    </h2>


    <div class="divider"></div>


    <?php if ($acara) { ?>


        <div class="events">


            <!-- AKAD -->

            <div class="event-card">

                <div class="event-icon">
                    💍
                </div>


                <h3>
                    Akad Nikah
                </h3>


                <p class="event-date">

                    <?= date(
                        "d F Y",
                        strtotime($acara['tanggal'])
                    ) ?>

                </p>


                <p>

                    <?= date(
                        "H:i",
                        strtotime($acara['waktu_akad'])
                    ) ?>

                    WIB

                </p>

            </div>



            <!-- RESEPSI -->

            <div class="event-card">

                <div class="event-icon">
                    🌸
                </div>


                <h3>
                    Resepsi
                </h3>


                <p class="event-date">

                    <?= date(
                        "d F Y",
                        strtotime($acara['tanggal'])
                    ) ?>

                </p>


                <p>

                    <?= date(
                        "H:i",
                        strtotime($acara['waktu_resepsi'])
                    ) ?>

                    WIB

                </p>

            </div>


        </div>



        <!-- LOKASI -->

        <div class="location-card">

            <div class="event-icon">
                📍
            </div>


            <h3>

                <?= htmlspecialchars(
                    $acara['lokasi']
                ) ?>

            </h3>


            <p>

                <?= nl2br(
                    htmlspecialchars(
                        $acara['alamat']
                    )
                ) ?>

            </p>


            <?php if (
                !empty($acara['maps_link'])
            ) { ?>

                <a
                    href="<?= htmlspecialchars(
                        $acara['maps_link']
                    ) ?>"
                    target="_blank"
                    class="maps-button"
                >

                    📍 Buka Google Maps

                </a>

            <?php } ?>


        </div>


    <?php } ?>

</section>



<!-- ================= MOMENTS ================= -->

<section class="section gallery-section">

    <p class="section-label">
        OUR MOMENTS
    </p>


    <h2>
        Kisah Kami
    </h2>


    <div class="divider"></div>


    <p class="gallery-description">

        Beberapa momen indah yang menjadi bagian
        dari perjalanan kami.

    </p>


    <div class="gallery">


        <div class="gallery-item">

            <img
                src="moment1.jpeg"
                alt="Moment 1"
            >

        </div>


        <div class="gallery-item">

            <img
                src="moment2.jpeg"
                alt="Moment 2"
            >

        </div>


        <div class="gallery-item">

            <img
                src="moment3.jpeg"
                alt="Moment 3"
            >

        </div>


        <div class="gallery-item">

            <img
                src="moment4.jpeg"
                alt="Moment 4"
            >

        </div>


        <div class="gallery-item">

            <img
                src="moment5.jpeg"
                alt="Moment 5"
            >

        </div>


        <div class="gallery-item">

            <img
                src="moment6.jpeg"
                alt="Moment 6"
            >

        </div>


    </div>

</section>



<!-- ================= PENUTUP ================= -->

<section class="closing">


    <div class="ornament">
        ❀
    </div>


    <p class="section-label">
        THANK YOU
    </p>


    <h2>
        Terima Kasih
    </h2>


    <p>

        Merupakan suatu kehormatan dan kebahagiaan
        bagi kami apabila Bapak/Ibu/Saudara/i
        berkenan hadir dan memberikan doa restu
        pada hari bahagia kami.

    </p>


    <h3>
        Taqlim & Yaya
    </h3>


</section>



<!-- ================= CHECK-IN TAMU ================= -->

<section class="checkin-section">


    <div class="checkin-box">


        <div class="checkin-icon">
            💍
        </div>


        <p class="section-label">
            KONFIRMASI KEHADIRAN
        </p>


        <h2>
            Hadir di Hari Bahagia Kami?
        </h2>


        <div class="divider"></div>


        <p class="checkin-text">

            Kehadiran Anda merupakan kebahagiaan
            bagi kami. Silakan melakukan konfirmasi
            kehadiran melalui tombol di bawah ini.

        </p>


        <!--
        ============================================================
        LINK SUDAH DIUBAH:
        checkin.php
        menjadi
        checkin_again.php
        ============================================================
        -->

        <a
            href="checkin_again.php"
            class="checkin-button"
        >

            ✓ KONFIRMASI KEHADIRAN

        </a>


    </div>


</section>



</main>



<!-- ================= JAVASCRIPT ================= -->

<script src="script.js"></script>


</body>

</html>