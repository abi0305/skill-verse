<?php
include("db.php");

if(isset($_POST['save'])){

    $employee_code = "EMP".rand(1000,9999);

    $name=$_POST['name'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $gender=$_POST['gender'];
    $dob=$_POST['dob'];
    $department=$_POST['department'];
    $designation=$_POST['designation'];
    $employee_type=$_POST['employee_type'];
    $qualification=$_POST['qualification'];
    $experience=$_POST['experience'];
    $joining_date=$_POST['joining_date'];
    $salary=$_POST['salary'];
    $address=$_POST['address'];
    $status=$_POST['status'];

    mysqli_query($conn,"INSERT INTO udemy_employees
    (
    employee_code,
    name,
    email,
    mobile,
    gender,
    dob,
    department,
    designation,
    employee_type,
    qualification,
    experience,
    joining_date,
    salary,
    address,
    status
    )

    VALUES
    (
    '$employee_code',
    '$name',
    '$email',
    '$mobile',
    '$gender',
    '$dob',
    '$department',
    '$designation',
    '$employee_type',
    '$qualification',
    '$experience',
    '$joining_date',
    '$salary',
    '$address',
    '$status'
    )");

    header("Location: employee_list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Add Employee</h3>


<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Mobile</label>
<input type="text" name="mobile" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Gender</label>

<select name="gender" class="form-control">

<option>Male</option>
<option>Female</option>
<option>Other</option>

</select>

</div>

<div class="col-md-6 mb-3">
<label>DOB</label>
<input type="date" name="dob" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Department</label>
<input type="text" name="department" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Designation</label>
<input type="text" name="designation" class="form-control">
</div>

<div class="col-md-6 mb-3">

<label>Employee Type</label>

<select name="employee_type" class="form-control">

<option>Teaching</option>
<option>Non-Teaching</option>
<option>Administration</option>
<option>HR</option>
<option>Accounts</option>
<option>Library</option>
<option>Lab Assistant</option>
<option>Security</option>
<option>Office Staff</option>

</select>

</div>

<div class="col-md-6 mb-3">
<label>Qualification</label>
<input type="text" name="qualification" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Experience</label>
<input type="number" name="experience" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Joining Date</label>
<input type="date" name="joining_date" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label>Salary</label>
<input type="number" name="salary" class="form-control">
</div>

<div class="col-md-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option>Active</option>
<option>Inactive</option>

</select>

</div>

<div class="col-md-12">

<button class="btn btn-primary" name="save">
Save Employee
</button>

</div>

</div>

</form>

</div>

</body>
</html>