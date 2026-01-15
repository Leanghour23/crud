<?php
include 'connection.php';
if (isset($_POST['btnSubmit'])) {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $insert = "INSERT INTO tbl_withphp(name,gender,email,position,salary) 
        VALUES ('$name','$gender','$email','$position','$salary')";
    $execute = mysqli_query($conn, $insert);
    if ($execute) {
        echo "<script>
        alert('Data Inserted Successfully');
        window.location.href='FromwithMySQL.php';
    </script>";
        exit();
    }
}
