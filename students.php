<?php
session_start();

if(!isset($_SESSION['students'])){
    $_SESSION['students'] = [];
}

/* INSERT */
if(isset($_POST['insert'])){
    $_SESSION['students'][] = $_POST;
    echo "<script>alert('Application Submitted Successfully');</script>";
}

/* DELETE */
if(isset($_GET['delete'])){
    unset($_SESSION['students'][$_GET['delete']]);
    $_SESSION['students'] = array_values($_SESSION['students']);
    echo "<script>alert('Record Removed');</script>";
}

/* UPDATE */
if(isset($_POST['update'])){
    $_SESSION['students'][$_POST['index']] = $_POST;
    echo "<script>alert('Record Updated Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

/* Header */
.header{
    background:#2c5364;
    color:white;
    padding:15px;
    text-align:center;
    font-size:20px;
}

/* Content */
.container{
    padding:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#2c5364;
    color:white;
}

th,td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f1f1;
}

.btn{
    padding:6px 12px;
    border:none;
    border-radius:5px;
    color:white;
    text-decoration:none;
    font-size:13px;
}

.edit{background:#ff9800;}
.delete{background:#e53935;}

.badge{
    padding:4px 8px;
    border-radius:10px;
    color:white;
}

.active{background:green;}
.pending{background:orange;}
.graduated{background:blue;}

</style>
</head>
<body>

<div class="header">Student Management Dashboard</div>

<div class="container">

<table>
<tr>
<th>Reg No</th>
<th>Name</th>
<th>Email</th>
<th>Department</th>
<th>Semester</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php
foreach($_SESSION['students'] as $index=>$s){

$statusClass = strtolower($s['status']);

echo "<tr>
<td>{$s['regno']}</td>
<td>{$s['name']}</td>
<td>{$s['email']}</td>
<td>{$s['department']}</td>
<td>{$s['semester']}</td>
<td><span class='badge $statusClass'>{$s['status']}</span></td>
<td>
<a class='btn edit' href='?edit=$index'>Edit</a>
<a class='btn delete' href='?delete=$index'>Delete</a>
</td>
</tr>";
}
?>

</table>

<br>
<a class="btn" style="background:#2c5364;" href="form.php">Add New Student</a>

</div>

</body>
</html>