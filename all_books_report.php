<?php
include "db1.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issued & Returned Books Report</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #1d2b64, #f8cdda);
        }
        .card{
            border-radius: 20px;
        }
        .table thead{
            background-color: #1d2b64;
            color: white;
        }
        .badge{
            padding: 8px 12px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="card shadow-lg p-4">

        <h3 class="text-center mb-4">📚 Issued & Returned Books Report</h3>

        <?php

        $query = "
            SELECT s.student_name,
                   b.book_name,
                   b.department as book_dept,
                   i.issue_date,
                   i.return_date,
                   i.status
            FROM issued_books i
            JOIN students s ON i.student_id = s.student_id
            JOIN books b ON i.book_code = b.book_code
            ORDER BY i.issue_date DESC
        ";

        $result = $conn->query($query);

        if($result->num_rows > 0){
        ?>

        <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Student Name</th>
                    <th>Book Name</th>
                    <th>Department</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php
            while($row = $result->fetch_assoc()){

                $today = date("Y-m-d");

                if($row['status'] == 'Issued' && $row['return_date'] < $today){
                    $status_display = "<span class='badge bg-danger'>Overdue</span>";
                }
                elseif($row['status'] == 'Issued'){
                    $status_display = "<span class='badge bg-warning text-dark'>Issued</span>";
                }
                else{
                    $status_display = "<span class='badge bg-success'>Returned</span>";
                }

                echo "<tr>
                        <td>{$row['student_name']}</td>
                        <td class='text-start'>{$row['book_name']}</td>
                        <td><small class='fw-bold'>{$row['book_dept']}</small></td>
                        <td>{$row['issue_date']}</td>
                        <td>{$row['return_date']}</td>
                        <td>$status_display</td>
                      </tr>";
            }
            ?>

            </tbody>
        </table>
        </div>

        <?php
        } else {
            echo "<div class='alert alert-danger text-center'>No Records Found</div>";
        }
        ?>

        <div class="text-center mt-3">
            <a href="home.php" class="btn btn-dark">⬅ Back to Dashboard</a>
        </div>

    </div>
</div>

</body>
</html>