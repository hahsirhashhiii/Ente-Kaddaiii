<?php 
include 'connect.php'; // ഡാറ്റാബേസ് കണക്ഷൻ
?>

<div class="admin-container" style="padding: 20px; background: #000; color: #fff; font-family: sans-serif;">
    <h2 style="color: #d4af37; border-bottom: 2px solid #d4af37; padding-bottom: 10px;">MANAGE PRODUCTS</h2>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left;">
        <thead>
            <tr style="background: #111; color: #d4af37;">
                <th style="padding: 12px; border: 1px solid #222;">Image</th>
                <th style="padding: 12px; border: 1px solid #222;">Name</th>
                <th style="padding: 12px; border: 1px solid #222;">Price</th>
                <th style="padding: 12px; border: 1px solid #222;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM products ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr style="border-bottom: 1px solid #222;">
                <td style="padding: 10px;">
                    <img src="uploads/<?php echo $row['image']; ?>" width="50" height="50" style="object-fit: cover; border: 1px solid #d4af37;">
                </td>
                <td style="padding: 10px;"><?php echo $row['name']; ?></td>
                <td style="padding: 10px;">₹<?php echo $row['discount_price']; ?></td>
                <td style="padding: 10px;">
                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this?')" 
                       style="color: #ff4444; text-decoration: none; font-weight: bold;">DELETE</a>
                </td>
                <td style="padding: 10px;">
    <a href="edit_product.php?id=<?php echo $row['id']; ?>" style="color: #d4af37; text-decoration: none; margin-right: 15px;">EDIT</a>
    <a href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this?')" style="color: #ff4444; text-decoration: none;">DELETE</a>
</td>

            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
