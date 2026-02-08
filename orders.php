<?php 
include 'connect.php'; 
session_start();

// യൂസർ ലോഗിൻ ചെയ്തിട്ടില്ലെങ്കിൽ ലോഗിൻ പേജിലേക്ക് വിടുന്നു
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php'; 
$user_id = $_SESSION['user_id'];

// ഈ യൂസറുടെ ഓർഡറുകൾ മാത്രം എടുക്കുന്നു
$query = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="orders-container" style="background:#000; min-height:80vh; padding:60px 20px; font-family: 'Poppins', sans-serif;">
    <div style="max-width:900px; margin:auto;">
        
        <h2 style="color:#d4af37; font-family:'Cinzel', serif; text-align:center; margin-bottom:40px; letter-spacing:2px;">MY ORDER HISTORY</h2>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; background:#111; border: 1px solid #222;">
                    <thead>
                        <tr style="border-bottom: 2px solid #d4af37; text-align: left; color:#d4af37; font-size:12px; letter-spacing:1px;">
                            <th style="padding:15px;">ORDER ID</th>
                            <th style="padding:15px;">ITEMS</th>
                            <th style="padding:15px;">TOTAL AMOUNT</th>
                            <th style="padding:15px;">STATUS</th>
                            <th style="padding:15px;">DATE</th>
                        </tr>
                    </thead>
                    <tbody style="color:#eee; font-size:14px;">
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr style="border-bottom: 1px solid #222;">
                                <td style="padding:15px;">#EK-<?php echo $row['id']; ?></td>
                                <td style="padding:15px; max-width: 250px;"><?php echo $row['product_details']; ?></td>
                                <td style="padding:15px; color:#d4af37; font-weight:600;">₹<?php echo number_format($row['total_price']); ?></td>
                                <td style="padding:15px;">
                                    <span style="padding:4px 10px; border-radius:12px; font-size:11px; font-weight:bold; background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 1px solid #d4af37;">
                                        <?php echo strtoupper($row['status']); ?>
                                    </span>
                                </td>
                                <td style="padding:15px; color:#888; font-size:12px;">
                                    <?php echo date('d M, Y', strtotime($row['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding:50px; background:#111; border:1px dashed #333;">
                <i class="fa fa-shopping-bag" style="font-size:40px; color:#333; margin-bottom:15px;"></i>
                <p style="color:#888;">You haven't placed any orders yet.</p>
                <a href="index.php" style="display:inline-block; margin-top:15px; color:#d4af37; text-decoration:none; font-weight:bold; border-bottom:1px solid #d4af37;">Start Shopping</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'footer.php'; ?>
