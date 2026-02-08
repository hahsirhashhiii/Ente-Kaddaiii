<?php
include 'connect.php';
session_start();

if(!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$address = mysqli_real_escape_string($conn, $_POST['address']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);

// 1. കാർട്ടിലുള്ള പ്രോഡക്റ്റുകളുടെ വിവരങ്ങൾ എടുക്കുന്നു
$ids = implode(',', $_SESSION['cart']);
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$result = mysqli_query($conn, $sql);

$product_names = [];
$total_price = 0;

while($row = mysqli_fetch_assoc($result)) {
    $product_names[] = $row['name'];
    $total_price += $row['discount_price'];
}

$all_items = implode(', ', $product_names);

// 2. ഡാറ്റാബേസിലേക്ക് ഓർഡർ സേവ് ചെയ്യുന്നു
$insert_query = "INSERT INTO orders (user_id, product_details, total_price, status) 
                 VALUES ('$user_id', '$all_items', '$total_price', 'Pending')";

if(mysqli_query($conn, $insert_query)) {
    $order_id = mysqli_insert_id($conn); // പുതിയ ഓർഡർ ഐഡി എടുക്കുന്നു

    // 3. വാട്സാപ്പ് മെസേജ് തയ്യാറാക്കുന്നു
    $whatsapp_num = "+917994994051"; // നിങ്ങളുടെ നമ്പർ
    $message = "✨ *NEW ORDER FROM ENTE KADAIII* ✨\n\n";
    $message .= "*Order ID:* #EK-" . $order_id . "\n";
    $message .= "*Items:* " . $all_items . "\n";
    $message .= "*Total Amount:* ₹" . number_format($total_price) . "\n\n";
    $message .= "*Delivery Details:*\n";
    $message .= "Name: " . $_SESSION['user_name'] . "\n";
    $message .= "Phone: " . $phone . "\n";
    $message .= "Address: " . $address . "\n\n";
    $message .= "Please confirm my order!";

    // കാർട്ട് കാലിയാക്കുന്നു
    unset($_SESSION['cart']);

    // വാട്സാപ്പിലേക്ക് റീഡയറക്ട് ചെയ്യുന്നു
    $wa_url = "https://wa.me/" . $whatsapp_num . "?text=" . urlencode($message);
    header("Location: " . $wa_url);
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
