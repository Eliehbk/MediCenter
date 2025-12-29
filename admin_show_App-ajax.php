<?php
	include 'includes/connect.php';
	if(isset($_POST['show'])){
		?>

<?php
 
$filterDoctor = $_POST['filterDoctor'] ?? '';
$filterDate = $_POST['filterDate'] ?? '';
$filterStatus = $_POST['filterStatus'] ?? '';



$sql = "SELECT 
          appointments.id AS appointment_id,
          users.name AS user_name,
          doctors.name AS doctor_name,
          doctors.specialty AS doctor_specialty,
          appointments.status AS appointment_status,
          DATE(appointments.appointment_date) AS appointment_date,
          TIME(appointments.appointment_time) AS appointment_time
        FROM appointments
        JOIN users ON appointments.user_id = users.id
        JOIN doctors ON appointments.doctor_id = doctors.id
         
         ";

  // Apply filters if available
  if (!empty($filterDoctor)) {
      $sql .= " AND appointments.doctor_id = '" . mysqli_real_escape_string($con, $filterDoctor) . "'";
  }
  if (!empty($filterDate)) {
      $sql .= " AND DATE(appointments.appointment_date) = '" . mysqli_real_escape_string($con, $filterDate) . "'";
  }
  if (!empty($filterStatus)) {
      $sql .= " AND appointments.status = '" . mysqli_real_escape_string($con, $filterStatus) . "'";
  }

  $sql .= " ORDER BY appointments.appointment_date DESC";

  $result = mysqli_query($con, $sql);
  ?>



  



<!-- Appointments Table -->
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                 
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date & Time</th>
                <th>Service</th>
                <th>Status</th>
                <th>Actions</th>
                 
              </tr>
            </thead>
            <tbody>


             <?php 
                 

                while ($row = mysqli_fetch_array($result)) {
                ?>
                  <tr align='center'>
                      
                    <td><?php echo $row['user_name']; ?></td>
                    <td><?php echo $row['doctor_name']; ?></td>
                    <td><?php echo $row['appointment_date'] . '<br>' . $row['appointment_time']; ?></td>

                    <td><?php echo $row['doctor_specialty']; ?></td>
                    <td><?php echo $row['appointment_status']; ?></td>
                    <td>
                      <button class="btn btn-sm btn-warning edit" 
                              data-bs-toggle="modal" 
                              data-bs-target="#editAppointmentModal" 
                               
                              data-id="<?php echo $row['appointment_id']; ?>">
                        Edit
                      </button> |
                      <button  data-id="<?php echo $row['appointment_id']; ?>" class="btn btn-sm btn-danger delete" data-bs-toggle="modal" data-bs-target="#cancelConfirmModal">
                    <i class="bi bi-trash" ></i> Cancel
                  </button>
                    </td>
                  </tr>
                <?php

                }
                ?>


             
              
            
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <nav class="mt-4">
          <ul class="pagination justify-content-center">
            <li class="page-item disabled">
              <a class="page-link" href="#">Previous</a>
            </li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item">
              <a class="page-link" href="#">Next</a>
            </li>
          </ul>
        </nav>
      </div>
    </div>

<?php
	}
?>    