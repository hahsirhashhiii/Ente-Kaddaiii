<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>



<?php
include '../connect.php';

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = $_POST['category'];
    $price = $_POST['price'];
    $discount_price = $_POST['discount_price'];
    
    // ഇമേജ് അപ്‌ലോഡ് സെറ്റിംഗ്സ്
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];
    $folder = "../uploads/" . $image; 

    $sql = "INSERT INTO products (name, category, price, discount_price, image) 
            VALUES ('$name', '$category', '$price', '$discount_price', '$image')";
    
    if(mysqli_query($conn, $sql)){
        move_uploaded_file($temp, $folder);
        echo "<script>alert('വിജയകരമായി ആഡ് ചെയ്തു!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
