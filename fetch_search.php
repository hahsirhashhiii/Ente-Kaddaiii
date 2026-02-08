<?php
include 'connect.php';

if (isset($_POST['input'])) {
    $input = mysqli_real_escape_string($conn, $_POST['input']);
    $query = "SELECT * FROM products WHERE name LIKE '{$input}%' LIMIT 5";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['id'];
            $name = $row['name'];
            echo "<a href='product_details.php?id=$id' style='display: block; padding: 10px; color: #fff; text-decoration: none; border-bottom: 1px solid #222;'>$name</a>";
        }
    } else {
        echo "<p style='padding: 10px; color: #888;'>No matches found</p>";
    }
}
?>
