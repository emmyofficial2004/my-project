<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Products</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Product List</h2>
        <a href="form.php">Add New Product</a><br><br>

        <table border="1" cellpadding="10" width="100%">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Category</th>
            </tr>

            <?php
            $sql = "SELECT * FROM products";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['product_name']."</td>
                        <td>".$row['quantity']."</td>
                        <td>".$row['price']."</td>
                        <td>".$row['category']."</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>