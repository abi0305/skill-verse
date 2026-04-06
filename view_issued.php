<?php 
include "db1.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Issued Books</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #141e30, #243b55);
        }
        .card{
            border-radius: 20px;
        }
        .table thead{
            background-color: #243b55;
            color: white;
        }
        .badge{
            padding: 6px 12px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="card shadow-lg p-4">

        <h3 class="text-center mb-4 text-dark">📚 Issued Books Details</h3>

        <?php
        $result = $conn->query("
            SELECT i.id, s.student_name, b.book_name, 
                   i.issue_date, i.return_date, i.status
            FROM issued_books i
            JOIN students s ON i.student_id = s.student_id
            JOIN books b ON i.book_code = b.book_code
            ORDER BY i.issue_date DESC
        ");

        if($result->num_rows > 0){
        ?>

        <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Book</th>
                    <th>Issue Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php
            while($row = $result->fetch_assoc()){

                if($row['status'] == 'Issued'){
                    $status = "<span class='badge bg-warning text-dark'>Issued</span>";
                } else {
                    $status = "<span class='badge bg-success'>Returned</span>";
                }

                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['book_name']}</td>
                        <td>{$row['issue_date']}</td>
                        <td>{$row['return_date']}</td>
                        <td>$status</td>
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