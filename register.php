<?php
session_start();
include 'includes/connect.php';
define('SALT' , 'd#f453dd');
$error = '';
$success = '';
$fullname = $email = '';

if (isset($_POST['submit'])) {
    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

   
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if email exists in users table
        $check_email = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($con, $check_email);

        if (mysqli_num_rows($result) > 0) {
            $error = "Email already registered";
        } else { 
            // Check if email exists in doctors table without password
            $check_doctor = "SELECT * FROM doctors WHERE contact_info = '$email' AND (doc_pass IS NULL OR doc_pass = '')";
            $doctor_result = mysqli_query($con, $check_doctor);
            
            if (mysqli_num_rows($doctor_result) > 0) {
                // Doctor exists without password, update their password
                if(isStrong($password)){
                    $hashed_password = md5(SALT.md5(SALT.$password));
                    
                    $update_doctor = "UPDATE doctors SET doc_pass = '$hashed_password' WHERE contact_info = '$email'";
                    
                    if (mysqli_query($con, $update_doctor)) {
                        $success = "Doctor account activated! You can now login as a doctor.";
                        $fullname = $email = ''; 
                    } else {
                        $error = "Failed to activate doctor account: " . mysqli_error($con);
                    }
                } else {
                    $error = "Password must be at least 8 characters and include uppercase, lowercase, a number, and a special character.";
                }
            } else {
                // Regular user registration
                if(isStrong($password)){
                    $hashed_password = md5(SALT.md5(SALT.$password));

                    $insert_query = "INSERT INTO users (name, email, password, created_at)
                                     VALUES ('$fullname', '$email', '$hashed_password', NOW())";

                    if (mysqli_query($con, $insert_query)) {
                        $success = "Registration successful! You can now login.";
                        $fullname = $email = ''; 
                    } else {
                        $error = "Registration failed: " . mysqli_error($con);
                    }
                } else {
                    $error = "Password must be at least 8 characters and include uppercase, lowercase, a number, and a special character.";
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
  
    if ($uppercase && $lowercase &&
     $number &&  $specialChars &&
    $c  > 8 )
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
        <h1>Register</h1>
        <p>Create an account to book appointments and manage your profile.</p>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="index.php">Home</a></li>
          <li class="current">Register</li>
        </ol>
      </div>
    </nav>
  </div>

  <section class="starter-section section">
    <div class="container" data-aos="fade-up" style="max-width: 500px;">
      <?php if ($error){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php } ?>

      <?php if ($success){ ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php } ?>

      <form method="post" action="register.php">
        <div class="mb-3">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text" class="form-control" id="fullname" name="fullname"
                 value="<?php echo htmlspecialchars($fullname); ?>"
                 placeholder="Your full name" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email address</label>
          <input type="email" class="form-control" id="email" name="email"
                 value="<?php echo htmlspecialchars($email); ?>"
                 placeholder="Enter email" required>
        </div>
        
        <div class="mb-3">
          <label for="password" class="form-label">Create Password</label>
          <input type="password" class="form-control" id="password" name="password"
                 placeholder="Enter password" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-primary" name="submit">Register</button>
        </div>
        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login</a></p>
      </form>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>