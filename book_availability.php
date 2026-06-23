<?php 
include "db1.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Availability</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }
        .card{
            border-radius: 20px;
        }
        .table thead{
            background-color: #11998e;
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

        <h3 class="text-center mb-4">📖 Check Book Availability</h3>

        <?php
        $query = "SELECT * FROM books ORDER BY book_name ASC";
        $result = $conn->query($query);

        if($result && $result->num_rows > 0){
        ?>

        <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle bg-white overflow-hidden shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th class="py-3">Book ID</th>
                    <th class="py-3 text-start">Book Details</th>
                    <th class="py-3">Department</th>
                    <th class="py-3">Publisher & Edition</th>
                    <th class="py-3">Barcode</th>
                    <th class="py-3">Quantity</th>
                    <th class="py-3">Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            while($row = $result->fetch_assoc()){
                $status_display = ($row['quantity'] > 0) 
                    ? "<span class='badge bg-success shadow-sm rounded-pill'>Available</span>" 
                    : "<span class='badge bg-danger shadow-sm rounded-pill'>Out of Stock</span>";

                echo "<tr>
                        <td class='fw-bold text-muted'>#{$row['book_code']}</td>
                        <td class='text-start'>
                            <div class='fw-bold text-dark'>{$row['book_name']}</div>
                            <div class='small text-secondary mb-1'><i class='fas fa-user-edit me-1'></i> {$row['author']}</div>
                            <div class='text-[10px] text-gray-500 italic mt-1 line-clamp-1' title='".htmlspecialchars($row['description'])."'>
                                <i class='fas fa-info-circle me-1'></i> {$row['description']}
                            </div>
                        </td>
                        <td><span class='badge bg-info text-dark small'>{$row['department']}</span></td>
                        <td>
                            <div class='small fw-semibold'>{$row['publisher']}</div>
                            <div class='text-[11px] text-muted'>{$row['edition']} " . ($row['publisher_year'] ? "({$row['publisher_year']})" : "") . "</div>
                        </td>
                        <td><code class='text-primary small'>{$row['barcode']}</code></td>
                        <td><span class='badge bg-light text-dark border'>{$row['quantity']}</span></td>
                        <td>$status_display</td>
                      </tr>";
            }
            ?>
            </tbody>
        </table>
        </div>

        <?php
        } else {
            echo "<div class='alert alert-warning text-center'>No Books Found in the Library 📚</div>";
        }
        ?>

        <div class="text-center mt-3">
            <a href="home.php" class="btn btn-dark">⬅ Back to Dashboard</a>
        </div>

    </div>
</div>

</body>
</html>
