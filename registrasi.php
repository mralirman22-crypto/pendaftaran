<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Registrasi - sistem informasi beasiswa</title>

    <!-- gambar title -->
    <link rel="icon" type="image/png" href="assets/img/logo.png">

    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
    .img-logo {
        max-height: 160px;
        margin-bottom: 20px;
    }
    .error-message {
        color: #e74a3b;
        font-size: 0.8rem;
        margin-top: 0.25rem;
    }
    .is-invalid {
        border-color: #e74a3b;
    }
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        display: none;
    }
    </style>
</head>

<body class="bg-gradient-primary">

    <!-- Notification Alert -->
    <div id="notification" class="notification alert alert-danger alert-dismissible fade show" role="alert">
        <span id="notificationText"></span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Registrasi Calon Mahasiswa!</h1>
                                    </div>
                                    <form class="user" action="registrasi_control.php" method="POST" onsubmit="return validateForm()">
                                        <div class="form-group">
                                            <label for="nama">Nama</label>
                                            <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Anda..." required>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label for="tempat_lahir">Tempat Lahir</label>
                                                <input type="text" name="tempat_lahir" class="form-control" id="tempat_lahir" placeholder="Tempat Lahir" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                                <input type="date" name="tanggal_lahir" class="form-control" id="tanggal_lahir" placeholder="Tanggal Lahir" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                                <div class="form-check">
                                                    <input type="radio" name="jenis_kelamin" value="L" class="form-check-input" id="laki" required>
                                                    <label for="laki" class="form-check-label">Laki-Laki</label>
                                                </div>
                                                <div class="form-check">
                                                    <input type="radio" name="jenis_kelamin" value="P" class="form-check-input" id="perempuan" required>
                                                    <label for="perempuan" class="form-check-label">Perempuan</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="agama">Agama</label>
                                                <select name="agama" id="agama" class="form-control" required>
                                                    <option value="">Pilih Agama</option>
                                                    <option value="islam">Islam</option>
                                                    <option value="kristen">Kristen</option>
                                                    <option value="katolik">Katolik</option>
                                                    <option value="budha">Budha</option>
                                                    <option value="hindru">Hindru</option>
                                                    <option value="konghucu">Konghucu</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="alamat">Alamat</label>
                                            <textarea name="alamat" id="alamat" class="form-control" required></textarea>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <label for="email">Email</label>
                                                <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                                                <div id="emailError" class="error-message"></div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="telepon">Telepon (Format: +62xxxxxxxxxx)</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">+62</span>
                                                    </div>
                                                    <input type="text" name="telepon" class="form-control" id="telepon" placeholder="8123456789" required>
                                                </div>
                                                <div id="teleponError" class="error-message"></div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                        <div class="col-md-6">
                                            <label for="password">Password</label>
                                            <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="ulangi_password">Ulangi Password</label>
                                            <input type="password" name="ulangi_password" class="form-control" id="ulangi_password" placeholder="Ulangi Password" required>
                                            <div id="passwordError" class="error-message"></div>
                                        </div>
                                        </div>

                                        <!-- Checkbox Tampilkan Password -->
                                        <div class="form-group">
                                            <input type="checkbox" id="showPassword">
                                            <label for="showPassword">Tampilkan Password</label>
                                        </div>

                                        <button name="btn_registrasi" value="simpan" class="btn btn-primary btn-user btn-block">
                                            Registrasi
                                        </button>

                                        <script>
                                            // Function to show notification
                                            function showNotification(message) {
                                                const notification = document.getElementById('notification');
                                                const notificationText = document.getElementById('notificationText');
                                                notificationText.textContent = message;
                                                notification.style.display = 'block';
                                                
                                                // Hide notification after 5 seconds
                                                setTimeout(() => {
                                                    notification.style.display = 'none';
                                                }, 5000);
                                            }

                                            // Toggle password visibility
                                            document.getElementById("showPassword").addEventListener("change", function() {
                                                let passwordField = document.getElementById("password");
                                                let passwordConfirmField = document.getElementById("ulangi_password");
                                                
                                                let type = this.checked ? "text" : "password";
                                                passwordField.type = type;
                                                passwordConfirmField.type = type;
                                            });

                                            // Email validation
                                            document.getElementById("email").addEventListener("input", function() {
                                                const email = this.value;
                                                const emailError = document.getElementById("emailError");
                                                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                                
                                                if (!emailRegex.test(email)) {
                                                    this.classList.add("is-invalid");
                                                    emailError.textContent = "Format email tidak valid (contoh: user@example.com)";
                                                } else {
                                                    this.classList.remove("is-invalid");
                                                    emailError.textContent = "";
                                                }
                                            });

                                            // Phone number validation
                                            document.getElementById("telepon").addEventListener("input", function() {
                                                const phone = this.value;
                                                const phoneError = document.getElementById("teleponError");
                                                // Validate: must be 9-12 digits after +62 (total 10-13 with +62)
                                                const phoneRegex = /^[0-9]{9,12}$/;
                                                
                                                if (!phoneRegex.test(phone)) {
                                                    this.classList.add("is-invalid");
                                                    phoneError.textContent = "Nomor harus 9-12 digit setelah +62 (contoh: +628123456789)";
                                                } else {
                                                    this.classList.remove("is-invalid");
                                                    phoneError.textContent = "";
                                                }
                                            });

                                            // Password confirmation validation
                                            document.getElementById("ulangi_password").addEventListener("input", function() {
                                                const password = document.getElementById("password").value;
                                                const confirmPassword = this.value;
                                                const passwordError = document.getElementById("passwordError");
                                                
                                                if (password !== confirmPassword) {
                                                    this.classList.add("is-invalid");
                                                    passwordError.textContent = "Password tidak cocok";
                                                } else {
                                                    this.classList.remove("is-invalid");
                                                    passwordError.textContent = "";
                                                }
                                            });

                                            // Form validation before submission
                                            function validateForm() {
                                                let isValid = true;
                                                let emptyFields = [];
                                                
                                                // Check all required fields
                                                const requiredFields = [
                                                    {id: 'nama', name: 'Nama'},
                                                    {id: 'tempat_lahir', name: 'Tempat Lahir'},
                                                    {id: 'tanggal_lahir', name: 'Tanggal Lahir'},
                                                    {id: 'email', name: 'Email'},
                                                    {id: 'telepon', name: 'Telepon'},
                                                    {id: 'password', name: 'Password'},
                                                    {id: 'ulangi_password', name: 'Ulangi Password'},
                                                    {id: 'alamat', name: 'Alamat'}
                                                ];
                                                
                                                // Check radio buttons
                                                const genderSelected = document.querySelector('input[name="jenis_kelamin"]:checked');
                                                if (!genderSelected) {
                                                    emptyFields.push('Jenis Kelamin');
                                                    isValid = false;
                                                }
                                                
                                                // Check select option
                                                const agamaSelected = document.getElementById('agama').value;
                                                if (!agamaSelected) {
                                                    emptyFields.push('Agama');
                                                    isValid = false;
                                                }
                                                
                                                // Check text fields
                                                requiredFields.forEach(field => {
                                                    const element = document.getElementById(field.id);
                                                    if (!element.value.trim()) {
                                                        element.classList.add('is-invalid');
                                                        emptyFields.push(field.name);
                                                        isValid = false;
                                                    } else {
                                                        element.classList.remove('is-invalid');
                                                    }
                                                });
                                                
                                                // Validate email
                                                const email = document.getElementById("email").value;
                                                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                                if (!emailRegex.test(email)) {
                                                    document.getElementById("email").classList.add("is-invalid");
                                                    document.getElementById("emailError").textContent = "Format email tidak valid";
                                                    if (!emptyFields.includes('Email')) {
                                                        emptyFields.push('Email (format salah)');
                                                    }
                                                    isValid = false;
                                                }
                                                
                                                // Validate phone
                                                const phone = document.getElementById("telepon").value;
                                                const phoneRegex = /^[0-9]{9,12}$/;
                                                if (!phoneRegex.test(phone)) {
                                                    document.getElementById("telepon").classList.add("is-invalid");
                                                    document.getElementById("teleponError").textContent = "Nomor harus 9-12 digit setelah +62";
                                                    if (!emptyFields.includes('Telepon')) {
                                                        emptyFields.push('Telepon (format salah)');
                                                    }
                                                    isValid = false;
                                                }
                                                
                                                // Validate password match
                                                const password = document.getElementById("password").value;
                                                const confirmPassword = document.getElementById("ulangi_password").value;
                                                if (password !== confirmPassword) {
                                                    document.getElementById("ulangi_password").classList.add("is-invalid");
                                                    document.getElementById("passwordError").textContent = "Password tidak cocok";
                                                    if (!emptyFields.includes('Password')) {
                                                        emptyFields.push('Password tidak cocok');
                                                    }
                                                    isValid = false;
                                                }
                                                
                                                // Show notification if there are empty fields
                                                if (emptyFields.length > 0) {
                                                    showNotification('Harap isi semua field yang diperlukan: ' + emptyFields.join(', '));
                                                }
                                                
                                                return isValid;
                                            }

                                            // Format phone number for submission
                                            document.querySelector('form').addEventListener('submit', function() {
                                                const phoneInput = document.getElementById('telepon');
                                                // Prepend +62 to the phone number before submission
                                                phoneInput.value = '+62' + phoneInput.value;
                                            });
                                        </script>

                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="login.php">Sudah Punya Akun ?Login!</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>