<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$conn = new mysqli("localhost", "root", "Beni@", "bangleshop");
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangle Shop</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background:#f5f5f5;
            font-family: Arial, sans-serif;
        }

        .navbar{
            background: linear-gradient(90deg,#ff4d88,#ff80ab);
        }

        .navbar-brand{
            color:white !important;
            font-size:28px;
            font-weight:bold;
        }

        .nav-link{
            color:white !important;
            font-size:18px;
            margin-left:15px;
        }

        .product-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
            background:white;
        }

        .product-card:hover{
            transform:translateY(-8px);
            box-shadow:0 8px 20px rgba(0,0,0,0.2);
        }

        .product-card img{
            height:250px;
            object-fit:cover;
        }

        .price{
            color:#e91e63;
            font-size:22px;
            font-weight:bold;
        }

        .btn-cart{
            background:#ff4081;
            color:white;
            border:none;
            border-radius:30px;
            padding:10px 20px;
            transition:0.3s;
        }

        .btn-cart:hover{
            background:#d81b60;
            color:white;
        }

        .welcome-title{
            text-align:center;
            margin:40px 0;
            color:#d81b60;
            font-weight:bold;
        }

        footer{
            background:#222;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:50px;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">
            ✨ Bangle Shop ✨
        </a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-house-door-fill"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="bi bi-cart-fill"></i> Cart
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Title -->
<div class="container">
    <h1 class="welcome-title">
        🌸 Latest Bangles Collection 🌸
    </h1>

    <!-- Product Section -->
    <div class="row g-4">

        <?php while($row = $result->fetch_assoc()) { ?>

        <div class="col-md-4 col-lg-3">
            <div class="card product-card h-100">

                <img src="images/<?php echo $row['image']; ?>" 
                     class="card-img-top"
                     alt="<?php echo $row['name']; ?>">

                <div class="card-body text-center">

                    <h4 class="card-title">
                        <?php echo $row['name']; ?>
                    </h4>

                    <p class="card-text text-muted">
                        <?php echo $row['description']; ?>
                    </p>

                    <p class="price">
                        ₹<?php echo $row['price']; ?>
                    </p>

                    <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" 
                       class="btn btn-cart">
                       <i class="bi bi-cart-plus-fill"></i>
                       Add to Cart
                    </a>

                </div>
            </div>
        </div>

        <?php } ?>

    </div>
</div>

<!-- Footer -->
<footer>
    <p>© 2026 Bangle Shop | Designed with ❤️</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>