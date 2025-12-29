<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/connect.php'; 
$user_id=$_SESSION['user_id'];
$sql_getapp="
SELECT 
    appointments.id, 
    appointments.appointment_date, 
    appointments.appointment_time, 
    appointments.status, 
    appointments.doctor_id, 
    doctors.image, 
    doctors.name,
    doctors.specialty
FROM 
    appointments
JOIN 
    doctors ON appointments.doctor_id = doctors.id
WHERE 
    appointments.user_id = '$user_id';
";
$result1=mysqli_query($con,$sql_getapp);
if(isset($_POST['cancel_button'])){
    $canceled_app=$_POST['cancel_button'];
$sql_update="UPDATE `appointments` SET `status` = 'cancelled' WHERE `status` = 'confirmed' AND id = '$canceled_app';";
mysqli_query($con, $sql_update);
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/header.php'; ?>
    <link rel="stylesheet" href="assets/css/appointments.css">
    <title>My Appointments</title>   
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<section class="appointment section">
        <div class="container section-title">
    <h2>My Appointments</h2>
    <p>View your scheduled appointments</p>
  </div>
        

        <div class="container">
          <?php  if (mysqli_num_rows($result1) > 0) { ?>
            
             <?php while($row=mysqli_fetch_array($result1)){                ?>
            <div class="appointment-card">
                <div class="doctor-info">
                    <img src="assets/img/doctors/<?php echo $row['image']; ?>" alt="Doctor" class="doctor-img">
                    <div>
                      <?php echo "  <div class='doctor-name'>".$row['name']."</div>"; ?>
                       <?php  echo "<div class='department'>".$row['specialty']."</div> ";?>
                    </div>
                </div>
                
                <div class="appointment-details">
                    <div class="detail">
                        <i class="far fa-calendar-alt"></i>
                      <?php echo" <span>".$row['appointment_date']."</span>"; ?>
                    </div>
                    <div class="detail">
                        <i class="far fa-clock"></i>
                       <?php echo"<span>".$row['appointment_time']."</span>";?>
                    </div>
                </div>
                <div class="card-footer">
                    <form method="POST" action="">
                   <?php echo" <span class='status status-confirmed'>".$row['status']."</span>";?>
                    <button class="btn-cancel" type="submit" name="cancel_button" value="<?php echo $row['id'] ;?>">
                        <i class="fas fa-times"></i> Cancel
                    </button> </form>
                </div>
            </div>
                <?php }
               }else {?>
 <div class="no-appointments" >
                <i class="far fa-calendar-alt fa-3x mb-3" style="color: #1977cc;"></i>
                <h4>No Appointments Found</h4>
                <p class="mb-4">You haven't booked any appointments yet.</p>
                <a href="appointments.php" class="cta-btn" style="background-color: #1977cc; border-color: #1977cc; color:white; padding: 10px 25px; font-size: 14px; border-radius: 50px;">
                    Book Appointment
                </a>
            </div>
           <?php }?>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>


</body>
</html>