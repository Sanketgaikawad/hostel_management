<?php
include("config.php");

if(isset($_POST['submit'])) {

    // form data
    $full_name = $_POST['full_name'];
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $college = $_POST['college'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $branch = $_POST['branch'];
    $room_type = $_POST['room_type'];
    $parent_mobile = $_POST['parent_mobile'];
    $aadhar = $_POST['aadhar'];

    // FILE UPLOAD PATH
    $photo = $_FILES['photo']['name'];
    $aadhar_file = $_FILES['aadhar_file']['name'];

    $tmp1 = $_FILES['photo']['tmp_name'];
    $tmp2 = $_FILES['aadhar_file']['tmp_name'];

    $folder = "uploads/";

    // create folder if not exists
    if(!is_dir($folder)){
        mkdir($folder);
    }

    move_uploaded_file($tmp1, $folder.$photo);
    move_uploaded_file($tmp2, $folder.$aadhar_file);

    // INSERT QUERY
    $sql = "INSERT INTO students
    (full_name,father_name,mother_name,gender,dob,mobile,email,address,college,course,year,branch,room_type,parent_mobile,aadhar,photo,aadhar_file,status)
    VALUES
    ('$full_name','$father_name','$mother_name','$gender','$dob','$mobile','$email','$address','$college','$course','$year','$branch','$room_type','$parent_mobile','$aadhar','$photo','$aadhar_file','Pending')";

    if(mysqli_query($conn,$sql)) {
        echo "<script>
        alert('Application Submitted Successfully!');
        window.location.href='index.html';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>