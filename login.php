
<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SIAP SELAAWI</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f6fb;
            font-family: Arial, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .login-box {
            width: 100%;
            max-width: 390px;
            box-sizing: border-box;
            background: white;
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(30, 50, 80, 0.09);
            border: 1px solid #e8edf4;
        }

        .logo-kecamatan {
    width: 90px;
    height: 90px;
    object-fit: contain;
    display: block;
    margin: 0 auto 18px;
}

        .login-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 18px;
            border-radius: 13px;
            background: #eaf2ff;
            color: #2864b4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .login-box h2 {
            text-align: center;
            color: #18385e;
            font-size: 23px;
            margin: 0 0 9px;
        }

        .login-description {
            text-align: center;
            color: #7b8798;
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 25px;
        }

        .login-box form {
            margin: 0;
        }

        .login-box label {
            display: block;
            color: #34445a;
            font-size: 13px;
            font-weight: 600;
            margin: 15px 0 8px;
        }

        .login-box input {
            width: 100%;
            height: 44px;
            box-sizing: border-box;
            padding: 0 13px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: #fff;
            margin: 0;
        }

        .login-box input:focus {
            border-color: #3979cb;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 42px;
        }

        .password-box i {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #8995a5;
            cursor: pointer;
        }

        .login-box button {
            width: 100%;
            height: 45px;
            margin-top: 24px;
            border: none;
            border-radius: 7px;
            background: #2864b4;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .login-box button:hover {
            background: #1d4f94;
        }

        .login-error {
            color: #d64e4e;
            background: #fff0f0;
            padding: 10px;
            border-radius: 6px;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 26px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">
    <div class="login-box">

       <img src="assets/logokec.png"
     alt="Logo Kecamatan Selaawi"
     class="logo-kecamatan">

        <h2>Login Admin</h2>

        <p class="login-description">
            Silakan masuk untuk mengelola data surat SIAP SELAAWI.
        </p>

        <?php if (isset($_GET['error'])): ?>
            <p class="login-error">Username atau password salah!</p>
        <?php endif; ?>

        <form action="cek_login.php" method="POST">

            <label>Username</label>
            <input type="text" name="username"
                   placeholder="Masukkan username" required>

            <label>Password</label>
            <div class="password-box">
                <input type="password" name="password"
                       id="password"
                       placeholder="Masukkan password" required>

                <i class="fa-solid fa-eye" id="togglePassword"></i>
            </div>

            <button type="submit" name="login">
                Masuk ke Dashboard <i class="fa-solid fa-arrow-right"></i>
            </button>

        </form>
    </div>
</div>

<script>
const toggle = document.getElementById('togglePassword');
const password = document.getElementById('password');

toggle.addEventListener('click', function () {
    const terlihat = password.type === 'password';
    password.type = terlihat ? 'text' : 'password';

    toggle.classList.toggle('fa-eye');
    toggle.classList.toggle('fa-eye-slash');
});
</script>

</body>
</html>
