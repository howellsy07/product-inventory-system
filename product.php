<?php
    include("index.php");
    
    if (isset($_POST["ADD"])) {
        $productName = $_POST["Product Name"];
        $category = $_POST["category"];
        $price = $_POST["price"];
        $quantity = $_POST["quantity"];
        $supplier = $_POST["supplier"];
    }  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method = "post">
        <label for="Product Name">Product Name</label>
        <input id="name" type="text" name="Product Name" maxlength="20" required>

        <label for="Category">Category</label>
        <input id="name" type="text" name="Category" maxlength="10" required>

        <label for="Price">Price</label>
        <input id="name" type="number" name="Price" required>

        <label for="Quantity">Quantity</label>
        <input id="name" type="number" name="Quantity" required>

        <label for="Supplier">Supplier</label>
        <input id="name" type="text" name="Supplier" maxlength="20" required>

        <button>Add Product</button>
    </form>
</body>
</html>