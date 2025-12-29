<?php
include "includes/connect.php";

if (isset($_POST['edit'])) {
    $id = (int)$_POST['edit_doctor_id'];

    $name = $_POST['edit_doctor_name'] ;
    $specialty = $_POST['edit_doctor_specialty'] ;
    $email = $_POST['edit_doctor_email'] ;

    $updateFields = [];

    if ($name !== '') {
         
        $updateFields[] = "name = '$name'";
    }

    if ($specialty !== '') {
         
        $updateFields[] = "specialty = '$specialty'";
    }

    if ($email !== '') {
         
        $updateFields[] = "contact_info = '$email'";
    }

    if (!empty($updateFields)) {
        $sql = "UPDATE doctors SET " . implode(', ', $updateFields) . " WHERE id = $id";
        mysqli_query($con, $sql);
    }
}
?>
