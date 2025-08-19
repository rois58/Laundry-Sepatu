<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registrasi</title>
    <!-- Custom fonts and styles -->
    <link href="<?= base_url() ?>assets/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url() ?>assets/admin/css/sb-admin-2.css" rel="stylesheet">
    <style>
        /* Custom style for form container */
        .card {
            background-color: rgba(255, 255, 255, 0.8); /* transparent white */
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }

        .form-group input {
            border-radius: 20px; /* Round edges for the input fields */
            border: 2px solid #5A9;
        }

        .btn-primary {
            background-color: #5A9;
            border-radius: 20px;
            padding: 12px 20px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #3f7f68; /* Darker shade for hover effect */
        }

        /* Adjust layout for mobile-first approach */
        .row {
            display: flex;
            justify-content: center;
        }

        .col-lg-6 {
            max-width: 500px; /* Limit width for form container */
            width: 100%;
        }

        /* Background image adjustments */
        body {
            background-image: url('<?= base_url(); ?>/assets/img/img_properties/Background_.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <!-- Only form section (no empty side) -->
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Create an Account</h1>
                                    </div>
                                    <form method="post" action="<?= base_url('Registrasi/register') ?>" class="user">
                                        <div class="form-group">
                                            <input type="text" name="username" class="form-control form-control-user"
                                                placeholder="Username" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user"
                                                placeholder="Email Address" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user"
                                                placeholder="Password" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="confirm_password" class="form-control form-control-user"
                                                placeholder="Confirm Password" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">Register</button>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="<?= base_url('panel') ?>">Already have an account? Login!</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url() ?>assets/admin/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url() ?>assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url() ?>assets/admin/js/sb-admin-2.min.js"></script>
</body>

</html>
