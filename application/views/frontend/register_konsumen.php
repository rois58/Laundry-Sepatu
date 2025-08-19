<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Konsumen</title>
    <style>
        /* Basic styling for the page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            overflow: hidden;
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
            width: 70%; /* Lebar kontainer lebih sempit */
            max-width: 900px; /* Batas maksimal lebar */
            height: 80%; /* Mengurangi tinggi kontainer */
            overflow: hidden;
        }

        .left-section {
            background: linear-gradient(135deg, #80d6ff, #4fc3f7);
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .left-section img {
            max-width: 90%; /* Membatasi gambar agar tidak terlalu besar */
            border-radius: 10px;
        }

        .right-section {
            flex: 1;
            padding: 20px;
            overflow-y: auto; /* Untuk mencegah overflow konten */
        }

        h1 {
            color: #4fc3f7;
            font-size: 22px; /* Mengurangi ukuran font */
            margin-bottom: 20px;
            text-transform: uppercase;
            text-align: center;
        }

        form {
            display: flex;
            flex-direction: column;
            max-height: 400px; /* Membatasi tinggi form */
            overflow-y: auto; /* Scrollable form jika konten terlalu panjang */
        }

        form label {
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        form input, form textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.3s ease;
        }
        
        


        form input:focus, form textarea:focus {
            border-color: #80d6ff;
            box-shadow: 0 0 8px rgba(92, 107, 192, 0.5);
        }



        form button {
            padding: 12px;
            border: 2px solid transparent;
            background-color: transparent;
            color: #4fc3f7;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        form button:hover {
            background-color: #80d6ff;
            color: white;
            border-color: #4fc3f7;
        }

        .alert {
            background-color: #f44336;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .back-btn {
            margin-top: 15px;
            text-align: center;
            display: inline-block;
            padding: 10px 20px;
            background-color: transparent;
            color: #4fc3f7;
            border: 2px solid #4fc3f7;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .back-btn:hover {
            background-color: #80d6ff;
            color: white;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                width: 90%;
                height: auto;
            }

            .left-section {
                display: none; /* Hide image on smaller devices */
            }

            form {
                max-height: none; /* Allow form to expand vertically */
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
            <img src="<?= base_url('assets/img/img_properties/logo.jpg') ?>" alt="Register Image">
        </div>

        <!-- Bagian Form -->
        <div class="right-section">
            <h1>Register Konsumen</h1>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert"><?= $this->session->flashdata('error'); ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('konsumen/simpan_register'); ?>">
                <label>Nama:</label>
                <input type="text" name="nama_konsumen" required>
                
                <label>Email:</label>
                <input type="email" name="k_email" required>
                
                <label>Alamat:</label>
                <input type="text" name="alamat_konsumen" required></input>
                
                <label>No Telepon:</label>
                <input type="text" name="no_telp" required>
                
                <label>Password:</label>
                <input type="password" name="password" required>
                
                <label>Confirm Password:</label>
                <input type="password" name="confirm_password" required>
                
                <button type="submit">Register</button>
                <a href="<?= base_url('konsumen/login'); ?>" class="back-btn">Sudah punya akun? Login</a>
            </form>

        </div>
    </div>

</body>
</html>
