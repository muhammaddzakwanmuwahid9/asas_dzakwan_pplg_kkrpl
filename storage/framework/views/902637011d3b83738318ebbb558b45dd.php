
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

        /* Container Utama */
        .container {
            max-width: 1150px;
            margin: 25px auto;
            padding: 0 20px;
        }

        /* Judul Halaman */
        .page-title-box {
            background-color: #d9d9d9;
            padding: 15px 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: lowercase;
        }

        /* Kotak Tabel */
        .table-wrapper {
            background-color: #166c0c;
            padding: 35px 40px;
        }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 18px;
        }

        th, td {
            background-color: white;
            padding: 16px 25px;
            text-align: left;
            font-size: 18px;
            font-weight: bold;
            color: black;
        }

        th:first-child,
        td:first-child {
            width: 120px;
            text-align: center;
            border-right: 2px solid #166c0c;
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

            .table-wrapper {
                padding: 20px 10px;
                overflow-x: auto;
            }

            table {
                min-width: 500px;
            }

            th, td {
                padding: 12px 15px;
                font-size: 15px;
            }

            th:first-child,
            td:first-child {
                width: 70px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">

        <a href="/" class="logo-circle">
            <img src="<?php echo e(asset('image/pplg.png')); ?>" alt="Logo PPLG">
        </a>

        <div class="nav-menu">
            <a href="/">Dashboard</a>
            <a href="/dataguru" class="active">Data Guru</a>
            <a href="/about">About</a>
        </div>

    </nav>

    <!-- Konten Utama -->
    <main class="container">

        <!-- Judul -->
        <div class="page-title-box">
            Data Guru
        </div>

        <!-- Tabel Data Guru -->
        <section class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1.</td>
                        <td>Pak Deni</td>
                        <td>Database</td>
                    </tr>

                    <tr>
                        <td>2.</td>
                        <td>Pak Bintang</td>
                        <td>Laravel</td>
                    </tr>

                    <tr>
                        <td>3.</td>
                        <td>Pak Andi</td>
                        <td>Figma</td>
                    </tr>

                    <tr>
                        <td>4.</td>
                        <td>Pak Adi</td>
                        <td>CSS</td>
                    </tr>

                    <tr>
                        <td>5.</td>
                        <td>Ibu Suminar</td>
                        <td>BRD</td>
                    </tr>

                </tbody>

            </table>

        </section>

    </main>

</body>
</html>
<?php /**PATH C:\laragon\www\asas_m.dzakwan.m_xipplg1_kkrpl\resources\views/dataguru.blade.php ENDPATH**/ ?>