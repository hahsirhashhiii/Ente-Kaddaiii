<?php
session_start();
if(isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    
    // കാർട്ട് സെഷൻ ഇല്ലെങ്കിൽ പുതിയൊരെണ്ണം ഉണ്ടാക്കുന്നു
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // പ്രൊഡക്റ്റ് നേരത്തെ കാർട്ടിൽ ഉണ്ടോ എന്ന് നോക്കുന്നു
    if(!in_array($product_id, $_SESSION['cart'])) {
        array_push($_SESSION['cart'], $product_id);
        echo "<script>alert('Product added to cart!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Product already in cart!'); window.location.href='index.php';</script>";
    }
}
?>
