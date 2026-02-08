<?php 
include 'connect.php';
include 'header.php'; 

if(isset($_POST['register'])) {
    // ഡാറ്റാബേസ് കോളങ്ങളുമായി മാച്ച് ചെയ്യുന്ന രീതിയിൽ ഇൻപുട്ടുകൾ എടുക്കുന്നു
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    // പാസ്‌വേഡ് സുരക്ഷിതമായി സ്റ്റോർ ചെയ്യാൻ ഹാഷ് ചെയ്യുന്നു
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // ഇമെയിൽ നേരത്തെ ഉണ്ടോ എന്ന് പരിശോധിക്കുന്നു
    $check_email = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check_email) > 0) {
        echo "<script>alert('Email already registered!');</script>";
    } else {
        // നിങ്ങളുടെ ടേബിൾ കോളങ്ങളിലേക്ക് (full_name, phone, address, role) ഡാറ്റ ഇൻസേർട്ട് ചെയ്യുന്നു
        $query = "INSERT INTO users (full_name, email, phone, password, address, role) 
                  VALUES ('$fullname', '$email', '$phone', '$password', '$address', 'user')";
        
        if(mysqli_query($conn, $query)) {
            echo "<script>alert('Account Created Successfully!'); window.location.href='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="auth-container" style="background:#000; min-height:100vh; display:flex; justify-content:center; align-items:center; padding:40px 20px;">
    <div style="background:#111; padding:40px; border:1px solid #d4af37; width:100%; max-width:450px; text-align:center;">
        <h2 style="color:#d4af37; font-family:'Cinzel', serif; margin-bottom:10px;">JOIN THE CLUB</h2>
        <p style="color:#666; font-size:12px; margin-bottom:25px;">CREATE YOUR LUXURY ACCOUNT</p>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required 
                   style="width:100%; padding:12px; margin-bottom:15px; background:#000; border:1px solid #333; color:#fff; outline:none;">
            
            <input type="email" name="email" placeholder="Email Address" required 
                   style="width:100%; padding:12px; margin-bottom:15px; background:#000; border:1px solid #333; color:#fff; outline:none;">
            
            <input type="text" name="phone" placeholder="Phone Number" required 
                   style="width:100%; padding:12px; margin-bottom:15px; background:#000; border:1px solid #333; color:#fff; outline:none;">
            
            <textarea name="address" placeholder="Delivery Address" required rows="3"
                      style="width:100%; padding:12px; margin-bottom:15px; background:#000; border:1px solid #333; color:#fff; outline:none; font-family:sans-serif;"></textarea>
            
            <input type="password" name="password" placeholder="Password" required 
                   style="width:100%; padding:12px; margin-bottom:20px; background:#000; border:1px solid #333; color:#fff; outline:none;">
            
            <button type="submit" name="register" 
                    style="width:100%; padding:14px; background:#d4af37; border:none; color:#000; font-weight:bold; cursor:pointer; letter-spacing:1px;">
                REGISTER NOW
            </button>
        </form>
        
        <p style="color:#888; margin-top:25px; font-size:14px
