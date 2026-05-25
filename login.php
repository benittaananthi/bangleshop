<?php
session_start();
$conn = new mysqli("localhost", "root", "Beni@", "bangleshop");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit();
        } else {
            $error = 'Invalid password';
        }
    } else {
        $error = 'User not found';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bangle Shop</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#ff4081,#ff80ab);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{
            width:100%;
            max-width:420px;
            background:white;
            border-radius:25px;
            padding:40px;
            box-shadow:0 8px 25px rgba(0,0,0,0.2);
        }

        .login-icon{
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

        .login-icon i{
            font-size:40px;
            color:#ff4081;
        }

        .login-title{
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

        .btn-login{
            width:100%;
            background:#ff4081;
            color:white;
            border:none;
            padding:12px;
            border-radius:30px;
            font-size:18px;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#d81b60;
            color:white;
        }

        .error-box{
            background:#ffe5e5;
            color:#dc3545;
            padding:10px;
            border-radius:10px;
            margin-bottom:20px;
            text-align:center;
        }

        .register-link{
            text-align:center;
            margin-top:20px;
        }

        .register-link a{
            color:#ff4081;
            text-decoration:none;
            font-weight:bold;
        }

        .register-link a:hover{
            text-decoration:underline;
        }

    </style>
</head>

<body>

<div class="login-card">

    <!-- Icon -->
    <div class="login-icon">
        <i class="bi bi-person-circle"></i>
    </div>

    <!-- Title -->
    <h2 class="login-title">
        User Login
    </h2>

    <!-- Error Message -->
    <?php if(isset($error)) { ?>
        <div class="error-box">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <!-- Login Form -->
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

        <!-- Login Button -->
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Login
        </button>

    </form>

    <!-- Register Link -->
    <div class="register-link">
        Don't have an account?
        <a href="register.php">Register</a>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>