<?php
// ===== doctor_save_note_simple.php =====
session_start();
if (!isset($_SESSION['doctor_id'])) {
    echo 'Please log in first.';
    exit();
}

include 'includes/connect.php';

if (isset($_POST['save'])) {
    $appointment_id = mysqli_real_escape_string($con, $_POST['appointment_id']);
    $medical_note = mysqli_real_escape_string($con, $_POST['medical_note']);
    $prescription = mysqli_real_escape_string($con, $_POST['prescription']);

    $update_sql = "UPDATE appointments 
                   SET medical_notes = '$medical_note', prescription = '$prescription' 
                   WHERE id = '$appointment_id' AND doctor_id = '{$_SESSION['doctor_id']}'";

    if (mysqli_query($con, $update_sql)) {
        echo 'success';
    } else {
        echo 'Database error: ' . mysqli_error($con);
    }
} else {
    echo 'Invalid request';
}
?>