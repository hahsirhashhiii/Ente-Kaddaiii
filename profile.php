<?php 
include 'connect.php'; 
session_start();

// യൂസർ ലോഗിൻ ചെയ്തിട്ടുണ്ടെന്ന് ഉറപ്പുവരുത്തുക
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";

// ഫോം സബ്മിറ്റ് ചെയ്യുമ്പോൾ ഡാറ്റ അപ്‌ഡേറ്റ് ചെയ്യുന്നു
if(isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    $update_query = "UPDATE users SET full_name='$fullname', phone='$phone', address='$address' WHERE id='$user_id'";
    
    if(mysqli_query($conn, $update_query)) {
        $_SESSION['user_name'] = $fullname; // ഹെഡറിലെ പേര് മാറാൻ സെഷനും അപ്ഡേറ്റ് ചെയ്യുന്നു
        $success_msg = "Profile updated successfully!";
    }
}

// യൂസറുടെ നിലവിലുള്ള വിവരങ്ങൾ ഡാറ്റാബേസിൽ നിന്ന് എടുക്കുന്നു
$user_res = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_res);

include 'header.php'; 
?>

<div class="profile-page" style="background:#000; min-height:85vh; padding:60px 20px; font-family: 'Poppins', sans-serif;">
    <div style="max-width:550px; margin:auto; background:#111; border:1px solid #d4af37; padding:40px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
        
        <div style="text-align:center; margin-bottom:30px;">
            <div style="width:80px;
