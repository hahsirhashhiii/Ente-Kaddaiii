<?php 
// 1. ഡാറ്റാബേസ് കണക്ഷനും സെഷനും
include 'connect.php'; 
session_start();

// 2. ഹെഡർ ഉൾപ്പെടുത്തുന്നു
include 'header.php'; 

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // ഡാറ്റാബേസിൽ യൂസറെ തിരയുന്നു
    $query = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($conn, $query);

    if(mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        
        // പാസ്‌വേഡ് ഒത്തുനോക്കുന്നു (Password Hash ആണ് ഉപയോഗിക്കുന്നതെങ്കിൽ)
        if(password_verify($password, $user['password'])) {
            
            // സെഷൻ ഡാറ്റ സെറ്റ് ചെയ്യുന്നു
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            // അഡ്മിൻ ആണോ എന്ന് പരിശോധിക്കുന്നു
            if($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Incorrect Password!";
        }
    } else {
        $error = "No user found with this email!";
    }
}
?>

<div class="auth-container" style="background:#000; min-height:80vh; display:flex; justify-content:center; align-items:center; padding:20px; font-family: 'Poppins', sans-serif;">
    <div style="background:#111; padding:40px; border:1px solid #d4af37; width:100%; max-width:400px; text-align:center; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        
        <h2 style="color:#d4af37; font-family:'Cinzel', serif; margin-bottom:10px; letter-spacing:2px;">WELCOME BACK</h2>
        <p style="color:#666; font-size:12px; margin-bottom:25px;">Please enter your details to login</p>

        <?php if(isset($error)): ?>
            <p style="color: #ff4444; background: rgba(255,68,68,0.1); padding: 10px; font-size: 13px; border-radius: 4px;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div style="text-align: left; margin-bottom: 15px;">
                <label style="color: #888; font-size: 12px; margin-left: 5px;">EMAIL ADDRESS</label>
                <input type="email" name="email" required 
                       style="width:100%; padding:12px; margin-top:5px; background:#000; border:1px solid #333; color:#fff; outline:none; border-radius:4px;">
            </div>

            <div style="text-align: left; margin-bottom: 25px;">
                <label style="color: #888; font-size: 12px; margin-left: 5px;">PASSWORD</label>
                <input type="password" name="password" required 
                       style="width:100%; padding:12px; margin-top:5px; background:#000; border:1px solid #333; color:#fff; outline:none; border-radius:4px;">
            </div>

            <button type="submit" name="login" 
                    style="width:100%; padding:14px; background:#d4af37; border:none; color:#000; font-weight:bold; cursor:pointer; letter-spacing:1px; transition: 0.3s; border-radius:4px;">
                LOGIN TO ACCOUNT
            </button>
        </form>

        <div style="margin-top:25px; padding-top:20px; border-top:1px solid #222;">
            <p style="color:#888; font-size:13px;">New to Ente Kadaiii? 
                <a href="register.php" style="color:#d4af37; text-decoration:none; font-weight:600;">Sign Up Here</a>
            </p>
            <div id="g_id_onload"
     data-client_id="YOUR_GOOGLE_CLIENT_ID"
     data-login_uri="https://yourwebsite.com/google_login.php"
     data-auto_prompt="false">
</div>
<div class="g_id_signin" data-type="standard" data-size="large" data-theme="outline" data-text="sign_in_with" data-shape="rectangular" data-logo_alignment="left" style="margin-top: 15px;">
</div>

<script src="https://accounts.google.com/gsi/client" async defer></script>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
