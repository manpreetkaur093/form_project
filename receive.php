<?php 
$title = "View Records";
require_once './includes/header.php'; 
require_once './db/conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $province = mysqli_real_escape_string($conn, $_POST['province']);
    $area_code = mysqli_real_escape_string($conn, $_POST['area_code']);

    $sql = "INSERT INTO client_info (email, address, city, province, area_code) 
            VALUES ('$email', '$address', '$city', '$province', '$area_code')";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='container mt-5'><h4>Record added successfully!</h4></div>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
require_once './includes/footer.php'; 
?>
