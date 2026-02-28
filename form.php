<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>University Admission Portal</title>
<style>

body{
    margin:0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:white;
    width:500px;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
}

h2{
    text-align:center;
    margin-bottom:30px;
    color:#2c5364;
}

input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

button{
    width:100%;
    padding:12px;
    background:#2c5364;
    color:white;
    border:none;
    border-radius:25px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#203a43;
}

</style>
</head>
<body>

<div class="container">
<h2>Student Admission Form</h2>

<form action="students.php" method="post">

<input type="text" name="regno" placeholder="Registration Number" required>
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>

<select name="department" required>
<option value="">Select Department</option>
<option>Computer Science</option>
<option>Information Technology</option>
<option>Business Management</option>
<option>Biotechnology</option>
</select>

<select name="semester" required>
<option value="">Select Semester</option>
<option>1</option><option>2</option><option>3</option>
<option>4</option><option>5</option><option>6</option>
<option>7</option><option>8</option>
</select>

<select name="status" required>
<option value="">Select Status</option>
<option>Active</option>
<option>Pending</option>
<option>Graduated</option>
</select>

<button type="submit" name="insert">Submit Application</button>

</form>
</div>

</body>
</html>