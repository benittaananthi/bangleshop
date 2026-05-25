

<!DOCTYPE html> <html> <head> <title>Place Order</title> <link rel="stylesheet" href="style.css"> </head> 

<style>
    body{
        margin:0;
        padding:0;
        font-family:Arial, sans-serif;
        background:linear-gradient(135deg, #6a11cb, #2575fc);
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .success-box{
        background:#fff;
        padding:40px;
        width:400px;
        text-align:center;
        border-radius:15px;
        box-shadow:0 10px 25px rgba(0,0,0,0.2);
        animation:fadeIn 0.8s ease;
    }

    .success-box h1{
        color:#28a745;
        margin-bottom:15px;
        font-size:30px;
    }

    .success-box p{
        color:#555;
        font-size:18px;
        margin:10px 0;
    }

    .success-box a{
        display:inline-block;
        margin-top:20px;
        padding:12px 25px;
        background:#2575fc;
        color:#fff;
        text-decoration:none;
        border-radius:8px;
        transition:0.3s;
        font-weight:bold;
    }

    .success-box a:hover{
        background:#6a11cb;
        transform:scale(1.05);
    }

    @keyframes fadeIn{
        from{
            opacity:0;
            transform:translateY(20px);
        }
        to{
            opacity:1;
            transform:translateY(0);
        }
    }
</style>
<body>
    <div class="success-box">


<?php session_start(); $conn = new mysqli("localhost", "root", "Beni@", "bangleshop");

if($_SERVER['REQUEST_METHOD'] == 'POST') { $name = $conn->real_escape_string($_POST['name']); $email = $conn->real_escape_string($_POST['email']); $address = $conn->real_escape_string($_POST['address']);

if(empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty. Please add products before placing an order.</p>";
    exit();
}

$cart = $_SESSION['cart'];
$total = 0;
foreach($cart as $id => $qty) {
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();
    $total += $product['price'] * $qty;
}

// Save order to database (create orders and order_items tables first)
$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    address TEXT,
    total DECIMAL(10,2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)");

$conn->query("INSERT INTO orders (name, email, address, total) VALUES ('$name', '$email', '$address', $total)");
$order_id = $conn->insert_id;

foreach($cart as $id => $qty) {
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES ($order_id, $id, $qty)");
}

unset($_SESSION['cart']);

echo "<h1>Thank you for your order, $name!</h1>";
echo "<p>Your order number is: <strong>$order_id</strong></p>";
echo "<p>We will contact you shortly at <b>$email</b>.</p>";
echo "<a href='index.php'>Back to Shop</a>";

exit();
}
?>
</div>

<h1>Place Your Order</h1>
 <form method="post" action="order.php">
     <label>Name:</label><input type="text" name="name" required><br> 
     <label>Email:</label><input type="email" name="email" required><br> 
     <label>Address:</label><textarea name="address" required></textarea><br>
      <button type="submit">Confirm Order</button> </form>
     </body> 
     </html>