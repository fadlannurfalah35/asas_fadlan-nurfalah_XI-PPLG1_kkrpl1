<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: white;
    }
    .navbar {
        display: flex;
        align-items: center;
        background-color: #D9D9D9;
        padding: 8px;
        gap: 30rem;
    }
    .back {
        width: 8%;
        height: 16%;
        border-radius: 10px;
        font-size: 17px;
    }
    .back a{
        text-decoration: none;
        color: black;
    }
    .p{
        color: rgb(0, 0, 0);
        font-size: 20px;
        margin-left: 10px;
        font-style: bold;
    }
    .container {
        display: flex;
    flex-direction: row;
    justify-content: center;
    align-items: stretch;
    gap: 20px;
    padding: 30px;
    flex-wrap: wrap;

    }
    .card {
        background-color: #7e7e7e;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
    }
</style>
</head>
<body>
    <nav class="navbar">
        <div class="back" >
            <a href="<?php echo e(route('dashboard')); ?>"> < Kembali</a>
        </div>
        <p class="p">Guru</p>
    </nav>

    <div class="container">
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/vergil.jpg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: Pa adi</p>
            <p>Konsentrasi Keahlian: Matematika</p>
            <p>nip: 081234567890</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/dante.jpg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: pa Bintang</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/vergil.jpg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: pa andi</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/juvia.jpeg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: Bu suminar</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/erza.jpeg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: BU lisye</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/vergil.jpg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: Pa Deni</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/joko.jpeg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: Jokowi</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
        <div class="card">
            <div> <img src="<?php echo e(asset('foto/wowo.jpeg')); ?>" width="200" height="150" style="border-radius: 20%;"> </div>
            <p>Nama Guru: Prabowo</p>
            <p>nip: 081234567890</p>
            <p>Konsentrasi Keahlian: Figma</p>
        </div>
    </div>
</div>
</body>
</html><?php /**PATH C:\laragon\www\asas-fadlan-kkrpl\resources\views/portofolio/guru.blade.php ENDPATH**/ ?>