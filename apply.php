<?php
session_start();
include("config.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Hostel Application Form</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.form-box{
    width:60%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
}

h2{
    text-align:center;
    color:#002147;
}

input, select, textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    width:100%;
    padding:12px;
    background:#002147;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:red;
}

</style>

</head>

<body>

<div class="form-box">

<h2>Hostel Admission Form</h2>

<form action="save_apply.php" method="POST" enctype="multipart/form-data">

<input type="text" name="full_name" placeholder="Full Name" required>

<input type="text" name="father_name" placeholder="Father Name" required>

<input type="text" name="mother_name" placeholder="Mother Name" required>

<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
</select>

<input type="date" name="dob" required>

<input type="text" name="mobile" placeholder="Mobile Number" required>

<input type="email" name="email" placeholder="Email" required>

<textarea name="address" placeholder="Address"></textarea>

<input type="text" name="college" placeholder="College Name">

<input type="text" name="course" placeholder="Course">

<input type="text" name="year" placeholder="Year">

<input type="text" name="branch" placeholder="Branch">

<select name="room_type">
<option>2 Sharing</option>
<option>3 Sharing</option>
<option>4 Sharing</option>
</select>

<input type="text" name="parent_mobile" placeholder="Parent Mobile">

<input type="text" name="aadhar" placeholder="Aadhar Number">

<!-- FILE UPLOAD -->
<label>Upload Photo:</label>
<input type="file" name="photo" required>

<label>Upload Aadhar:</label>
<input type="file" name="aadhar_file" required>

<button type="submit" name="submit">Submit Application</button>

</form>

</div>

</body>
</html>