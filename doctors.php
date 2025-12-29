<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/header.php'; ?>
</head>
<body>
<?php 
  include 'includes/navbar.php'; 
  include 'includes/connect.php';
?>


<section id="doctors" class="doctors section">
  <div class="container section-title">
    <h2>Doctors</h2>
    <p>Meet our experienced medical staff</p>
  </div>

  <div class="container">
    <div class="row gy-4">
      

      <?php
  $query = "SELECT name AS doctor_name, contact_info AS contact, image, specialty FROM doctors";
  $result = mysqli_query($con, $query);

  while ($row = mysqli_fetch_assoc($result)) {
    $image = $row['image'] ? $row['image'] : 'default-doctor.jpg';
?>

      <div class="col-lg-6">
        <div class="team-member d-flex align-items-start">
          <div class="pic">
            <img src="assets/img/doctors/<?php echo $image ;?>" class="img-fluid" alt="">
          </div>
          <div class="member-info">
            <h4><?php echo $row['doctor_name'] ;?></h4>
            <span><?php echo  $row['specialty'] ;?></span>
            <p>Contact: <?php echo $row['contact'] ; ?></p>
            <div class="social">
              <a href="#"><i class="bi bi-twitter-x"></i></a>
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>


<?php include "includes/footer.php"; ?>
</body>
</html>
