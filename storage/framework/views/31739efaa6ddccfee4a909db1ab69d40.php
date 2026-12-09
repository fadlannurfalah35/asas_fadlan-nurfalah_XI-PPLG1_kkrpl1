<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: white;
        }
        h1{
            font-size: 28px;
            color: #ffffff;
        }
        .navbar {
            background-color: #376b3b;
        }
        .navbar a {
            color: white !important;
            text-decoration: none;
            font-size: 20px;
        }
        .dashboard {
            max-width: 80%;
            margin: 30px auto;
            padding: 0 15px;
        }
        .content {
            background: black;
            color: white;
            padding: 25px;
            border-radius: 15px;
            height: 45rem;
        }
        .logo {
            font-size: 65px;
            font-weight: bold;
            color: #19b8b1;
        }

        .content h3 {
            font-size: 25px;
            margin: 20px 0 30px 0;

        }
        .content p content li {
            font-size: 11px;
            line-height: 2;
        }
        .profil {
            background: #bdbdbd;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 15px;
        }
        .profil img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
        }
        .kontak {
            background: #bdbdbd;
            padding: 20px;
            border-radius: 12px;
        }
        .kontak input textarea {
            width: 100%;
            border: none;
            padding: 8px;
            margin: 7px 0 15px;
        }
        footer {
            background: black;
            color: white;
            text-align: center;
            padding: 13px;
            font-size: 10px;
            margin-top: 30px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <h1>Web Biodata</h1>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" name="dashboard" href="<?php echo e(route('dashboard')); ?>">DASHBOARD</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" name="guru"  href="<?php echo e(route('guru')); ?>">GURU</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" name="profil" href="<?php echo e(route('profil')); ?>">PROFIL</a>
                </li>
            </ul>
            <form method="POST"  action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-primary" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="dashboard" id="dashboard">

    <div class="content"><br><br>

        <div class="row align-items-center text-center">
            <div class="col-4">
                <img src="<?php echo e(asset('foto/logopplg.png')); ?>" alt="Logo" width="175" height="180">
            </div>

            <div class="col-8">
                <h3>
                    PENGEMBANGAN PERANGKAT LUNAK DAN GIM
                </h3>

                <p>
                    Kepala Jurusan : Taufik Hidayat<br>
                    Jumlah guru : 6<br>
                    Jumlah mapel : 6
                </p>
            </div>
        </div>
<br><br><br>
        <h1>Tentang Jurusan</h1>

        <p>
            Pengembangan Perangkat Lunak dan Gim, yaitu jurusan
            di Sekolah Menengah Kejuruan (SMK) yang mempelajari
            pemrograman, pembuatan, pengujian, dan pemeliharaan
            perangkat lunak, aplikasi, situs web, serta gim.
        </p>

        <br>
        
        <br>

        <h3>Materi yang Dipelajari</h3>

        <ul>
            <li>
                <b>Pemrograman (coding) dan algoritma:</b>
                Menulis kode untuk membuat aplikasi web,
                mobile, atau desktop.
            </li>

            <li>
                <b>Pengembangan gim:</b>
                Merancang dan membuat permainan digital.
            </li>

            <li>
                <b>Basis data (database) dan desain UI/UX:</b>
                Mengelola penyimpanan data serta merancang tampilan.
            </li>
            <li>
                <b>Pengujian dan pemeliharaan sistem:</b>
                Memastikan perangkat lunak berjalan lancar.
            </li>
        </ul>
    </div>
</div>
    
    <footer>
        &copy; 2026 FadlanXI. All rights reserved.
    </footer>
</body>
</html><?php /**PATH C:\laragon\www\asas-fadlan-kkrpl\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>