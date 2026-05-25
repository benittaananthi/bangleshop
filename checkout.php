<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Bangle Shop</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f5f5f5;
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

        .checkout-box{
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
            margin-top:50px;
        }

        .checkout-title{
            color:#d81b60;
            font-weight:bold;
            margin-bottom:30px;
        }

        .form-control,
        .form-select{
            border-radius:12px;
            padding:12px;
        }

        textarea{
            resize:none;
        }

        .btn-order{
            background:#ff4081;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:30px;
            font-size:18px;
            transition:0.3s;
        }

        .btn-order:hover{
            background:#d81b60;
            color:white;
        }

        .checkout-image{
            width:100%;
            border-radius:20px;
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

<!-- Checkout Section -->
<div class="container">

    <div class="row justify-content-center align-items-center">

        <!-- Left Side Image -->
        <div class="col-lg-5 mt-5">
            <img src="https://images.unsplash.com/photo-1617038220319-276d3cfab638?q=80&w=1000&auto=format&fit=crop"
                 class="checkout-image"
                 alt="Bangles">
        </div>

        <!-- Checkout Form -->
        <div class="col-lg-6">

            <div class="checkout-box">

                <h1 class="text-center checkout-title">
                    💳 Checkout
                </h1>

                <form method="post" action="order.php">

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">
                            Full Name
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter your name"
                               required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label">
                            Email Address
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Enter your email"
                               required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label class="form-label">
                            Phone Number
                        </label>

                        <input type="tel"
                               name="phone"
                               class="form-control"
                               placeholder="Enter mobile number"
                               required>
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <label class="form-label">
                            Delivery Address
                        </label>

                        <textarea name="address"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Enter your address"
                                  required></textarea>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label class="form-label">
                            Payment Method
                        </label>

                        <select name="payment" class="form-select" required>
                            <option value="">Choose Payment</option>
                            <option>Cash on Delivery</option>
                            <option>UPI</option>
                            <option>Credit Card</option>
                            <option>Debit Card</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">

                        <button type="submit" class="btn-order">
                            <i class="bi bi-bag-check-fill"></i>
                            Place Order
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


