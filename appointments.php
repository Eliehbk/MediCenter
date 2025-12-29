<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/connect.php';

// Check for success message
$success_message = '';
$error_message = '';
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success_message = 'Appointment booked successfully!';
}


$selected_date = $_POST['date'] ?? '';
$selected_department = $_POST['department'] ?? '';
$selected_doctor_id = $_POST['doctor'] ?? '';

$available_slots = [];


$selected_doctor_name = null;
if ($selected_doctor_id) {
    $sql_doc = "SELECT name FROM doctors WHERE id = $selected_doctor_id";
    $result_doc = mysqli_query($con, $sql_doc);
    if ($result_doc && mysqli_num_rows($result_doc) > 0) {
        $doc_row = mysqli_fetch_assoc($result_doc);
        $selected_doctor_name = $doc_row['name'];
    }
}

// Generate available time slots
if ($selected_date && $selected_doctor_id) {
    // Create time slots from 9 AM to 5 PM, 20 minutes apart using procedural functions
    
    $start_timestamp = strtotime("$selected_date 09:00:00");
      
    $end_timestamp = strtotime("$selected_date 17:00:00");
    
    $interval_seconds = 20 * 60; // in seconds

    $all_slots = [];
    $current_timestamp = $start_timestamp;
    
    while ($current_timestamp < $end_timestamp) {
        // Format timestamp to H:i:s format
        $time_slot = date('H:i:s', $current_timestamp);
        $all_slots[] = $time_slot;
        $current_timestamp += $interval_seconds;
    }

    // Get booked slots for the selected doctor and date
    $sql_appointments = "SELECT appointment_time FROM appointments 
                         WHERE doctor_id = $selected_doctor_id 
                           AND appointment_date = '$selected_date' 
                           AND status != 'cancelled'";
    
    $result_appointments = mysqli_query($con, $sql_appointments);

    $booked_slots = [];
    if ($result_appointments) {
        while ($row = mysqli_fetch_assoc($result_appointments)) {
            $booked_slots[] = $row['appointment_time'];
        }
    }

    // Find available slots
    foreach ($all_slots as $slot) {
        if (!in_array($slot, $booked_slots)) {
            $available_slots[] = substr($slot, 0, 5); // HH:MM format
        }
    }
}

