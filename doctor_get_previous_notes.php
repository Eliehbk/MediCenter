<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    echo '<p class="text-danger">Please log in first.</p>';
    exit();
}

include "includes/connect.php";
$doctor_id = $_SESSION['doctor_id'];
$user_id = $_POST['user_id'];

$sql = "SELECT a.prescription, a.medical_notes, a.appointment_date
        FROM appointments a
        WHERE a.doctor_id = $doctor_id AND a.user_id = $user_id
          AND (a.prescription IS NOT NULL AND a.prescription != '') 
          AND (a.medical_notes IS NOT NULL AND a.medical_notes != '')
        ORDER BY a.appointment_date DESC
        LIMIT 10";

$res = mysqli_query($con, $sql);

if (mysqli_num_rows($res) == 0) {
    echo '<p class="text-muted"><small>No previous notes found for this patient.</small></p>';
    exit();
}

while($row = mysqli_fetch_array($res)) {
    echo '
    <div class="card mt-2">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <small class="text-primary fw-bold">' . date('M d, Y', strtotime($row['appointment_date'])) . '</small>
            </div>
            <div class="mb-2">
                <strong>Medical Notes:</strong>
                <p class="mb-1">' . $row['medical_notes'] . '</p>
            </div>
            <div>
                <strong>Prescription:</strong>
                <p class="mb-0">' . $row['prescription'] . '</p>
            </div>
        </div>
    </div>';
}
?>
