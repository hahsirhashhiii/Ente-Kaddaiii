<?php 
include 'auth.php'; 
include '../db.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white p-4">
    <div class="container">
        <div class="d-flex justify-content-between mb-4">
            <h2>Product Management</h2>
            <div>
                <a href="add_product.php" class="btn btn-warning">+ Add New</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
        <table class="table table-dark table-hover border-secondary">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                        <td><img src='../uploads/{$row['image']}' width='50'></td>
                        <td>{$row['name']}</td>
                        <td>{$row['category']}</td>
                        <td>₹{$row['discount_price']}</td>
                        <td>
                            <a href='edit_product.php?id={$row['id']}' class='btn btn-sm btn-info'>Edit</a>
                            <a href='delete_product.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete?\")'>X</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
