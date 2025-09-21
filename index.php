<?php
require_once "Product.php";

$message = "";
$errors = [
    'name' => '',
    'category' => '',
    'price' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($name === '') {
        $errors['name'] = "Name is required.";
    }
    if ($category === '') {
        $errors['category'] = "Category is required.";
    }
    if ($price === '') {
        $errors['price'] = "Price is required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors['price'] = "Price must be a positive number.";
    }

    if (!array_filter($errors)) {
        $product = new Product();
        $product->name = $name;
        $product->category = $category;
        $product->price = $price;

        if ($product->addProduct()) {
            $message = "Product added successfully!";
            $name = $category = $price = '';
        } else {
            $message = "Failed to add product.";
        }
    } else {
        $message = "Please correct the errors below.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        .error {
            color: red;
            font-size: 0.9em;
        }
        label.required::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>

<h2>Add New Product</h2>

<?php if ($message): ?>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
<?php endif; ?>

<form method="POST" action="">
    <label class="required">Name:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($name ?? '') ?>"><br>
    <?php if ($errors['name']): ?><span class="error"><?= htmlspecialchars($errors['name']) ?></span><br><?php endif; ?>
    <br>

    <label class="required">Category:</label><br>
    <input type="text" name="category" value="<?= htmlspecialchars($category ?? '') ?>"><br>
    <?php if ($errors['category']): ?><span class="error"><?= htmlspecialchars($errors['category']) ?></span><br><?php endif; ?>
    <br>

    <label class="required">Price:</label><br>
    <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($price ?? '') ?>"><br>
    <?php if ($errors['price']): ?><span class="error"><?= htmlspecialchars($errors['price']) ?></span><br><?php endif; ?>
    <br>

    <input type="submit" value="Add Product">
</form>

<br><br>
<a href="view.php">View Products</a>

</body>
</html>
