<?php
    include 'includes/connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) { 
    if (!empty($_POST['doctor_name']) && !empty($_POST['doctor_specialty']) && !empty($_POST['doctor_email']) ) {
        $doctor_name = $_POST['doctor_name'];
        $doctor_specialty = $_POST['doctor_specialty'];
        $doctor_email = $_POST['doctor_email'];

        mysqli_query($con, "INSERT INTO doctors (name, specialty , contact_info) VALUES ('$doctor_name', '$doctor_specialty' , '$doctor_email')");
    }
     
    mysqli_close($con); 
    
}
?>