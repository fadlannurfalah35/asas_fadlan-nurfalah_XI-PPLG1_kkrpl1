
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        header {
            background-color: #d3d3d3;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        header a {
            text-decoration: none;
            color: black;
            font-size: 18px;
        }
        header h3 {
            font-size: 16px;
            text-align: center;
        }
        
        main {
            flex: 1;
            width: 100%;
            max-width: 750px;
            margin: 25px auto;
            padding: 0 15px;
        }
        
        .profile-card {
            background-color: #bdbdbd;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-bottom: 15px;
        }
        .foto-profil {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }
        .profile-card h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .profile-card p {
            font-size: 13px;
            margin-bottom: 8px;
        }
        
        .deskripsi {
            margin-top: 10px;
        }
        
        .skill-container {
            display: flex;
            justify-content: space-around;
            margin-top: 25px;
        }
        .skill-container div {
            text-align: center;
            width: 45%;
        }
        .skill-container h4 {
            margin-bottom: 8px;
            font-size: 14px;
        }
        .skill-container p {
            line-height: 1.6;
        }
        /* CONTACT */
        .contact-card {
            background-color: #bdbdbd;
            border-radius: 15px;
            padding: 20px;
            align-items: center;
        }
        .contact-card h3 {
            font-size: 16px;
            margin-bottom: 20px;
            
        }
        .contact-card label {
            display: block;
            font-size: 12px;
            margin-bottom: 7px;
        }
        .contact-card input, .contact-card textarea {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            margin-bottom: 15px;
            outline: none;
        }
        .contact-card textarea {
            height: 90px;
            resize: vertical;
        }
        .contact-card button {
            background-color: #eeeeee;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        .contact-card button:hover {
            background-color: #333;
            color: white;
        }
        /* FOOTER */
        footer {
            background-color: black;
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 11px;
        }
        /* RESPONSIVE */
        @media (max-width: 600px) {
            main {
                margin: 15px auto;
            }
            header h3 {
                margin-right: 0;
                transform: none;
            }
            .skill-container {
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <a href="<?php echo e(url('/dashboard')); ?>">↩</a>
        <h3>Profil</h3>
        <div></div>
    </header>
    <main>

        <div class="profile-card">

            <img src="<?php echo e(asset('foto/gue.jpeg')); ?>" alt="Foto Profil" class="foto-profil">

            <h3>Fadlan Nurfalah</h3>
            <p>Web Developer</p>
            <p class="deskripsi">I Hate Chess</p>

            <div class="skill-container">

                <div>
                    <h4>KEAHLIAN :</h4>
                    <p>Berjalan</p>
                    <p>Mengetik</p>
                </div>

                <div>
                    <h4>Pengalaman :</h4>
                    <p>Berjalan</p>
                    <p>Mengetik</p>
                </div>

            </div>

        </div>

        <!-- CONTACT ME -->
        <div class="contact-card">

            <h3>Contact Me</h3>

            <form action="#" method="POST">

                <?php echo csrf_field(); ?>

                <label>Email :</label>
                <input type="email" name="email"
                    placeholder="Masukkan email">

                <label>Pesan :</label>
                <textarea name="pesan"
                    placeholder="Masukkan pesan"></textarea>

                <button type="submit">Kirim</button>

            </form>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        © 2026 fadlanXI. All rights reserved.
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\asas-fadlan-kkrpl\resources\views/portofolio/profil.blade.php ENDPATH**/ ?>