<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    echo '<p class="text-danger">Please log in first.</p>';
    exit();
}

include "includes/connect.php";
$doctor_id = $_SESSION['doctor_id'];
$selected_date = $_POST['date'];

$sql = "SELECT a.id, a.user_id, a.appointment_date, a.appointment_time, a.phone, 
               a.status, a.medical_notes, a.prescription, u.name AS patient_name, 
               d.name AS doctor_name
        FROM appointments a
        LEFT JOIN users u ON a.user_id = u.id
        LEFT JOIN doctors d ON a.doctor_id = d.id
        WHERE a.doctor_id = $doctor_id AND a.appointment_date = '$selected_date'
        ORDER BY a.appointment_time";

$res = mysqli_query($con, $sql);

if (mysqli_num_rows($res) == 0) {
    echo '<p class="text-muted">No appointments found for this date.</p>';
    exit();
}

while($row = mysqli_fetch_array($res)) {
    echo '
    <div class="appointment-card">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">' .$row['patient_name'] . '</h5>
                <p class="mb-0 text-muted">Time: ' . $row['appointment_time'] . '</p>
                <small class="text-muted">Phone: ' . $row['phone'] . '</small>
            </div>
            <button class="btn btn-sm btn-primary toggle-notes" data-user-id="' . $row['user_id'] . '">
                View/Add Notes
            </button>
        </div>
        
        <div class="notes-section">
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Medical Notes</label>
                    <textarea class="form-control medical-note" rows="4">' . $row['medical_notes'] . '</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prescription</label>
                    <textarea class="form-control prescription" rows="4">' . $row['prescription'] . '</textarea>
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-success save-notes" data-appointment-id="' . $row['id'] . '">
                    Save Notes
                </button>
            </div>
            
            <div class="previous-notes mt-4">
                <h6>Previous Notes</h6>
                <div class="previous-notes-content">
                    <p class="text-muted"><small>Click "View/Add Notes" to load previous notes...</small></p>
                </div>
            </div>
        </div>
    </div>';
}
?>