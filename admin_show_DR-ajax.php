<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
	include 'includes/connect.php';
	if(isset($_POST['show'])){
		?>

<div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr align="center">
              <th>#</th>
              <th>Name</th>
              <th>Specialty</th>
              <th>Contact</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
            include 'includes/connect.php';
            $resultat = mysqli_query($con, "SELECT * FROM doctors");

            while ($row = mysqli_fetch_array($resultat)) {
              ?>
                <tr align='center'>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['specialty']; ?></td>
                <td><?php echo $row['contact_info']; ?></td>
                <td><button class="btn btn-sm btn-warning edit" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editDoctorModal" 
                        data-id="<?php echo $row['id']; ?>" 
                      >
                  Edit
                </button> | 
                <button  class="btn btn-sm btn-danger delete" value="<?php echo $row['id']; ?>">Delete</button>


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