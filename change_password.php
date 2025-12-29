<?php 
session_start(); 
include 'includes/connect.php';  
define('SALT' , 'd#f453dd'); 
$error = ''; 
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($email) || empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required";
    } elseif ($new_password != $confirm_password) {
        $error = "New passwords do not match";
    } elseif (!isStrong($new_password)) {
        $error = "Password must be at least 8 characters and include uppercase, lowercase, a number, and a special character.";
    } else {
        
        // Check users table first
        $current_password_hash = md5(SALT.md5(SALT.$current_password));
        $user_query = "SELECT * FROM users WHERE email = '$email' AND password = '$current_password_hash'";
        $user_result = mysqli_query($con, $user_query);
        
        if (mysqli_num_rows($user_result) == 1) {
            // Update user password
            $new_password_hash = md5(SALT.md5(SALT.$new_password));
            $update_query = "UPDATE users SET password = '$new_password_hash' WHERE email = '$email'";
            
            if (mysqli_query($con, $update_query)) {
                $success = "Password changed successfully! You can now login with your new password.";
            } else {
                $error = "Failed to update password. Please try again.";
            }
        } else {
            // Check admins table
            $admin_query = "SELECT * FROM admins WHERE username = '$email' AND password = '$current_password'";
            $admin_result = mysqli_query($con, $admin_query);
            
            if (mysqli_num_rows($admin_result) == 1) {
                // Update admin password
                $update_query = "UPDATE admins SET password = '$new_password' WHERE username = '$email'";
                
                if (mysqli_query($con, $update_query)) {
                    $success = "Password changed successfully! You can now login with your new password.";
                } else {
                    $error = "Failed to update password. Please try again.";
                }
            } else {
                // Check doctors table
                $doctor_query = "SELECT * FROM doctors WHERE contact_info = '$email' AND doc_pass = '$current_password'";
                $doctor_result = mysqli_query($con, $doctor_query);
                
                if (mysqli_num_rows($doctor_result) == 1) {
                    // Update doctor password
                    $update_query = "UPDATE doctors SET doc_pass = '$new_password' WHERE contact_info = '$email'";
                    
                    if (mysqli_query($con, $update_query)) {
                        $success = "Password changed successfully! You can now login with your new password.";
                    } else {
                        $error = "Failed to update password. Please try again.";
                    }
                } else {
                    $error = "Invalid email or current password";
                }
            }
        }
    }
}

function isStrong($p)
{
    $strong = false;
    $uppercase = preg_match('@[A-Z]@', $p);
    $lowercase = preg_match('@[a-z]@', $p);
    $number    = preg_match('@[0-9]@', $p);
    $specialChars = preg_match('@[^\w]@', $p);
    $c = strlen($p);
  
    if ($uppercase && $lowercase && $number && $specialChars && $c >= 8 )
       { 
        $strong = true; 
      } 
    return $strong; 
}
?>

<?php include 'includes/header.php'; ?>
<body>
<?php include 'includes/navbar.php'; ?>

<main class="main">
  <div class="page-title" data-aos="fade">
    <div class="heading">
      <div class="container text-center">
        <h1>Change Password</h1>
        <p>Update your account password for security.</p>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="index.php">Home</a></li>
          <li class="current">Change Password</li>
        </ol>
      </div>
    </nav>
  </div>

  <section class="starter-section section">
    <div class="container" data-aos="fade-up" style="max-width: 500px;">
      <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>
      
      <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php endif; ?>
      
      <form method="post" action="change_password.php">
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <label for="current_password" class="form-label">Current Password</label>
          <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password" required>
        </div>
        <div class="mb-3">
          <label for="new_password" class="form-label">New Password</label>
          <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
        </div>
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirm New Password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Change Password</button>
        </div>
        <p class="mt-3 text-center"><a href="login.php">Back to Login</a></p>
      </form>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>