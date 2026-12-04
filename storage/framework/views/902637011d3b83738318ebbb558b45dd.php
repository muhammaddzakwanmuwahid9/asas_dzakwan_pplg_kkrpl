<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - PPLG</title>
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

        /* Navbar (Sama dengan halaman Dashboard) */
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

        /* Container Utama */
        .container {
            max-width: 1150px;
            margin: 25px auto;
            padding: 0 20px;
        }

        /* Header Judul Abu-abu di Atas */
        .page-title-box {
            background-color: #d9d9d9;
            padding: 15px 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: lowercase;
        }

        /* Kotak Hijau Pembungkus Tabel */
        .table-wrapper {
            background-color: #166c0c;
            padding: 35px 40px;
        }

        /* Styling Tabel Data Guru */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 18px; /* Memberi jarak antar baris seperti di Figma */
        }

        th, td {
            background-color: #ffffff;
            padding: 16px 25px;
            text-align: left;
            font-size: 18px;
            font-weight: bold;
            color: #000000;
        }

        /* Mengatur lebar kolom nomor */
        th:first-child, td:first-child {
            width: 120px;
            text-align: center;
        }

        /* Memberi garis pemisah vertikal tipis antara kolom No dan Nama */
        th:first-child, td:first-child {
            border-right: 2px solid #166c0c;
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            .table-wrapper {
                padding: 20px 15px;
            }
            th, td {
                padding: 12px 15px;
                font-size: 15px;
            }
            th:first-child, td:first-child {
                width: 70px;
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
            <a href="/dataguru" class="active">data guru</a>
            <a href="/about">about</a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container">
        
        <!-- Judul Halaman -->
        <div class="page-title-box">
            data guru
        </div>

        <!-- Kotak Hijau Isi Tabel -->
        <section class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>no</th>
                        <th>nama guru</th>
                        <th>mata pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1.</td>
                        <td>pak deni </td>
                        <td>database</td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td>pak bintang </td>
                        <td>laravel</td>
                    </tr>
                    <tr>
                        <td>3.</td>
                        <td>pak andi </td>
                        <td>figma</td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td>pak adi </td>
                        <td>css</td>
                    </tr>
                    <tr>
                        <td>5.</td>
                        <td>ibu suminar </td>
                        <td>brd</td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html><?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/dataguru.blade.php ENDPATH**/ ?>