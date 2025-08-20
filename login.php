<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login - sistem informasi beasiswa</title>

    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
    .img-logo {
        max-height: 160px;
        margin-bottom: 20px;
    }
    .alert-custom {
        color: red;
        font-size: 14px;
        margin-top: 5px;
    }
    </style>
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <img src="assets/img/logo.png" alt="logo aplikasi" class="img-logo">
                                        <h1 class="h4 text-gray-900 mb-4">Login Aplikasi Pendaftaran</h1>
                                        <h1 class="h4 text-gray-900 mb-4"><b>YAYASAN HIMNAS</b></h1>

                                        <?php 
                                        session_start();
                                        if(isset($_SESSION['pesan_registrasi'])) { ?>
                                        <div class="alert alert-success">
                                            <?= $_SESSION['pesan_registrasi']?>
                                        </div>
                                        <?php } 
                                        if(isset($_SESSION['login_error'])) { ?>
                                        <div class="alert alert-danger">
                                            <?= $_SESSION['login_error'] ?>
                                        </div>
                                        <?php } 
                                        session_destroy();
                                        ?>
                                    </div>
                                    <form class="user" action="login_control.php" method="POST" onsubmit="return validateForm()">
                                        <div class="form-group">
                                            <input type="email" name="username" class="form-control form-control-user" id="username" placeholder="Masukkan email...">
                                            <div id="emailWarning" class="alert-custom"></div>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user" id="password" placeholder="Password">
                                            <div id="passwordWarning" class="alert-custom"></div>
                                        </div>
                                        <div class="form-group">
                                            <input type="checkbox" id="showPassword">
                                            <label for="showPassword">Tampilkan Password</label>
                                        </div>
                                        <button type="submit" name="btn_login" value="login" class="btn btn-primary btn-user btn-block">
                                            Login
                                        </button>
                                    </form>
                                    <script>
                                        document.getElementById("showPassword").addEventListener("change", function() {
                                            let passwordField = document.getElementById("password");
                                            passwordField.type = this.checked ? "text" : "password";
                                        });

                                        function validateForm() {
                                            let username = document.getElementById("username").value.trim();
                                            let password = document.getElementById("password").value.trim();
                                            let emailWarning = document.getElementById("emailWarning");
                                            let passwordWarning = document.getElementById("passwordWarning");
                                            
                                            emailWarning.innerText = "";
                                            passwordWarning.innerText = "";
                                            
                                            let isValid = true;
                                            
                                            if (username === "") {
                                                emailWarning.innerText = "Harap masukkan email.";
                                                isValid = false;
                                            }
                                            if (password === "") {
                                                passwordWarning.innerText = "Harap masukkan password.";
                                                isValid = false;
                                            }
                                            return isValid;
                                        }
                                    </script>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="registrasi.php">Registrasi akun</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="assets/js/sb-admin-2.min.js"></script>
</body>
</html>
