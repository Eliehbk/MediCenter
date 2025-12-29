<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
   header("Location: login.php");
    exit();
}
?>
<!-- Your admin HTML here -->


<?php include 'includes/header.php'; ?>
<?php include 'includes/admin-navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <!-- basic -->
  <meta charset = "UTF-8" name = "viewport" content = "width-device=width, initial-scale=1" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- mobile metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="viewport" content="initial-scale=1, maximum-scale=1">
  <!-- site metas -->
  <title>LIU </title>
  <meta name="keywords" content="">
  <meta name="description" content="">
  <meta name="author" content=""> 
 
  <script src="js/jquery-3.1.1.js" type="text/javascript"> </script>                
  <script src="js/bootstrap.js"></script>
  <script src="js/myjs.js"></script>

</head>


<main class="main">
  <!-- Page Title -->
  <div class="page-title">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Manage Appointments</h1>
            <p class="mb-0">View, edit, or cancel patient appointments.</p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="admin-dashboard.php">Dashboard</a></li>
          <li class="current">Appointments</li>
        </ol>
      </div>
    </nav>
  </div>

  <!-- Appointments Table -->
  <div class="container mt-4">
    <!-- Filter Section -->
    <div class="card mb-4">
      <div class="card-body">
        <form id="appointmentFilter">
          <div class="row g-3">
           <div class="col-md-4">
            <label for="filterDoctor" class="form-label">Filter by Doctor</label><p>

            <select id="filterDoctor" name="filter_Doctor" class="form-select">
              <option value="">--- Select Doctor ---</option>  <!-- default option -->

              <?php
              include 'includes/connect.php';

              $resultat = mysqli_query($con, "SELECT * FROM doctors");

              while ($row = mysqli_fetch_array($resultat)) {
                  echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
              }

              mysqli_close($con);
              ?>
            </select>
          </div>


            <div class="col-md-4">
              <label for="filterDate" class="form-label">Filter by Date</label>
              <input type="date" class="form-control" id="filterDate">
            </div>
            <div class="col-md-4">
              <label for="filterStatus" class="form-label">Filter by Status</label>
              <select class="form-select" id="filterStatus">
                <option value="">All Statuses</option>
                <option value="Pending">Pending</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
            <div class="col-12 text-end">
              <button type="reset" class="btn btn-secondary">Reset</button>
              <button  type="button" class="btn btn-primary"  id="Apply_Filters">Apply Filters</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    
  </div>
</main>

<!-- Edit Appointment Modal -->
<div class="modal fade" id="editAppointmentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reschedule Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="rescheduleForm">
          
          <div class="mb-3">
            <label class="form-label">New Date</label>
            <input type="date" class="form-control" id="newAppointmentDate" min="<?= date('Y-m-d') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Available Time Slots</label>
           <!-- Time Dropdown: 08:00 to 18:00 (20-minute steps) -->
            <select class="form-select" name="newAppointmentTime" id="newAppointmentTime" required>
            <?php
            for ($hour = 9; $hour <= 17; $hour++) {
              for ($minute = 0; $minute < 60; $minute += 20) {
                $time = str_pad($hour, 2, "0", STR_PAD_LEFT) . ":" . str_pad($minute, 2, "0", STR_PAD_LEFT);
                echo "<option value='$time'>$time</option>";
              }
            }
            ?>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="updateApp">Confirm Reschedule</button>
      </div>
    </div>
  </div>
</div>

<!-- Cancel Confirmation Modal -->
<div class="modal fade" id="cancelConfirmModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Cancel Appointment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to cancel this appointment?</p>
        <div class="alert alert-warning mt-3">
          <strong>Note:</strong> This action cannot be undone. The patient will be notified.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Go Back</button>
        <button type="button" id="delete_App" class="btn btn-danger">Confirm Cancellation</button>
      </div>
    </div>
  </div>
</div>

<div id="userTable"></div>

<?php include 'includes/admin-footer.php'; ?>

<script type="text/javascript">
  $(document).ready(function () {
    showMajor();

    // 🔹 Delete: When Delete button is clicked
    

    $(document).on('click', '.delete', function () {
      selectedAppId = $(this).data('id'); // Save the ID  
    });

    // 🔹 Confirm Delete
    $(document).on('click', '#delete_App', function () {
      
      $.ajax({
        type: "POST",
        url: "Admin-Delete-App-ajax.php",
        data: {
          id: selectedAppId,
          del: 1
        },
        success: function () {
          $('#cancelConfirmModal').modal('hide');
          showMajor();
        }
      });
    });

   //Update
    
      // 🔹 When Edit button is clicked
    $(document).on('click', '.edit', function() {
      selectedAppId = $(this).data('id'); // Save the ID for update
       
     
    });

    // 🔹 When Update Doctor button in modal is clicked

		$(document).on('click', '#updateApp', function(){
      if ($('#newAppointmentDate').val()=="" && $('#newAppointmentTime').val()==""){
				alert('Please input data first');
			}
			else{
			
      $newAppointmentDate=$('#newAppointmentDate').val();	
      $newAppointmentTime=$('#newAppointmentTime').val();	
			
			
				$.ajax({
					type: "POST",
					url: "admin-update-App-ajax.php",
					data: {
             edit_App_id: selectedAppId, 
            	newAppointmentDate: $newAppointmentDate, 
              newAppointmentTime: $newAppointmentTime, 
						 
						edit: 1,
					},
					success: function(){
						
            $('#editAppointmentModal').modal('hide');
						showMajor();
					}
				});
      }
		});

      //filter app
      $(document).on('click', '#Apply_Filters', function(){
        $filterDoctor = $('#filterDoctor').val();
        $filterDate = $('#filterDate').val();
        $filterStatus = $('#filterStatus').val();

      $.ajax({
        url: 'admin_show_App-ajax.php',
        type: 'POST',
        data: {
          filterDoctor: $filterDoctor,
          filterDate: $filterDate,
          filterStatus: $filterStatus,

          show: 1,
        },
        success: function(response) {
           $('#userTable').html(response);
        }
      });
    });


    // 🔹 Load Table
    function showMajor() {
      $.ajax({
        url: 'admin_show_App-ajax.php',
        type: 'POST',
        async: false,
        data: {
          show: 1
        },
        success: function (response) {
          $('#userTable').html(response);
        }
      });
    }
  });
</script>
