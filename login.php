<?php
session_start();
include 'includes/connect.php'; 
define('SALT' , 'd#f453dd');
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];
   $password_user = md5(SALT.md5(SALT.$password));
    // Check users table
    $user_query = "SELECT * FROM users WHERE email = '$email' AND password = '$password_user'";
    $user_result = mysqli_query($con, $user_query);
    
    // Check admins table if user not found
    if(mysqli_num_rows($user_result) == 0) {
        $admin_query = "SELECT * FROM admins WHERE username = '$email' AND password = '$password'";
        $admin_result = mysqli_query($con, $admin_query);
    }
    //check doctor if user is not found and admin is not found
    if((mysqli_num_rows($user_result) == 0 )&& (mysqli_num_rows($admin_result) == 0)) {
        $doctor_query = "SELECT * FROM doctors WHERE contact_info = '$email' AND doc_pass = '$password_user'";
        $doctor_result = mysqli_query($con, $doctor_query);

    }
    if(mysqli_num_rows($user_result) == 1) {
        $user = mysqli_fetch_assoc($user_result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        header("Location: index.php");
        exit();
    } 
    elseif(mysqli_num_rows($admin_result) == 1) {
        $admin = mysqli_fetch_assoc($admin_result);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        header("Location: admin-dashboard.php");
        exit();
    }
     elseif(mysqli_num_rows($doctor_result) == 1) {
        $doctor = mysqli_fetch_assoc($doctor_result);
        $_SESSION['doctor_id'] = $doctor['id'];
        $_SESSION['username'] = $doctor['name'];
        header("Location: doctor-dashboard.php");
        exit();
    }
    else {
        $error = "Invalid email/username or password";
    }
}
?>

<?php include 'includes/header.php'; ?>
<body>
<?php include 'includes/navbar.php'; ?>

<main class="main">
  <div class="page-title" data-aos="fade">
    <div class="heading">
      <div class="container text-center">
        <h1>Login</h1>
        <p>Access your account to book appointments and view your profile.</p>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="index.php">Home</a></li>
          <li class="current">Login</li>
        </ol>
      </div>
    </nav>
  </div>

  <section class="starter-section section">
    <div class="container" data-aos="fade-up" style="max-width: 500px;">
      <?php if($error){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php }?>
      
      <form method="post" action="login.php">
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Login</button>
        </div>
        <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register</a></p>
        <p class="mt-2 text-center">Want to change your current password? <a href="change_password.php">Change Password</a></p>
      </form>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>