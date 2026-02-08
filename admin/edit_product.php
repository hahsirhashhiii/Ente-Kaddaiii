<?php 
include 'connect.php'; 

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
    $item = mysqli_fetch_assoc($res);
}

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $discount_price = $_POST['discount_price'];
    
    $update_sql = "UPDATE products SET name='$name', price='$price', discount_price='$discount_price' WHERE id='$id'";
    
    if(mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Product Updated!'); window.location.href='view_products.php';</script>";
    }
}
?>

<div style="background:#000; color:#fff; padding:20px; font-family:sans-serif;">
    <h2 style="color:#d4af37;">EDIT PRODUCT</h2>
    <form method="POST">
        Name: <br>
        <input type="text" name="name" value="<?php echo $item['name']; ?>" style="width:100%; padding:10px; margin:10px 0; background:#111; color:#fff; border:1px solid #333;"><br>
        
        Original Price: <br>
        <input type="text" name="price" value="<?php echo $item['price']; ?>" style="width:100%; padding:10px; margin:10px 0; background:#111; color:#fff; border:1px solid #333;"><br>
        
        Discount Price: <br>
        <input type="text" name="discount_price" value="<?php echo $item['discount_price']; ?>" style="width:100%; padding:10px; margin:10px 0; background:#111; color:#fff; border:1px solid #333;"><br>
        
        <button type="submit" name="update" style="background:#d4af37; color:#000; padding:10px 20px; border:none; cursor:pointer; font-weight:bold;">UPDATE PRODUCT</button>
    </form>
</div>
