<?php
require 'function.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cekdatabase = mysqli_query($conn, "SELECT * FROM login WHERE email='$email' AND password='$password'");

    $hitung = mysqli_num_rows($cekdatabase);
    if($hitung > 0){
        $_SESSION['log'] = 'True';
        header('location:index.php');
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}

if(isset($_SESSION['log'])){
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - SmartMart</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- FontAwesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #121212;
            color: #eee;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            background-color: #1e1e1e;
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.7);
        }
        .form-floating > label {
            color: #bbb;
        }
        .form-control {
            background-color: #2a2a2a;
            border: 1px solid #444;
            color: #eee;
        }
        .form-control:focus {
            background-color: #3a3a3a;
            color: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgb(13 110 253 / 0.25);
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .error-message {
            color: #ff6b6b;
            font-weight: 600;
            margin-bottom: 1rem;
            text-align: center;
        }
        .card-header {
            background-color: #292929;
            border-bottom: 1px solid #444;
            color: #0d6efd;
            font-weight: 700;
            font-size: 1.5rem;
            text-align: center;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
    </style>
</head>
<body>
    <div class="card p-4" style="width: 360px;">
        <div class="card-header">
            <i class="fas fa-lock"></i> Login to SmartMart
        </div>
        <div class="card-body">
            <?php if(isset($error)) : ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post" autocomplete="off" novalidate>
                <div class="form-floating mb-3">
                    <input type="email" name="email" id="inputEmail" class="form-control" placeholder="name@example.com" required autofocus />
                    <label for="inputEmail">Email address</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Password" required />
                    <label for="inputPassword">Password</label>
                </div>
                <button class="btn btn-primary w-100 py-2" type="submit" name="login">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
