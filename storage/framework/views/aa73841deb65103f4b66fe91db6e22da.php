
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #000000;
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
            width: 50px;
            height: 50px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 6px;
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

        .nav-menu a:hover,
        .nav-menu a.active {
            background-color: #2c4c28;
        }

        /* Container */
        .container {
            max-width: 1150px;
            margin: 25px auto;
            padding: 0 20px;
        }

        /* Kotak Hijau */
        .green-board {
            background-color: #166c0c;
            min-height: 550px;
            padding: 40px 45px;
        }

        /* Judul */
        .profile-title {
            font-size: 24px;
            margin-bottom: 35px;
            color: black;
            text-transform: lowercase;
        }

        /* Isi Profil */
        .profile-content {
            display: flex;
            align-items: center;
            gap: 50px;
            padding: 0 30px;
        }

        /* Foto Profil */
        .profile-photo {
            width: 180px;
            height: 180px;
            flex-shrink: 0;
            border-radius: 50%;
            overflow: hidden;
            background-color: #cccccc;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Informasi Profil */
        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 18px;
            flex: 1;
        }

        .info-item {
            display: grid;
            grid-template-columns: 90px 15px 1fr;
            align-items: start;
            font-size: 15px;
            color: black;
        }

        .info-item strong {
            font-weight: bold;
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

            .container {
                padding: 0 10px;
            }

            .green-board {
                padding: 30px 20px;
                min-height: 500px;
            }

            .profile-title {
                text-align: center;
            }

            .profile-content {
                flex-direction: column;
                gap: 30px;
                padding: 0;
            }

            .profile-photo {
                width: 160px;
                height: 160px;
            }

            .profile-info {
                width: 100%;
            }

            .info-item {
                grid-template-columns: 75px 10px 1fr;
                font-size: 13px;
                overflow-wrap: anywhere;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <a href="/" class="logo-circle">
            <img src="<?php echo e(asset("image/pplg.png")); ?>" alt="Logo PPLG">
        </a>

        <div class="nav-menu">
            <a href="/">Dashboard</a>
            <a href="/dataguru">data guru</a>
            <a href="/about" class="active">about</a>
        </div>

    </nav>

    <!-- Konten Utama -->
    <main class="container">

        <section class="green-board">

            <h2 class="profile-title">profil saya</h2>

            <div class="profile-content">

                <!-- Foto Profil -->
                <div class="profile-photo">
                    <img src="<?php echo e(asset("image/kacau pisann.png")); ?>"
                         alt="Foto Profil">
                </div>

                <!-- Informasi Profil -->
                <div class="profile-info">

                    <p class="info-item">
                        <strong>nama</strong>
                        <span>:</span>
                        <span>Muhammad Dzakwan Muwahid</span>
                    </p>

                    <p class="info-item">
                        <strong>kelas</strong>
                        <span>:</span>
                        <span>XI PPLG 1</span>
                    </p>

                    <p class="info-item">
                        <strong>sekolah</strong>
                        <span>:</span>
                        <span>SMK Negeri 4 Tasikmalaya</span>
                    </p>

                    <p class="info-item">
                        <strong>email</strong>
                        <span>:</span>
                        <span>muhammaddzakwanmuwahid9@gmail.com</span>
                    </p>

                </div>

            </div>

        </section>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/about.blade.php ENDPATH**/ ?>