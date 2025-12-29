<?php
include 'includes/connect.php';
if (isset($_POST['del'])) {
    $specialty = mysqli_real_escape_string($con, $_POST['id']);
    mysqli_query($con, "DELETE FROM `doctors` WHERE specialty = '$specialty'");
}

?>