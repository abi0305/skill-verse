<!DOCTYPE html>
<html>
<head>
    <title>College Library Portal</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            font-family: Arial, sans-serif;
        }

        .dashboard-card {
            border-radius: 15px;
            transition: 0.3s;
            cursor: pointer;
        }

        .dashboard-card:hover {
            transform: scale(1.05);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.3);
        }

        .card a {
            text-decoration: none;
            color: white;
        }

        .title {
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <h1 class="text-center mb-5 title">📚 College Library Management</h1>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white dashboard-card text-center p-4">
                <a href="add_stu.php">
                    <h4>Add Student</h4>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white dashboard-card text-center p-4">
                <a href="add_book.php">
                    <h4>Add Book</h4>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-white dashboard-card text-center p-4">
                <a href="issue_book.php">
                    <h4>Issue Book</h4>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-danger text-white dashboard-card text-center p-4">
                <a href="return_book.php">
                    <h4>Return Book</h4>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white dashboard-card text-center p-4">
                <a href="view_issued.php">
                    <h4>View Issued Books</h4>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-white dashboard-card text-center p-4">
                <a href="all_books_report.php">
                    <h4>Books Report</h4>
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>