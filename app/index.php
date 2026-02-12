<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-5">

<h2 class="mb-4">Stock Management System</h2>

<a href="add.php" class="btn btn-primary mb-3">Add Product</a>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM products");
        while($row = $result->fetch_assoc()):
        ?>
        <tr class="<?= ($row['quantity'] < 5) ? 'table-danger' : '' ?>">
            <td><?= $row['name'] ?></td>
            <td><?= $row['description'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
