<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}
include "includes/connect.php";
include "includes/header.php";
include "includes/doctor-navbar.php";
$doctor_id = (int) $_SESSION['doctor_id'];
?>

<main class="main">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h2>Your Appointments</h2>

                <!-- Date Selection -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="date" class="form-label">Select Date</label>
                                <input type="date" id="date" name="date" class="form-control">
                            </div>
                            <div class="col-md-6 align-self-end">
                                <button type="button" id="showAppointments" class="btn btn-primary">Show Appointments</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appointments List -->
                <div class="card">
                    <div class="card-header">
                        <h5>Appointments</h5>
                    </div>
                    <div class="card-body" id="appointmentsTable">
                        <p class="text-muted">Please select a date to view appointments.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.appointment-card {
    border: 1px solid #dee2e6;
    margin-bottom: 15px;
    padding: 15px;
    border-radius: 8px;
}
.notes-section {
    background-color: #f8f9fa;
    border-top: 1px solid #dee2e6;
    margin-top: 15px;
    padding: 15px;
    display: none;
}
.previous-notes {
    max-height: 300px;
    overflow-y: auto;
}
</style>

<script src="js/jquery-3.1.1.js" type="text/javascript"></script>
<script src="assets/js/doctor-dashboard.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    // Show appointments when button is clicked
    $(document).on('click', '#showAppointments', function() {
        if ($('#date').val() == "") {
            alert('Please select a date first');
        } else {
            $selectedDate = $('#date').val();
            showAppointments();
        }
    });
    
    // Save notes
    $(document).on('click', '.save-notes', function() {
        $appointmentId = $(this).data('appointment-id');
        $medicalNote = $(this).closest('.notes-section').find('.medical-note').val();
        $prescription = $(this).closest('.notes-section').find('.prescription').val();
        
        $.ajax({
            type: "POST",
            url: "doctor_save_note.php",
            data: {
                appointment_id: $appointmentId,
                medical_note: $medicalNote,
                prescription: $prescription,
                save: 1
            },
            success: function(response) {
                if (response.trim().includes('success')) {
                    alert('Notes saved successfully!');
                } else {
                    alert('Error: ' + response);
                }
            }
        });
    });
});

// Show appointments function
function showAppointments() {
    $.ajax({
        url: 'doctor_get_appointments.php',
        type: 'POST',
        data: {
            date: $selectedDate,
            show: 1
        },
        success: function(response) {
            $('#appointmentsTable').html(response);
        }
    });
}

// Load previous notes function
function loadPreviousNotes(userId, container) {
    $.ajax({
        url: 'doctor_get_previous_notes.php',
        type: 'POST',
        data: {
            user_id: userId,
            show: 1
        },
        success: function(response) {
            container.html(response).addClass('loaded');
        }
    });
}
</script>

<?php include "includes/doctor-footer.php"; ?>