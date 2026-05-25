<?php
session_start();
// Simple admin authentication
if(!isset($_SESSION['admin_logged_in'])) {
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if($username === 'admin' && $password === 'admin123') {
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin.php');
            exit();
        } else {
            $error = 'Invalid credentials';
        }
    }
    ?>
  


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Bangle Shop</title>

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
            padding:12px;
            border:none;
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

        .footer-text{
            text-align:center;
            margin-top:20px;
            color:#777;
        }

    </style>
</head>

<body>

<div class="login-card">

    <!-- Icon -->
    <div class="login-icon">
        <i class="bi bi-person-lock"></i>
    </div>

    <!-- Title -->
    <h2 class="login-title">
        Admin Login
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

        <!-- Button -->
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Login
        </button>

    </form>

    <!-- Footer -->
    <div class="footer-text">
        © 2026 Bangle Shop Admin Panel
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>




    <?php
    exit();
}

$conn = new mysqli("localhost", "root", "Beni@", "bangleshop");
$result = $conn->query("SELECT * FROM products");

// Handle product deletion
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id=$id");
    header('Location: admin.php');
    exit();
}

// Handle product addition
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = floatval($_POST['price']);
    $image = $_POST['image']; // In real app, handle file upload
    $conn->query("INSERT INTO products (name, description, price, image) VALUES ('$name', '$description', $price, '$image')");
    header('Location: admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Admin Panel</h1>
    <h2>Product List</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Image</th><th>Actions</th></tr>
        <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>₹<?php echo $row['price']; ?></td>
                <td><?php echo $row['image']; ?></td>
                <td>
                    <a href="admin.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <h2>Add New Product</h2>
    <form method="post">
        <input type="hidden" name="add_product" value="1">
        <label>Name:</label><input type="text" name="name" required><br>
        <label>Description:</label><textarea name="description" required></textarea><br>
        <label>Price:</label><input type="number" step="0.01" name="price" required><br>
        <label>Image Filename:</label><input type="text" name="image" required><br>
        <button type="submit">Add Product</button>
    </form>

    <a href="index.php">Back to Shop</a>
</body>
</html>