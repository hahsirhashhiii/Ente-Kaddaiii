<?php
include 'connect.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. ആദ്യം ഇമേജ് പേര് കണ്ടെത്തുക (ഫോൾഡറിൽ നിന്ന് ഡിലീറ്റ് ചെയ്യാൻ)
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);
    $image_path = "uploads/" . $row['image'];

    // 2. ഫോൾഡറിൽ ഫയൽ ഉണ്ടെങ്കിൽ അത് നീക്കം ചെയ്യുക
    if(file_exists($image_path)) {
        unlink($image_path);
    }

    // 3. ഡാറ്റാബേസിൽ നിന്ന് നീക്കം ചെയ്യുക
    $del_sql = "DELETE FROM products WHERE id='$id'";
    if(mysqli_query($conn, $del_sql)) {
        echo "<script>alert('Product Deleted Successfully'); window.location.href='view_products.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
