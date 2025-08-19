<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Konsumen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* Video background */
        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .container {
            display: flex;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 800px;
            max-width: 90%;
        }

        .left-section {
            background: linear-gradient(135deg, #80d6ff, #4fc3f7); /* Ganti warna biru tua ke biru muda */
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .left-section img {
            max-width: 100%;
            border-radius: 10px;
        }

        .right-section {
            flex: 1;
            padding: 40px;
        }

        h1 {
            color: #4fc3f7; /* Sesuaikan dengan warna biru muda */
            font-size: 24px;
            margin-bottom: 20px;
            text-transform: uppercase;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        form label {
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        form input {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s ease;
        }

        form input:focus {
            border-color: #80d6ff; /* Biru muda */
            box-shadow: 0 0 8px rgba(92, 107, 192, 0.5);
        }

        form button {
            padding: 12px;
            border: 2px solid transparent; /* Tombol transparan */
            background-color: transparent; /* Transparan */
            color: #4fc3f7; /* Biru muda */
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        form button:hover {
            background-color: #80d6ff; /* Biru muda saat hover */
            color: white; /* Teks berubah menjadi putih saat hover */
            border-color: #4fc3f7; /* Warna border saat hover */
        }

        .back-btn {
            margin-top: 15px;
            text-align: center;
            display: inline-block;
            padding: 10px 20px;
            background-color: transparent;
            color: #4fc3f7; /* Biru muda */
            border: 2px solid #4fc3f7; /* Border biru muda */
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            background-color: #80d6ff; /* Biru muda saat hover */
            color: white; /* Teks berubah menjadi putih saat hover */
        }

        .alert {
            background-color: #f44336;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .left-section {
                display: none; /* Gambar disembunyikan untuk perangkat kecil */
            }
        }
    </style>
</head>
<body>

    <!-- Video background -->
    <video autoplay muted loop class="video-background">
            <source src="<?= base_url('assets/video/backloginf.mp4') ?>" type="video/mp4">
            Your browser does not support the video tag.
    </video>

    <div class="container">
        <!-- Bagian Gambar -->
        <div class="left-section">
            <img src="<?= base_url('assets/img/img_properties/logo.jpg') ?>" alt="Login Image">
        </div>

        <!-- Bagian Form -->
        <div class="right-section">
            <h1>Login Konsumen</h1>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert"><?= $this->session->flashdata('error'); ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('konsumen/auth_login'); ?>">
                <label for="k_email">Email:</label>
                <input type="email" id="k_email" name="k_email" required>
                
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                
                <button type="submit" class="back-btn">Login</button>
                <a href="<?= base_url('home') ?>" class="back-btn">Kembali</a>
            </form>
            <div class="register-link">
                <p>Belum punya akun? <a href="<?= base_url('konsumen/register'); ?>">Daftar di sini</a></p>
            </div>
        </div>
    </div>

</body>
</html>
