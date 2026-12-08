
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - Pengembangan Perangkat Lunak dan Gim</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #ffffff;
        }

        /* Navbar */
        .navbar {
            background-color: #1b3818;
            height: 75px;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-circle {
            width: 48px;
            height: 48px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
        }

        .nav-menu a {
            background-color: #0e170d;
            color: white;
            text-decoration: none;
            padding: 8px 24px;
            font-size: 14px;
            border-radius: 2px;
            transition: 0.3s;
        }

        .nav-menu a:hover {
            background-color: #2c4c28;
        }

        /* Container */
        .container {
            max-width: 1150px;
            margin: 25px auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .hero-box {
            background-color: #166c0c;
            padding: 35px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            position: relative;
            min-height: 280px;
        }

        .hero-logo {
            flex-shrink: 0;
            width: 180px;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-logo img {
            width: 160px;
            height: 160px;
            object-fit: contain;
        }

        .hero-content {
            flex: 1;
            font-size: 14px;
            line-height: 1.5;
            padding-right: 80px;
        }

        .btn-next {
            position: absolute;
            bottom: 30px;
            right: 40px;
            background-color: #d9d9d9;
            color: black;
            padding: 8px 18px;
            font-size: 13px;
            text-decoration: none;
            border-radius: 2px;
        }

        .btn-next:hover {
            background-color: #bfbfbf;
        }

        /* Kartu Foto */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 25px;
        }

        .card {
            background-color: #166c0c;
            padding: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 300px;
            border-radius: 3px;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
            margin-bottom: 15px;
            border-radius: 3px;
        }

        .card p {
            width: 100%;
            font-size: 13px;
            line-height: 1.5;
            text-align: left;
        }

        /* Responsive */
        @media (max-width: 768px) {

            .navbar {
                padding: 0 15px;
            }

            .nav-menu {
                gap: 8px;
            }

            .nav-menu a {
                padding: 8px 10px;
                font-size: 11px;
            }

            .hero-box {
                flex-direction: column;
                text-align: center;
                padding-bottom: 75px;
            }

            .hero-content {
                padding-right: 0;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .card img {
                height: 220px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <div class="logo-circle">
            <img src="<?php echo e(asset("image/pplg.png")); ?>" alt="Logo PPLG">
        </div>

        <div class="nav-menu">
            <a href="/">Dashboard</a>
            <a href="/dataguru">Data Guru</a>
            <a href="/">About</a>
        </div>

    </nav>

    <!-- Konten Utama -->
    <main class="container">

        <!-- Hero Section -->
        <section class="hero-box">

            <div class="hero-logo">
                <img src="<?php echo e(asset("image/pplg.png")); ?>" alt="Logo PPLG">
            </div>

            <div class="hero-content">
                <p>
                    PPLG adalah singkatan dari Pengembangan Perangkat
                    Lunak dan Gim, yaitu salah satu program keahlian
                    di Sekolah Menengah Kejuruan (SMK) yang berfokus
                    pada pembuatan, pengelolaan, dan pengembangan
                    software.

                    Nama jurusan ini merupakan pembaruan dari istilah
                    <strong>Rekayasa Perangkat Lunak (RPL).</strong>
                </p>
            </div>

            <a href="#informasi" class="btn-next">
                Selanjutnya
            </a>

        </section>

        <!-- Tiga Kartu Foto -->
        <section class="cards-grid" id="informasi">

            <!-- Foto 1 -->
            <div class="card">

                <img src="<?php echo e(asset("image/lab komputer.png")); ?>"
                     alt="Lab Komputer PPLG">

                <p>
                    Disini di lab ini kita belajar bahasa pemrograman
                    atau coding di lab RPS ini.
                </p>

            </div>

            <!-- Foto 2 -->
            <div class="card">

                <img src="<?php echo e(asset("image/rps.png")); ?>"
                     alt="Gedung RPS">

                <p>
                    Disini juga ada beberapa tipe PPLG yaitu:<br>
                    1. Software yang berfokus pada pengembangan website.<br>
                    2. Pengembangan game.
                </p>

            </div>

            <!-- Foto 3 -->
            <div class="card">

                <img src="<?php echo e(asset("image/sgd.png")); ?>"
                     alt="Gedung SGDL">

                <p>
                    Ruangan belajar PPLG itu ada 2 gedung yaitu:<br>
                    1. RPS yang digunakan untuk belajar coding kelas 11-12.<br>
                    2. SGDL yang digunakan kelas 10 untuk belajar dasar coding.
                </p>

            </div>

        </section>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>