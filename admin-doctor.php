<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
   header("Location: login.php");
    exit();
}
include 'includes/header.php';
?>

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


<!-- Your admin HTML here -->
<?php include 'includes/header.php'; ?>
<?php include 'includes/admin-navbar.php'; ?>

<main class="main">
  <!-- Page Title -->
  <div class="page-title">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Manage Doctors</h1>
            <p class="mb-0">Add, edit, or remove doctors from the system.</p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="admin-dashboard.php">Dashboard</a></li>
          <li class="current">Manage Doctors</li>
        </ol>
      </div>
    </nav>
  </div>


  


  <!-- Doctors Table -->
  <div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
      <h3>Doctors List</h3>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
        + Add Doctor
      </button>
    </div>

    
    <div id="userTable"></div>
         

      <!-- Add Doctor Modal -->
<div class="modal fade" id="addDoctorModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form  method="post" accept-charset="utf-8"> 

      <div class="modal-header">
        <h5 class="modal-title">Add New Doctor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" placeholder="Dr. John Doe" id="doctor_name">
          </div>
          <div class="mb-3">
            <label class="form-label" >Specialty</label><P>
            
            <?php
              include 'includes/connect.php';

              $resultat = mysqli_query($con,"SELECT * FROM doctors");

              
              echo "<SELECT id='doctor_specialty'>";

              while($row = mysqli_fetch_array($resultat)) {
                  echo "<option value='".$row['specialty']."'>".	
                $row['specialty'] ;
                  echo "</option>";
                }
              echo "</select>";

              mysqli_close($con);
              ?> 



          </div>
          <div class="mb-3">
            <label class="form-label">Contact Email</label>
            <input type="email" class="form-control"  placeholder="doctor@example.com" id="doctor_email">
          </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" name="Add_Doctor" id="addnew">Add Doctor</button>

      </div>

   
      </form>
    </div>
  </div>
</div>



  </div>
</main>




<!-- Edit Doctor Modal -->
<div class="modal fade" id="editDoctorModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Doctor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        
          <div class="mb-3">

          

            <label class="form-label">Full Name</label>
            <input type="text" class="form-control"    id="edit_doctor_name">
          </div>
          <div class="mb-3">
            <label class="form-label">Specialty</label><p>
           <?php
              include 'includes/connect.php';

              $resultat = mysqli_query($con,"SELECT * FROM doctors");

              
              echo "<SELECT id='edit_doctor_specialty'>";

              while($row = mysqli_fetch_array($resultat)) {
                  echo "<option value='".$row['specialty']."'>".	
                $row['specialty'] ;
                  echo "</option>";
                }
              echo "</select>";

              mysqli_close($con);
              ?> 
          </div>

          <div class="mb-3">
            <label class="form-label">Contact Email</label>
            <input type="email" class="form-control"   id="edit_doctor_email">
          </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-warning" id='updateDoctor'>Update Doctor</button>
      </div>
    </div>
  </div>
</div>



<?php include 'includes/admin-footer.php'; ?>
 


<script type = "text/javascript">
	$(document).ready(function(){
		showMajor();

		//Add New
		$(document).on('click', '#addnew', function(){
			if ($('#doctor_name').val()=="" || $('#doctor_specialty').val()=="" || $('#doctor_email').val()==""){
				alert('Please input data first');
			}
			else{
			$doctor_name=$('#doctor_name').val();
			$doctor_specialty=$('#doctor_specialty').val();	
      $doctor_email=$('#doctor_email').val();						
				$.ajax({
					type: "POST",
					url: "admin-add-doctor-ajax.php",
					data: {
             
						doctor_name: $doctor_name,
						doctor_specialty: $doctor_specialty,
            doctor_email: $doctor_email,
            
						add: 1,
					},
					success: function(){
						$('#doctor_name').val("");
            $('#doctor_email').val("");

            $('#addDoctorModal').modal('hide');
						showMajor();
					}
				});
			}
		});


		 
		//Delete
    $(document).on('click', '.delete', function() {
    const $did = $(this).val();

    if (confirm("Are you sure you want to delete this doctor?")) {
        $.ajax({
            type: "POST",
            url: "AdminDeleteDr-ajax.php",
            data: {
                id: $did,
                del: 1,
            },
            success: function() {
                showMajor();
            }
        });
    }
    
});


//Update
    
      // 🔹 When Edit button is clicked
    $(document).on('click', '.edit', function() {
      selectedDoctorId = $(this).data('id'); // Save the ID for update
       
     
    });

  // 🔹 When Update Doctor button in modal is clicked

		$(document).on('click', '#updateDoctor', function(){
      if ($('#edit_doctor_name').val()=="" && $('#edit_doctor_specialty').val()=="" && $('#edit_doctor_email').val()==""){
				alert('Please input data first');
			}
			else{
			$edit_doctor_name=$('#edit_doctor_name').val();	
			$edit_doctor_specialty=$('#edit_doctor_specialty').val();
      $edit_doctor_email=$('#edit_doctor_email').val();	
			
			
				$.ajax({
					type: "POST",
					url: "admin-update-doctor-ajax.php",
					data: {
             edit_doctor_id: selectedDoctorId, 
             edit_doctor_name: $edit_doctor_name, 
						 edit_doctor_specialty: $edit_doctor_specialty,
            	edit_doctor_email: $edit_doctor_email, 
						 
						edit: 1,
					},
					success: function(){
						$('#edit_doctor_name').val("");
            $('#editDoctorModal').modal('hide');
						showMajor();
					}
				});
      }
		});

  
		});

		 
	
	//Showing our Table
	function showMajor(){
		$.ajax({
			url: 'admin_show_DR-ajax.php',
			type: 'POST',
			async: false,
			data:{
				show: 1
			},
			success: function(response){
				$('#userTable').html(response);
			}
		});
	}
	
</script>


<!-- REQUIRED SCRIPTS -->
<!-- jQuery 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<!-- Bootstrap Bundle with Popper 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>-->
