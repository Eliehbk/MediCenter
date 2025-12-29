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

  <script src="js/jquery-3.1.1.js" type="text/javascript"> </script>                
  <script src="js/bootstrap.js"></script>
  <script src="js/myjs.js"></script>

<main class="main">
  <!-- Page Title -->
  <div class="page-title">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Manage Medical Specialties</h1>
            <p class="mb-0">Add, edit, or remove medical specialties and assign doctors.</p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="admin-dashboard.php">Dashboard</a></li>
          <li class="current">Medical Specialties</li>
        </ol>
      </div>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="container mt-4">
    <!-- Add New Specialty Card -->
    <div class="card mb-4">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Add New Specialty</h5>
      </div>
      <div class="card-body">
        <form id="addSpecialtyForm">
          <div class="row g-3">
            <div class="col-md-6">
              <label  for="specialtyName" class="form-label">Specialty Name</label>
              <input id="Specialty_Name" type="text" class="form-control" placeholder="e.g., Cardiology" required>
            </div>
            
            <div class="col-12">
              <label for="specialtyDescription" class="form-label">Doctor Name </label>
              <input type="text" class="form-control" id="Dr_Name" placeholder="e.g., Dr. Rami Ayash" required>
            </div>
            <div class="col-12 text-end">
              <button type="button" id="Add_Specialty" class="btn btn-primary">Add Specialty</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    
  </div>
</main>



<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteSpecialtyModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete <strong>Cardiology</strong> specialty?</p>
        <div class="alert alert-warning mt-3">
          <strong>Warning:</strong> This will remove all associations with doctors and cannot be undone.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="delete_Spec" class="btn btn-danger">Delete Specialty</button>
      </div>
    </div>
  </div>
</div>
<div id="userTable"></div>

<?php include 'includes/admin-footer.php'; ?>

<script type="text/javascript">
  $(document).ready(function () {
    showMajor();

    //Add New
		$(document).on('click', '#Add_Specialty', function(){
			if ($('#Specialty_Name').val()=="" || $('#Dr_Name').val()=="" ){
				alert('Please input data first');
			}
			else{
			$Specialty_Name=$('#Specialty_Name').val();
			$Dr_Name=$('#Dr_Name').val();	
       						
				$.ajax({
					type: "POST",
					url: "admin-add-specialty-ajax.php",
					data: {
             
						Specialty_Name: $Specialty_Name,
						Dr_Name: $Dr_Name,
            
						add: 1,
					},
					success: function(){
						$('#Specialty_Name').val("");
            $('#Dr_Name').val("");
            alert('Successful input');

 
						showMajor();
					}
				});
			}
		});





    // 🔹 Delete: When Delete button is clicked
    

    $(document).on('click', '.delete', function () {
      selectedAppId = $(this).data('id'); // Save the ID  
    });

    // 🔹 Confirm Delete
    $(document).on('click', '#delete_Spec', function () {
      
      $.ajax({
        type: "POST",
        url: "Admin-Delete-Spec-ajax.php",
        data: {
          id: selectedAppId,
          del: 1
        },
        success: function () {
          $('#deleteSpecialtyModal').modal('hide');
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

    // 🔹 Load Table
    function showMajor() {
      $.ajax({
        url: 'admin_show_specialty-ajax.php',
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