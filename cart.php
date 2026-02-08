<?php 
include 'connect.php';
include 'header.php'; 
?>

<div class="luxury-container" style="padding: 50px 20px; min-height: 80vh;">
    <h2 style="color:#d4af37; font-family:'Cinzel', serif; text-align:center;">YOUR SHOPPING BAG</h2>
    
    <div style="margin-top:30px; background:#111; border:1px solid #333; padding:20px;">
        <?php
        if(!empty($_SESSION['cart'])) {
            $total = 0;
            $ids = implode(',', $_SESSION['cart']);
            $sql = "SELECT * FROM products WHERE id IN ($ids)";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)) {
                $total += $row['discount_price'];
                echo "<div style='display:flex; justify-content:space-between; border-bottom:1px solid #222; padding:15px 0;'>
                        <span style='color:#fff;'>{$row['name']}</span>
                        <span style='color:#d4af37;'>₹".number_format($row['discount_price'])."</span>
                      </div>";
            }
            echo "<h3 style='text-align:right; color:#fff; margin-top:20px;'>TOTAL: ₹".number_format($total)."</h3>";
            echo "<div style='text-align:right; margin-top:20px;'>
                    <a href='checkout.php' class='btn-gold' style='padding:12px 30px; text-decoration:none; background:#d4af37; color:#000; font-weight:bold;'>PROCEED TO CHECKOUT</a>
                  </div>";
        } else {
            echo "<p style='color:#888; text-align:center;'>Your cart is empty.</p>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
