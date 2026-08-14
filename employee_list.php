<?php
include("db.php");

$q = mysqli_query($conn,"SELECT * FROM udemy_employees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Employee Management</title>

<link rel="stylesheet" href="employee_list.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

.action-icon{
    width:38px;
    height:38px;
    display:inline-flex;
    justify-content:center;
    align-items:center;
    border-radius:8px;
    color:#fff;
    text-decoration:none;
    margin:0 3px;
    transition:.3s;
}

.action-icon.edit{
    background:#2563eb;
}

.action-icon.edit:hover{
    background:#1d4ed8;
}

.action-icon.delete{
    background:#dc2626;
}

.action-icon.delete:hover{
    background:#b91c1c;
}

</style>

</head>

<body>

<div class="employee-card">

    <div class="employee-header">

        <div>

            <h2>
                <i class="fa-solid fa-users"></i>
                Employee Management
            </h2>

            <p>Manage all teaching and non-teaching employees</p>

        </div>

        <div>

            <a href="employee_add.php" class="add-btn">

                <i class="fa-solid fa-user-plus"></i>

                Add Employee

            </a>

        </div>

    </div>

    <div style="overflow-x:auto;">

    <table class="table">

        <thead>

        <tr>

            <th>#</th>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Type</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Status</th>
            <th>Action</th>

        </tr>

        </thead>

        <tbody>

        <?php
        $i=1;

        while($r=mysqli_fetch_assoc($q))
        {
        ?>

        <tr>

            <td><?=$i++?></td>

            <td><?=$r['employee_code']?></td>

            <td><?=$r['name']?></td>

            <td><?=$r['department']?></td>

            <td><?=$r['designation']?></td>

            <td><?=$r['employee_type']?></td>

            <td><?=$r['email']?></td>

            <td><?=$r['mobile']?></td>

            <td>

            <?php
            if($r['status']=="Active"){
                echo "<span class='status-active'>Active</span>";
            }else{
                echo "<span class='status-inactive'>Inactive</span>";
            }
            ?>

            </td>

            <td>

                <a href="employee_edit.php?id=<?=$r['id']?>" class="action-icon edit">
                    <i class="fa-solid fa-pen"></i>
                </a>

                <a href="employee_delete.php?id=<?=$r['id']?>"
                   onclick="return confirm('Delete this employee?')"
                   class="action-icon delete">

                    <i class="fa-solid fa-trash"></i>

                </a>

            </td>

        </tr>

        <?php
        }
        ?>

        </tbody>

    </table>

    </div>

</div>

</body>
</html>