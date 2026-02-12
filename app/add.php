<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $name, $description, $price, $quantity);
    $stmt->execute();

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Add Product</h3>

<form method="POST">
    <input name="name" class="form-control mb-2" placeholder="Product Name" required>
    <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
    <input name="price" type="number" step="0.01" class="form-control mb-2" placeholder="Price">
    <input name="quantity" type="number" class="form-control mb-2" placeholder="Quantity">
    <button class="btn btn-success">Save</button>
</form>

</body>
</html>
