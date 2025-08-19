<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login Sistem</title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url()?>assets/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url()?>assets/admin/css/sb-admin-2.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background-image: url(<?= base_url(); ?>/assets/img/img_properties/Background_.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            font-family: 'Nunito', sans-serif;
        }

        .container {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            max-width: 400px;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .card .text-center h1 {
            color: #5A9;
            font-weight: 700;
        }

        .form-group input {
            border: 2px solid #5A9;
            border-radius: 20px;
        }

        .btn {
            background: linear-gradient(135deg, #58a 0%, #5a9 100%);
            color: white;
            font-weight: bold;
            border-radius: 20px;
        }

        .text-center p a {
            color: #5A9;
            font-weight: bold;
            text-decoration: none;
        }
    </style>

</head>

<body>

<div class="container">
    <div class="card o-hidden border-0 shadow-lg my-5">
        <div class="card-body">
            <div class="text-center">
                <h1 class="h4">Shoe' Laundry</h1>
                <h2 class="h5" style="color: #777;">Sign in</h2>
            </div>

            <!-- Flash message untuk error -->
            <?= $this->session->flashdata('info'); ?>

            <form method="post" action="<?= base_url('login') ?>" class="user">
                <div class="form-group">
                    <label for="login_input" style="color: #333;">
                        <i class="fas fa-fw fa-user"></i> Username atau Email
                    </label>
                    <input required type="text" autocomplete="off" id="login_input" class="form-control" name="login_input" placeholder="Enter Username or Email...">
                </div>
                <div class="form-group">
                    <label for="password" style="color: #333;">
                        <i class="fas fa-fw fa-lock"></i> Kata Sandi
                    </label>
                    <input required type="password" id="password" class="form-control" name="password" placeholder="Password">
                </div>
                <div class="form-group text-right">
                    <button type="submit" name="login" class="btn btn-user btn-block">
                        <i class="fas fa-fw fa-sign-in-alt"></i> Masuk
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <p style="color: #777;">Belum punya akun? <a href="<?= base_url('Registrasi') ?>">Sign Up</a></p>
            </div>
        </div>
    </div>
</div>


    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url() ?>assets/admin/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url() ?>assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url() ?>assets/admin/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url() ?>assets/admin/js/sb-admin-2.min.js"></script>

</body>

</html>
