<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Profil Saya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #166c0c; /* Latar belakang hijau penuh sesuai Figma */
            color: #000000;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
        }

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

        .nav-menu a:hover, .nav-menu a.active {
            background-color: #2c4c28;
        }

        /* Konten Utama Profil */
        .profile-container {
            max-width: 1000px;
            width: 100%;
            margin: 60px auto;
            padding: 0 40px;
        }

        .profile-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 60px;
        }

        /* Bagian Kiri: Judul & Foto Bulat */
        .profile-left {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
        }

        .profile-left h2 {
            font-size: 20px;
            font-weight: bold;
            color: #000000;
            text-transform: lowercase;
        }

        .profile-photo {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #cccccc;
        }

        /* Bagian Kanan: Biodata */
        .profile-right {
            margin-top: 85px; /* Menyejajarkan teks dengan bagian tengah foto */
        }

        .bio-table {
            border-collapse: collapse;
        }

        .bio-table td {
            padding: 12px 0;
            font-size: 16px;
            font-weight: bold;
            color: #000000;
            vertical-align: top;
        }

        .bio-table td.label {
            width: 110px;
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            .profile-wrapper {
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }
            .profile-right {
                margin-top: 0;
            }
            .bio-table td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <!-- Bagian Navigasi (Sesuaikan href dengan route di web.php milikmu) -->
    <nav class="navbar">
        <div class="logo-circle">
            <div class="logo-p"></div>
        </div>
        <div class="nav-menu">
            <a href="<?php echo e(url('/')); ?>">Dashboard</a>
            <a href="<?php echo e(url('/dataguru')); ?>">data guru</a>
            <a href="<?php echo e(url('/about')); ?>" class="active">about</a>
        </div>
    </nav>

    <!-- Konten Profil -->
    <main class="profile-container">
        <div class="profile-wrapper">
            
            <!-- Sisi Kiri: Tulisan "profil saya" & Foto Bulat -->
            <div class="profile-left">
                <h2>profil saya</h2>
                <!-- Simpan foto profil di folder public/images/profil.jpg -->
                <img src="<?php echo e(asset('images/profil.jpg')); ?>" alt="Foto Profil" class="profile-photo">
            </div>

            <!-- Sisi Kanan: Detail Biodata -->
            <div class="profile-right">
                <table class="bio-table">
                    <tr>
                        <td class="label">nama:</td>
                        <td>Muhammad dzakwan muwahid</td>
                    </tr>
                    <tr>
                        <td class="label">kelas:</td>
                        <td>XI PPLG 1</td>
                    </tr>
                    <tr>
                        <td class="label">sekolah:</td>
                        <td>smk negeri 4 tasikmalaya</td>
                    </tr>
                    <tr>
                        <td class="label">email:</td>
                        <td>muhammaddzakwanmuwahid9@gmail.com</td>
                    </tr>
                </table>
            </div>

        </div>
    </main>

</body>
</html><?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/about.blade.php ENDPATH**/ ?>