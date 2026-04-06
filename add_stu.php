<?php
include "db1.php";

$message = "";

if(isset($_POST['add'])){

    $stu_id = $_POST['student_id'];
    $name   = $_POST['student_name'];
    $dept   = $_POST['department'];
    $year   = $_POST['year'];

    $sql = "INSERT INTO students (student_id, student_name, department, year)
            VALUES ('$stu_id','$name','$dept','$year')";

    if($conn->query($sql)){
        $message = "<div class='alert alert-success'>Student Added Successfully ✅</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #2b5876, #4e4376);
        }
        .card{
            border-radius: 20px;
        }
        .btn-custom{
            background-color: #4e4376;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover{
            background-color: #372f5f;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 450px;">

        <h3 class="text-center mb-4">🎓 Add New Student</h3>

        <?php echo $message; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="number" name="student_id" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Student Name</label>
                <input type="text" name="student_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Department</label>
                <input type="text" name="department" class="form-control" placeholder="e.g. CSE, ECE, MECH" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Year</label>
                <select name="year" class="form-select" required>
                    <option value="">Select Year</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" name="add" class="btn btn-custom">
                    Add Student
                </button>
            </div>

        </form>

        <div class="text-center mt-3">
            <a href="home.php" class="text-decoration-none text-dark fw-bold">
                ⬅ Back to Dashboard
            </a>
        </div>

    </div>
</div>

</body>
</html>