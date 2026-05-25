<?php
$conn = new mysqli("localhost", "root", "Beni@", "bangleshop");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bangle Shop</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#ff80ab,#ff4081);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .register-card{
            width:100%;
            max-width:430px;
            background:white;
            border-radius:25px;
            padding:40px;
            box-shadow:0 8px 25px rgba(0,0,0,0.2);
        }

        .register-icon{
            width:90px;
            height:90px;
            background:#ffe6f0;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
            margin-bottom:20px;
        }

        .register-icon i{
            font-size:40px;
            color:#ff4081;
        }

        .register-title{
            text-align:center;
            color:#d81b60;
            font-weight:bold;
            margin-bottom:30px;
        }

        .form-control{
            border-radius:12px;
            padding:12px;
        }

        .input-group-text{
            background:#ff4081;
            color:white;
            border:none;
            border-radius:12px 0 0 12px;
        }

        .btn-register{
            width:100%;
            background:#ff4081;
            color:white;
            border:none;
            padding:12px;
            border-radius:30px;
            font-size:18px;
            transition:0.3s;
        }

        .btn-register:hover{
            background:#d81b60;
            color:white;
        }

        .login-link{
            text-align:center;
            margin-top:20px;
        }

        .login-link a{
            color:#ff4081;
            text-decoration:none;
            font-weight:bold;
        }

        .login-link a:hover{
            text-decoration:underline;
        }

    </style>
</head>

<body>

<div class="register-card">

    <!-- Icon -->
    <div class="register-icon">
        <i class="bi bi-person-plus-fill"></i>
    </div>

    <!-- Title -->
    <h2 class="register-title">
        Create Account
    </h2>

    <!-- Form -->
    <form method="post">

        <!-- Username -->
        <div class="mb-3">

            <label class="form-label">
                Username
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-person-fill"></i>
                </span>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Enter username"
                       required>

            </div>

        </div>

        <!-- Password -->
        <div class="mb-4">

            <label class="form-label">
                Password
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-lock-fill"></i>
                </span>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter password"
                       required>

            </div>

        </div>

        <!-- Register Button -->
        <button type="submit" class="btn-register">
            <i class="bi bi-person-check-fill"></i>
            Register
        </button>

    </form>

    <!-- Login Link -->
    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>