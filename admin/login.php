
<?php
session_start();

$pesan = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Username dan password khusus Admin
    $username_admin = "admin";
    $password_admin = "kelompok3";

    if ($username == $username_admin && $password == $password_admin) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_username'] = $username_admin;

        header("Location: index.php");
        exit;
    } else {
        $pesan = "Nama pengguna atau kata sandi salah. Coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - Jelajah Bandung</title>

    <link href="../Asset/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #F3F6FA;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .login-box {
            background: white;
            width: 380px;
            max-width: 90%;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .login-box h2 {
            color: #173B61;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .deskripsi {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .btn-login {
            background: #173B61;
            color: white;
            width: 100%;
            padding: 10px;
            border: none;
        }

        .btn-login:hover {
            background: #102D50;
            color: white;
        }

        .btn-kembali {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #173B61;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>Masuk Admin</h2>

    <p class="deskripsi">
        Jelajah Bandung<br>
        Masuk untuk mengelola situs.
    </p>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST" action="login.php" autocomplete="on">

        <div class="mb-3">
            <label class="form-label" for="username">
                Nama pengguna
            </label>

            <input
                type="text"
                id="username"
                name="username"
                class="form-control"
                placeholder="Masukkan nama pengguna"
                autocomplete="username"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">
                Kata sandi
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Masukkan kata sandi"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" name="login" class="btn btn-login">
            Masuk
        </button>

    </form>

    <a href="../beranda.php" class="btn-kembali">
        ← Kembali ke situs
    </a>

</div>

</body>
</html>
