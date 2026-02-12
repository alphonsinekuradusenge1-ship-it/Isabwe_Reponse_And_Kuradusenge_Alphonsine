<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, quantity=? WHERE id=?");
    $stmt->bind_param("ssdii", $_POST['name'], $_POST['description'], $_POST['price'], $_POST['quantity'], $id);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Edit Product</h3>

<form method="POST">
    <input name="name" value="<?= $row['name'] ?>" class="form-control mb-2">
    <textarea name="description" class="form-control mb-2"><?= $row['description'] ?></textarea>
    <input name="price" type="number" step="0.01" value="<?= $row['price'] ?>" class="form-control mb-2">
    <input name="quantity" type="number" value="<?= $row['quantity'] ?>" class="form-control mb-2">
    <button class="btn btn-success">Update</button>
</form>

</body>
</html>
