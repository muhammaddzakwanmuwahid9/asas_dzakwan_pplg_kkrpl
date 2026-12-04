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
            background-color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Simulasi Logo P */
        .logo-p {
            width: 30px;
            height: 36px;
            background: linear-gradient(135deg, #27ae60, #2980b9);
            border-radius: 6px 18px 18px 6px;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
        }

        .nav-menu a {
            background-color: #0e170d;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 24px;
            font-size: 14px;
            border-radius: 2px;
            transition: background-color 0.3s;
        }

        .nav-menu a:hover {
            background-color: #2c4c28;
        }

        /* Container Utama */
        .container {
            max-width: 1150px;
            margin: 25px auto;
            padding: 0 20px;
        }

        /* Hero Section (Kotak Hijau Besar Atas) */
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

        /* Bentuk Logo P Besar di Hero */
        .big-p-shape {
            position: relative;
            width: 140px;
            height: 160px;
        }
        .big-p-stem {
            width: 45px;
            height: 160px;
            background: linear-gradient(to bottom, #6dd5ed, #2193b0);
            border-radius: 10px;
            position: absolute;
            left: 0;
        }
        .big-p-loop {
            width: 110px;
            height: 100px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            border-radius: 0 50px 50px 0;
            position: absolute;
            left: 30px;
            top: 0;
            opacity: 0.9;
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
            color: #000000;
            border: none;
            padding: 8px 18px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            border-radius: 2px;
        }

        .btn-next:hover {
            background-color: #bfbfbf;
        }

        /* Section 3 Kartu Bawah */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
            margin-top: 25px;
        }

        .card {
            background-color: #166c0c;
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 360px;
        }

        .card img {
            width: 100%;
            height: 165px;
            object-fit: cover;
            margin-bottom: 20px;
            background-color: #cccccc;
        }

        .card p {
            width: 100%;
            font-size: 13px;
            line-height: 1.45;
            text-align: left;
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            .hero-box {
                flex-direction: column;
                text-align: center;
                padding-bottom: 70px;
            }
            .hero-content {
                padding-right: 0;
            }
            .cards-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Bagian Navigasi -->
    <nav class="navbar">
        <div class="logo-circle">
            <div class="logo-p"></div>
        </div>
        <div class="nav-menu">
            <a href="/">Dashboard</a>
            <a href="/dataguru">data guru</a>
            <a href="/">about</a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container">
        
        <!-- Kotak Atas (Hero) -->
        <section class="hero-box">
            <div class="hero-logo">
                <!-- Ilustrasi Logo Huruf P -->
                <div class="big-p-shape">
                    <div class="big-p-loop"></div>
                    <div class="big-p-stem"></div>
                </div>
            </div>
            
            <div class="hero-content">
                <p>
                    pplg adalah singkatan dari Pengembangan Perangkat Lunak dan Gim, yaitu salah satu program keahlian di Sekolah Menengah Kejuruan (SMK) yang berfokus pada pembuatan, pengelolaan, dan pengembangan software. Nama jurusan ini merupakan pembaruan dari istilah <strong>Rekayasa Perangkat Lunak (RPL)</strong>. [1, 2, 3, 4]
                </p>
            </div>

            <a href="#" class="btn-next">selanjutnya</a>
        </section>

        <!-- Bagian 3 Kotak Bawah -->
        <section class="cards-grid">
            
            <!-- Kartu 1 -->
            <div class="card">
                <!-- Ganti src dengan nama file gambar lab kamu -->
                <img src="https://via.placeholder.com/300x165?text=Foto+Lab+RPS" alt="Lab RPS">
                <p>
                    disini di lab ini kita belajar bahasa pemograman atau coding di lab rps ini
                </p>
            </div>

            <!-- Kartu 2 -->
            <div class="card">
                <!-- Ganti src dengan nama file gambar gedung sekolah kamu -->
                <img src="https://via.placeholder.com/300x165?text=Foto+Gedung+Sekolah" alt="Gedung PPLG">
                <p>
                    disini juga ada beberapa tipe pplg yaitu:<br>
                    1.ada yang software yang ke pengembangan website<br>
                    2.ada juga ynag ke pengembangan game
                </p>
            </div>

            <!-- Kartu 3 -->
            <div class="card">
                <!-- Ganti src dengan nama file gambar ruangan belajar kamu -->
                <img src="https://via.placeholder.com/300x165?text=Foto+Ruang+Belajar" alt="Ruangan Belajar">
                <p>
                    ruangan belajar pplg itu ada 2 gedung yaitu:<br>
                    1.rps yang digunakan untuk belajar coding untuk kelas 11-12<br>
                    2.sgdl yang digunakan kelas 10 untuk belajar dasar coding
                </p>
            </div>

        </section>

    </main>

</body>
</html><?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>