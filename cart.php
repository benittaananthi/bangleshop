<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$conn = new mysqli("localhost", "root", "Beni@", "bangleshop");

if(isset($_GET['action']) && $_GET['action'] == "add"){
    $id = $_GET['id'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f4f4f4;
            font-family:Arial, sans-serif;
        }

        .navbar{
            background:linear-gradient(90deg,#ff4081,#ff80ab);
        }

        .navbar-brand{
            color:white !important;
            font-size:28px;
            font-weight:bold;
        }

        .nav-link{
            color:white !important;
            margin-left:15px;
        }

        .cart-box{
            background:white;
            border-radius:20px;
            padding:30px;
            margin-top:40px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        .cart-title{
            color:#d81b60;
            font-weight:bold;
            margin-bottom:25px;
        }

        .table img{
            width:80px;
            height:80px;
            object-fit:cover;
            border-radius:10px;
        }

        .btn-qty{
            width:35px;
            height:35px;
            border:none;
            border-radius:50%;
            background:#ff4081;
            color:white;
            font-weight:bold;
        }

        .btn-remove{
            background:#dc3545;
            color:white;
            border:none;
            padding:8px 14px;
            border-radius:8px;
        }

        .checkout-btn{
            background:#28a745;
            color:white;
            padding:12px 25px;
            border-radius:30px;
            text-decoration:none;
            font-size:18px;
        }

        .checkout-btn:hover{
            background:#218838;
            color:white;
        }

        .empty-cart{
            text-align:center;
            padding:50px;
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

        <div class="ms-auto">
            <a class="nav-link d-inline" href="index.php">
                <i class="bi bi-house-fill"></i> Home
            </a>

            <a class="nav-link d-inline" href="cart.php">
                <i class="bi bi-cart-fill"></i> Cart
            </a>
        </div>
    </div>
</nav>

<!-- Cart Section -->
<div class="container">

    <div class="cart-box">

        <h1 class="cart-title text-center">
            🛒 Your Shopping Cart
        </h1>

        <?php if(!empty($_SESSION['cart'])) { ?>

        <div class="table-responsive">

            <table class="table align-middle text-center">

                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php

                $total = 0;

                foreach($_SESSION['cart'] as $id => $qty){

                    $result = $conn->query("SELECT * FROM products WHERE id=$id");
                    $row = $result->fetch_assoc();

                    $subtotal = $row['price'] * $qty;
                    $total += $subtotal;

                ?>

                    <tr>

                        <td>
                            <img src="images/<?php echo $row['image']; ?>">
                        </td>

                        <td>
                            <h5><?php echo $row['name']; ?></h5>
                        </td>

                        <td>
                            ₹<?php echo $row['price']; ?>
                        </td>

                        <td>

                            <a href="cart.php?action=decrease&id=<?php echo $id; ?>">
                                <button class="btn-qty">-</button>
                            </a>

                            <span class="mx-2 fw-bold">
                                <?php echo $qty; ?>
                            </span>

                            <a href="cart.php?action=increase&id=<?php echo $id; ?>">
                                <button class="btn-qty">+</button>
                            </a>

                        </td>

                        <td class="fw-bold text-success">
                            ₹<?php echo $subtotal; ?>
                        </td>

                        <td>
                            <a href="cart.php?action=remove&id=<?php echo $id; ?>">
                                <button class="btn-remove">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </a>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- Total -->
        <div class="d-flex justify-content-between align-items-center mt-4">

            <h3>
                Total :
                <span class="text-danger">
                    ₹<?php echo $total; ?>
                </span>
            </h3>

            <a href="checkout.php" class="checkout-btn">
                Proceed to Checkout
            </a>

        </div>

        <?php } else { ?>

            <div class="empty-cart">
                <h2>🛍️ Your cart is empty</h2>
                <p>Add beautiful bangles to your cart</p>

                <a href="index.php" class="btn btn-primary mt-3">
                    Continue Shopping
                </a>
            </div>

        <?php } ?>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


<?php

// session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$conn = new mysqli("localhost", "root", "Beni@", "bangleshop");

/* ADD TO CART */
if(isset($_GET['action']) && $_GET['action'] == "add"){
    $id = $_GET['id'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
}

/* REMOVE ITEM */
if(isset($_GET['action']) && $_GET['action'] == "remove"){
    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
}

/* INCREASE QUANTITY */
if(isset($_GET['action']) && $_GET['action'] == "increase"){
    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]++;
    }
}

/* DECREASE QUANTITY */
if(isset($_GET['action']) && $_GET['action'] == "decrease"){
    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id])){

        if($_SESSION['cart'][$id] > 1){
            $_SESSION['cart'][$id]--;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    }
}

?>