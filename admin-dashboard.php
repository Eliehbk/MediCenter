<?php
session_start();
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include "includes/connect.php";
?>
<!-- Your admin HTML here -->
<!DOCTYPE html>
<html lang="en">
<?php include 'includes/header.php'; ?>
<body class="starter-page-page">

<?php include 'includes/admin-navbar.php'; ?>

<main class="main">

  <!-- Page Title -->
  <div class="page-title" >
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Admin Dashboard</h1>
            <p class="mb-0">Manage doctors, appointments, and system data from here.</p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="admin-dashboard.php">Dashboard</a></li>
          <li class="current">Home</li>
        </ol>
      </div>
    </nav>
  </div>
  <!-- End Page Title -->

  <!-- Admin Starter Section -->
  <section id="admin-section" class="starter-section section">
    <div class="container section-title" >
      <h2>Welcome, Admin</h2>
      <p>Use the navigation bar to manage the system.</p>
    </div>

    <div class="container" >
      <p>This is your control panel. From here you can:</p>
      <ul>
        <li>View and manage doctors</li>
        <li>See all appointments and filter them</li>
        <li>Add or remove medical specialties</li>
        <li>Track number of users, doctors, and bookings</li>
      </ul>
    </div>
  </section>
  <!-- /Admin Starter Section -->

  <!-- Admin Dashboard Section -->
<section class="section dashboard mt-4">

  <div class="container">

    <!-- Summary Cards -->
    <div class="row gy-4">

      <!-- Users Card -->
      <div class="col-md-4">
        <div class="card text-white bg-primary shadow h-100 py-2">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="card-title mb-1">Total Users</h5>
               <?php 
                  $u = "SELECT COUNT(*) AS total_users FROM users";
                  $r = mysqli_query($con, $u);
                      $row = mysqli_fetch_array($r);
                      $total_users = $row['total_users'];
                      echo "<h3 class='card-text'> $total_users </h3>";
                ?>
              </div>
              <i class="bi bi-people-fill display-4"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Doctors Card -->
      <div class="col-md-4">
        <div class="card text-white bg-success shadow h-100 py-2">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="card-title mb-1">Total Doctors</h5>
                <?php 
                  $a = "SELECT COUNT(*) AS total_doctors FROM doctors";
                  $b = mysqli_query($con, $a);
                      $row = mysqli_fetch_array($b);
                      $total_doctors = $row['total_doctors'];
                      echo "<h3 class='card-text'> $total_doctors </h3>";
                ?>
                
              </div>
              <i class="bi bi-person-badge-fill display-4"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Appointments Card -->
      <div class="col-md-4">
        <div class="card text-white bg-info shadow h-100 py-2">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h5 class="card-title mb-1">Appointments</h5>
                <?php 
                  $c = "SELECT COUNT(*) AS total_app FROM appointments";
                  $d = mysqli_query($con, $c);
                      $row = mysqli_fetch_array($d);
                      $total_app = $row['total_app'];
                      echo "<h3 class='card-text'> $total_app </h3>";
                ?>
                
              </div>
              <i class="bi bi-calendar-check-fill display-4"></i>
            </div>
          </div>
        </div>
      </div>

    </div> <!-- End row -->

    <!-- Recent Appointments Table -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Recent Appointments</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <tr>
                    <th>Patient Name</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                      $sql="SELECT users.name AS user_name,
                      doctors.name AS doctor_name,
                      DATE(appointments.appointment_date) AS appointment_date,
                      TIME(appointments.appointment_time) AS appointment_time
                    FROM appointments
                    JOIN users ON appointments.user_id = users.id
                    JOIN doctors ON appointments.doctor_id = doctors.id
                    ORDER BY appointments.appointment_date DESC
                    LIMIT 10";
                  

                  $aa = mysqli_query($con,$sql);

                  while($row=mysqli_fetch_array($aa)){
                  echo "<tr>
                    <td>".$row['user_name']."</td>
                    <td>".$row['doctor_name']."</td>
                    <td>".$row['appointment_date']."</td>
                    <td>".$row['appointment_time']."</td>
                  </tr>" ;}
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div> <!-- End Container -->

</section>

</main>

<?php //include 'footer.php'; ?>

</body>
</html>

