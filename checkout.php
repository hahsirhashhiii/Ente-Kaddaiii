<?php 
include 'connect.php';
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// യൂസറുടെ വിവരങ്ങൾ എടുക്കുന്നു
$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

include 'header.php';
?>

<div class="checkout-container" style="background:#000; padding:50px 20px; color:#fff; min-height:100vh;">
    <div style="max-width:800px; margin:auto; background:#111; border:1px solid #d4af37; padding:30px;">
        <h2 style="color:#d4af37; font-family:'Cinzel'; text-align:center;">CONFIRM YOUR ORDER</h2>
        
        <form action="place_order.php" method="POST" style="margin-top:30px;">
            <div style="margin-bottom:20px;">
                <label style="color:#888;">DELIVERY NAME</label>
                <input type="text" value="<?php echo $user_data['full_name']; ?>" readonly style="width:100%; padding:12px; background:#000; border:1px solid #333; color:#fff; margin-top:5px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="color:#888;">PHONE NUMBER</label>
                <input type="text" name="phone" value="<?php echo $user_data['phone']; ?>" required style="width:100%; padding:12px; background:#000; border:1px solid #333; color:#fff; margin-top:5px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="color:#888;">SHIPPING ADDRESS</label>
                <textarea name="address" required style="width:100%; padding:12px; background:#000; border:1px solid #333; color:#fff; margin-top:5px;" rows="4"><?php echo $user_data['address']; ?></textarea>
            </div>

            <button type="submit" style="width:100%; padding:15px; background:#d4af37; border:none; color:#000; font-weight:bold; cursor:pointer; letter-spacing:1px;">
                PLACE ORDER VIA WHATSAPP
            </button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
