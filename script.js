function bukaUndangan() {

    const backsound =
        document.getElementById("backsound");

    if (backsound) {

        backsound.volume = 0.5;

        backsound.play().catch(function(error) {

            console.log(
                "Backsound belum dapat diputar."
            );

        });

    }


    const undangan =
        document.getElementById("undangan");

    if (undangan) {

        undangan.scrollIntoView({
            behavior: "smooth"
        });

    }

}


/* ================= COUNTDOWN ================= */

function jalankanCountdown() {

    const countdown =
        document.getElementById("countdown");

    if (!countdown) {
        return;
    }


    const tanggal =
        countdown.dataset.date;

    const waktu =
        countdown.dataset.time;


    const target =
        new Date(
            tanggal + "T" + waktu
        ).getTime();


    function updateCountdown() {

        const sekarang =
            new Date().getTime();


        const jarak =
            target - sekarang;


        if (jarak <= 0) {

            document.getElementById("days").textContent =
                "00";

            document.getElementById("hours").textContent =
                "00";

            document.getElementById("minutes").textContent =
                "00";

            document.getElementById("seconds").textContent =
                "00";

            return;

        }


        const hari =
            Math.floor(
                jarak /
                (1000 * 60 * 60 * 24)
            );


        const jam =
            Math.floor(
                (jarak /
                (1000 * 60 * 60)) % 24
            );


        const menit =
            Math.floor(
                (jarak /
                (1000 * 60)) % 60
            );


        const detik =
            Math.floor(
                (jarak / 1000) % 60
            );


        document.getElementById("days").textContent =
            String(hari).padStart(2, "0");


        document.getElementById("hours").textContent =
            String(jam).padStart(2, "0");


        document.getElementById("minutes").textContent =
            String(menit).padStart(2, "0");


        document.getElementById("seconds").textContent =
            String(detik).padStart(2, "0");

    }


    updateCountdown();

    setInterval(
        updateCountdown,
        1000
    );

}


document.addEventListener(
    "DOMContentLoaded",
    function() {

        jalankanCountdown();

    }
);