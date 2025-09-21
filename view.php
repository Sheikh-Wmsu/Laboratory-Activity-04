<?php
require_once "Product.php";

$product = new Product();
$products = $product->getAllProducts();
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Products</title>
</head>
<body>

<h2>Product List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Category</th><th>Price</th>
    </tr>
    <?php foreach ($products as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= htmlspecialchars($row['price']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br><a href="index.php">Add More Products</a>

</body>
</html>