// appointment booking
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_btn'])) {
    $date = $_POST['date'];
    $time = $_POST['time'] . ':00';  // H:i:s format
    $doctor_id = $_POST['doctor'];
    $phone = $_POST['phone'];
    $user_id = $_SESSION['user_id'];

    // Simple validation
    if (empty($date) || empty($time) || empty($doctor_id) || empty($phone)) {
        $error_message = 'Please fill in all required fields.';
    } else {
        // Check if slot is available for the doctor
        $check_sql = "SELECT id FROM appointments 
                      WHERE doctor_id = $doctor_id 
                        AND appointment_date = '$date' 
                        AND appointment_time = '$time' 
                        AND status != 'cancelled'";
        
        $check_result = mysqli_query($con, $check_sql);
        
        // Check if user already has an appointment at the same time
        $check2_sql = "SELECT id FROM appointments 
                       WHERE user_id = $user_id 
                         AND appointment_date = '$date' 
                         AND appointment_time = '$time' 
                         AND status != 'cancelled'";  
        $check2_result = mysqli_query($con, $check2_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $error_message = 'Sorry, this time slot is no longer available.';
        } elseif (mysqli_num_rows($check2_result) > 0) {
            $error_message = 'Sorry, you cannot take this appointment. You already have another appointment at this time.';
        } else {
            $sql = "INSERT INTO appointments (user_id, doctor_id, appointment_date, appointment_time, phone, status)
                    VALUES ($user_id, $doctor_id, '$date', '$time', '$phone', 'confirmed')";
            
            if (mysqli_query($con, $sql)) {
                header("Location: appointments.php?success=1");
                exit();
            } else {
                $error_message = 'Error booking appointment.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/header.php'; ?>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section id="appointment" class="appointment section">
  <div class="container section-title">
    <h2>Appointment</h2>
    <p>Book your appointment with our specialized doctors</p>
  </div>

  <div class="container">
    
    <!-- Success Message -->
    <?php if ($success_message){ ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php } ?>

    <!-- Error Message -->
    <?php if ($error_message){ ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php } ?>

    <form action="" method="post" role="form">

      <div class="row">
        <div class="col-md-4 form-group">
          <input type="text" name="name" class="form-control" placeholder="Your Name" value="<?php echo $_POST['name'] ?? ''; ?>">
        </div>
        <div class="col-md-4 form-group mt-3 mt-md-0">
          <input type="email" class="form-control" name="email" placeholder="Your Email" value="<?php echo $_POST['email'] ?? ''; ?>">
        </div>
        <div class="col-md-4 form-group mt-3 mt-md-0">
          <input type="tel" class="form-control" name="phone" placeholder="Your Phone" required value="<?php echo $_POST['phone'] ?? ''; ?>">
        </div>
      </div>

      <div class="row">
        <div class="col-md-4 form-group mt-3">
          <input type="date" name="date" class="form-control" required onchange="this.form.submit()" value="<?php echo $selected_date; ?>" min="<?php echo date('Y-m-d'); ?>">
        </div>

        <div class="col-md-4 form-group mt-3">
          <select name="department" class="form-select" required onchange="this.form.submit()">
            <option value="">Select Department</option>
            <?php 
            $dep = "SELECT DISTINCT specialty FROM doctors";
            $result = mysqli_query($con, $dep);
            while($row = mysqli_fetch_array($result)){
              $spec = $row['specialty'];
              $selected = ($spec === $selected_department) ? "selected" : "";
              echo "<option value='$spec' $selected>$spec</option>";
            }  
            ?>
          </select>
        </div>

        <div class="col-md-4 form-group mt-3">
          <select name="doctor" class="form-select" required onchange="this.form.submit()">
            <option value="">Select Doctor</option>
            <?php 
            if ($selected_department) {
                $doc_query = "SELECT id, name FROM doctors WHERE specialty = '$selected_department'";
                $doc_result = mysqli_query($con, $doc_query);
                while ($doc = mysqli_fetch_assoc($doc_result)) {
                    $doc_id = $doc['id'];
                    $doc_name = $doc['name'];
                    $selected_doc = ($doc_id == $selected_doctor_id) ? "selected" : "";
                    echo "<option value='$doc_id' $selected_doc>$doc_name</option>";
                }
            }
            ?>
          </select>
        </div>
      </div>

      <?php if (!empty($available_slots)) { ?>
      <div class="row">
        <div class="col-md-4 form-group mt-3">
          <label for="time">Available Time Slots</label>
          <select name="time" class="form-select" required>
            <option value="">Select Time</option>
            <?php foreach ($available_slots as $slot){ ?>
              <option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
            <?php } ?>
          </select>
        </div>
      </div>
      
      <div class="form-group mt-3">
        <textarea class="form-control" name="message" rows="5" placeholder="Message (Optional)"><?php echo $_POST['message'] ?? ''; ?></textarea>
      </div>

      <div class="mt-3">
        <div class="text-center">
          <button name="submit_btn" type="submit" class="cta-btn d-none d-sm-block" style="background-color: #1977cc; border-color: #1977cc; color:white; padding: 12px 30px; font-size: 16px; border-radius: 50px;">Make an Appointment</button>
        </div>
      </div>
      <?php }else{ ?>
        <?php if ($selected_date && $selected_doctor_id){ ?>
          <div class="alert alert-info mt-3">No available time slots for the selected date and doctor.</div>
        <?php } ?>
      <?php } ?>

    </form>
  </div>
</section>

<?php include "includes/footer.php"; ?>
</body>
</html>