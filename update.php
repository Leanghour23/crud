<?php
    include 'connection.php';

    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $gender   = $_POST['gender'];
    $email    = $_POST['email'];
    $position = $_POST['position'];
    $salary   = $_POST['salary'];

    $update = "UPDATE tbl_withphp 
            SET name='$name',
                gender='$gender',
                email='$email',
                position='$position',
                salary='$salary'
            WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        echo "<script>
            alert('Data Edited Successfully');
            window.location.href='tablewithMySQL.php';
        </script>";
    }
