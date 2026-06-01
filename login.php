<?php

include('header.php');

// Connect to the database
$mysqli = new mysqli(DATABASE_HOST, DATABASE_USER, DATABASE_PASS, DATABASE_NAME);

// output any connection error
if ($mysqli->connect_error) {
	die('Error : ('.$mysqli->connect_errno .') '. $mysqli->connect_error);
}

session_start();
if($_POST['username'] != "" && $_POST['password'] != "") {
    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $password = mysqli_real_escape_string($mysqli, $_POST['password']);

    // Use prepared statement to select user by username only
    $stmt = $mysqli->prepare("SELECT * FROM `users` WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && md5($password) === $row['password']) {
        $_SESSION['login_username'] = $row['username'];
        echo 1;
    } else {
        echo 0;
    }

    $stmt->close();

} else {

    header("Location:index.php");

}
?>

<?php include('footer.php'); ?>