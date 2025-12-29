
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "medicenter2";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>