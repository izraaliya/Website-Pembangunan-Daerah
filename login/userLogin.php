<?php 
session_start();
include '../tools/connection.php';

if (isset($_SESSION["login_user"])) {
    header("location: ../home/home.php");
    exit();
}

if (isset($_POST['login_user'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->query("SELECT * FROM ta_user WHERE user_nama = '$username'");

    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if ($password === $row["user_password"]) {
            $_SESSION["login_user"] = true;
            $_SESSION["user_role"] = $row["user_role"];

            if ($row["user_role"] == 'admin') {
                header("location: ../home/home.php");
            } elseif ($row["user_role"] == 'tim rkp') {
                header("location: ../timRkp/timRkp.php");
            } elseif ($row["user_role"] == 'perangkat desa') {
                header("location: ../home/home.php");
            } elseif ($row["user_role"] == 'kepala dusun') {
                header("location: ../kepalaDusun/kepalaDusun.php");
            } else {
                header("location: ../home/home.php");
            }
            exit();
        }
    }
    $error = true;
}
?>

<?php include '../blade/header.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #4e73df, #224abe); /* Diagonal gradient background */
        font-family: 'Arial', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }

    .login-container {
        background: rgba(255, 255, 255, 0.9); /* White with transparency */
        border-radius: 15px;
        box-shadow: 0 10px 50px rgba(0, 0, 0, 0.2);
        padding: 40px;
        width: 450px; /* Increased width for the card */
        position: relative; /* Allows positioning of the background */
    }

    .login-title {
        text-align: center;
        margin-bottom: 30px;
        font-size: 24px; /* Larger font size */
        color: #003366; /* Dark blue */
        font-weight: bold; /* Bold text */
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: bold;
        color: #003366; /* Dark blue */
    }

    .form-control {
        border-radius: 5px;
        border: 1px solid #003366; /* Border color */
        padding: 10px; /* Padding for inputs */
        font-size: 16px; /* Increased font size */
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #224abe;
        box-shadow: 0 0 8px rgba(0, 114, 207, 0.5);
        outline: none; /* Remove default outline */
    }

    .btn-login {
        background-color: #003366; /* Blue color */
        border: none;
        border-radius: 5px;
        color: white;
        font-weight: bold;
        padding: 12px 15px;
        width: 100%;
        font-size: 18px; /* Increased font size */
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-login:hover {
        background-color: #224abe; /* Lighter blue on hover */
        transform: translateY(-2px); /* Lift effect */
    }

    .error-message {
        color: red;
        text-align: center;
        margin-top: 10px;
    }
</style>

<div class="login-container">
    <div class="login-title">Sistem Pendukung Keputusan<br>Pembangunan Desa Rengel</div>

    <form action="" method="post">
        <?php if (isset($error)) : ?>
            <p class="error-message">Username atau Password salah!</p>
        <?php endif; ?>
        
        <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" autocomplete="off" autofocus required>
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        
        <button type="submit" class="btn-login" name="login_user">Login</button>
    </form>
</div>

<?php include '../blade/footer.php'; ?>
