<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include 'includes/connect.php';
if (isset($_POST['show'])) {
?>

<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr align="center">
        <th>Specialty</th> 
        <th>Doctors</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $specialties = mysqli_query($con, "SELECT DISTINCT specialty FROM doctors");
      while ($specRow = mysqli_fetch_array($specialties)) {
          $spec = $specRow['specialty'];

          // Get all doctors under this specialty
          $doctorsResult = mysqli_query($con, "SELECT id, name FROM doctors WHERE specialty = '$spec'");
          
          $doctorNames = [];
          while ($docRow = mysqli_fetch_array($doctorsResult)) {
              $doctorNames[] = $docRow['name'];
               
          }
          ?>
          <tr align="center">
            <td><?php echo $spec; ?></td>
            <td><?php echo implode(", ", $doctorNames); ?></td>
            <td>
               
               
              <button class="btn btn-sm btn-danger delete"
                data-bs-toggle="modal"
              data-bs-target="#deleteSpecialtyModal"  
              data-id="<?php echo htmlspecialchars($spec);  ?>">Delete</button>
            </td>
          </tr> 
          <?php
      }
      ?>
    </tbody>
  </table>
</div>

<?php
}
?>
