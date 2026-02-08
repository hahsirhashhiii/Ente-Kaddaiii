<?php include '../connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white p-5">
    <div class="container">
        <div class="card bg-dark border-secondary text-white p-4 mx-auto" style="max-width: 500px;">
            <h4>Add New Product</h4>
            <form action="save_product.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required>
                
                <select name="category" class="form-select mb-3">
                    <option value="Premium Wear">Premium Wear</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Golden Series">Golden Series</option>
                </select>

                <input type="number" name="price" class="form-control mb-3" placeholder="Price" required>
                <input type="number" name="discount_price" class="form-control mb-3" placeholder="Discount Price" required>
                
                <input type="file" name="image" class="form-control mb-3" required>
                
                <button type="submit" name="submit" class="btn btn-warning w-100">Save Product</button>
                <a href="admin/index.php" class="btn btn-link text-white w-100 mt-2">Back to Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>
