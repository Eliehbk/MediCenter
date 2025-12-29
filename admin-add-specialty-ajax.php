<?php
    include 'includes/connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) { 
    if (!empty($_POST['Dr_Name']) && !empty($_POST['Specialty_Name'])   ) {
        $Specialty_Name = $_POST['Specialty_Name'];
        $Dr_Name = $_POST['Dr_Name'];
        

        mysqli_query($con, "INSERT INTO doctors (name, specialty  ) VALUES ('$Dr_Name', '$Specialty_Name' )");
    }
     
    mysqli_close($con); 
    
}
?>