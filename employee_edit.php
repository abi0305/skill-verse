<?php
include("db.php");

if (!isset($_GET['id'])) {
    die("Invalid Employee ID");
}

$id = (int)$_GET['id'];

// Fetch employee details
$q = mysqli_query($conn, "SELECT * FROM udemy_employees WHERE id='$id'");

if (mysqli_num_rows($q) == 0) {
    die("Employee not found.");
}

$row = mysqli_fetch_assoc($q);

// Update employee
if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = $_POST['dob'];
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $employee_type = mysqli_real_escape_string($conn, $_POST['employee_type']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $experience = $_POST['experience'];
    $joining_date = $_POST['joining_date'];
    $salary = $_POST['salary'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "UPDATE udemy_employees SET
        name='$name',
        email='$email',
        mobile='$mobile',
        gender='$gender',
        dob='$dob',
        department='$department',
        designation='$designation',
        employee_type='$employee_type',
        qualification='$qualification',
        experience='$experience',
        joining_date='$joining_date',
        salary='$salary',
        address='$address',
        status='$status'
        WHERE id='$id'
    ");

    echo "<script>
            alert('Employee Updated Successfully');
            window.location='udemy_admin.php?students#emp_list';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Edit Employee</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($row['name']) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= htmlspecialchars($row['email']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control"
                            value="<?= htmlspecialchars($row['mobile']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Gender</label>

                        <select name="gender" class="form-select">

                            <option value="Male" <?= ($row['gender']=="Male")?"selected":"" ?>>Male</option>

                            <option value="Female" <?= ($row['gender']=="Female")?"selected":"" ?>>Female</option>

                            <option value="Other" <?= ($row['gender']=="Other")?"selected":"" ?>>Other</option>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" class="form-control"
                            value="<?= $row['dob'] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Department</label>
                        <input type="text" name="department" class="form-control"
                            value="<?= htmlspecialchars($row['department']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Designation</label>
                        <input type="text" name="designation" class="form-control"
                            value="<?= htmlspecialchars($row['designation']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Employee Type</label>

                        <select name="employee_type" class="form-select">

                            <?php
                            $types = [
                                "Teaching",
                                "Non-Teaching",
                                "Administration",
                                "HR",
                                "Accounts",
                                "Library",
                                "Lab Assistant",
                                "Security",
                                "Office Staff"
                            ];

                            foreach($types as $type){
                                $selected = ($row['employee_type']==$type) ? "selected" : "";
                                echo "<option value='$type' $selected>$type</option>";
                            }
                            ?>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Qualification</label>
                        <input type="text" name="qualification" class="form-control"
                            value="<?= htmlspecialchars($row['qualification']) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Experience (Years)</label>
                        <input type="number" name="experience" class="form-control"
                            value="<?= $row['experience'] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" class="form-control"
                            value="<?= $row['joining_date'] ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Salary</label>
                        <input type="number" step="0.01" name="salary" class="form-control"
                            value="<?= $row['salary'] ?>">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($row['address']) ?></textarea>
                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Status</label>

                        <select name="status" class="form-select">

                            <option value="Active" <?= ($row['status']=="Active")?"selected":"" ?>>
                                Active
                            </option>

                            <option value="Inactive" <?= ($row['status']=="Inactive")?"selected":"" ?>>
                                Inactive
                            </option>

                        </select>

                    </div>

                    <div class="col-md-12">

                        <button type="submit" name="update" class="btn btn-success">
                            Update Employee
                        </button>

                        <a href="employee_list.php" class="btn btn-secondary">
                            Cancel
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>