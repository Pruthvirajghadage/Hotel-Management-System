<?php
$conn = new mysqli("localhost", "root", "", "hotel_db", 3307);

if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['adminid']) && isset($_POST['password'])) {

    $user = $_POST["adminid"];
    $pwd = $_POST["password"];

    $sql = "SELECT * FROM admin WHERE adminid='$user' AND password='$pwd'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
        header("Location: admin_view.php");
        exit();
    } else {
        echo "Invalid Admin ID or Password";
    }
}
?>