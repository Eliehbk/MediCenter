
<?php
// Simple query to get doctor image
$doctor_id = $_SESSION['doctor_id'];
$sql = "SELECT name, image FROM doctors WHERE id = '$doctor_id'";
$result = mysqli_query($con, $sql);
$doctor = mysqli_fetch_array($result);
?>

<header id="header" class="header sticky-top" style="background-color: #f1f6f9;">
  <div class="branding d-flex align-items-center">
    <div class="container position-relative d-flex align-items-center justify-content-between">
             
      <!-- Left-side doctor profile with MediCenter -->
      <div class="d-flex align-items-center">
        <?php if(!empty($doctor['image'])): ?>
        <img src="assets/img/doctors/<?php echo $doctor['image']; ?>"
             alt="Doctor Photo"
             style="width: 60px; height: 60px; border-radius: 50%; margin-right: 10px;"
             onerror="console.log('Image not found: assets/img/doctors/<?php echo $doctor['image']; ?>');">
        <?php endif; ?>
        
        <span class="me-3"><?php echo $doctor['name']; ?></span>
        
        <!-- MediCenter logo after doctor name -->
        <a href="doctor-dashboard.php" class="logo d-flex align-items-center">
          <h1 class="sitename">MediCenter</h1>
        </a>
      </div>

      <!-- Right-side navigation and logout -->
      <nav id="navmenu" class="navmenu d-flex align-items-center">
        <ul class="d-flex mb-0 me-4">
          <li><a href="doctor-dashboard.php" class="active">Dashboard</a></li>
         </ul>
                 
        <a class="nav-link text-danger" href="logout.php">Logout</a>
      </nav>
     
    </div>
  </div>
</header>

<style>
/* Navbar container */
.header {
    min-height: 80px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

/* Doctor profile styling */
.doctor-photo {
    object-fit: cover;
    border: 3px solid #fff;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.doctor-name {
    font-weight: 600;
    color: #222;
    white-space: nowrap;
}

/* Logo separator */
.border-left {
    border-left: 2px solid rgba(0,0,0,0.15) !important;
    height: 40px;
}

/* Navigation items */
.navmenu ul li a {
    font-size: 1.1rem;
    padding: 10px 15px;
}

/* Logout button */
.cta-btn {
    padding: 8px 20px !important;
    font-size: 1.1rem !important;
    font-weight: 500;
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .header {
        height: auto !important;
        padding: 15px 0;
    }
    .doctor-photo {
        width: 50px !important;
        height: 50px !important;
    }
    .border-left {
        border-left: none !important;
        padding-left: 0 !important;
    }
    .navmenu ul li a {
        padding: 8px 12px;
    }
}
</style>