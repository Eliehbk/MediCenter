<?php
include "includes/connect.php";

if (isset($_POST['edit'])) {
  
    $id = $_POST['edit_App_id'];
    
    $newAppointmentDate = $_POST['newAppointmentDate'];
    $newAppointmentTime = $_POST['newAppointmentTime'];

   // Build the SET part dynamically
    $updateFields = [];

    if (!empty($newAppointmentDate)) {
        $updateFields[] = "appointment_date = '$newAppointmentDate'";
    }

    if (!empty($newAppointmentTime)) {
        $updateFields[] = "appointment_time = '$newAppointmentTime'";
    }

    // Only run query if there is something to update
    if (!empty($updateFields)) {
        $sql = "UPDATE appointments SET " . implode(', ', $updateFields) . " WHERE id = '$id'";
        mysqli_query($con, $sql);
    }
}
?>
