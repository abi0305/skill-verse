<?php
session_start();
if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}
$staff_name = $_SESSION['staff'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCER Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            line-height: 1.6;
        }

        .navbar {
            background-color: #2c3e50;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .container {
            max-width: 1000px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .welcome-section {
            margin-bottom: 2.5rem;
        }

        .welcome-section h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: #666;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-decoration: none;
            color: #2c3e50;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e0e0e0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            border-color: #3498db;
        }

        .card i {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 1rem;
            display: block;
        }

        .card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .card p {
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        footer {
            text-align: center;
            margin-top: 4rem;
            padding: 2rem;
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            .container {
                margin: 1.5rem auto;
            }
        }
    </style>
    <!-- Simple icon support -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <h2>UCER Attendance Portal</h2>
        <div class="user-info">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <section class="welcome-section">
            <h1>Welcome</h1>
            <p>Select an option below to manage student records and attendance.</p>
        </section>

        <div class="dashboard-grid">
            <a href="add_student.php" class="card">
                <i class="fas fa-user-plus"></i>
                <h3>Add Student</h3>
                <p>Register new students to the system.</p>
            </a>
            <a href="studentlist.php" class="card">
                <i class="fas fa-user-plus"></i>
                <h3>Student List</h3>
                <p>To view student namelist.</p>
            </a>


            <a href="mark_attendance.php" class="card">
                <i class="fas fa-calendar-check"></i>
                <h3>Mark Attendance</h3>
                <p>Record daily student presence.</p>
            </a>

            <a href="report.php" class="card">
                <i class="fas fa-file-invoice"></i>
                <h3>View Report</h3>
                <p>Generate attendance summaries.</p>
            </a>
            <a href="master.php" class="card">
                <i class="fas fa-file-invoice"></i>
                <h3> Master Report</h3>
                <p>To view attendance report.</p>
            </a>


            <a href="defaulters.php" class="card">
                <i class="fas fa-user-slash"></i>
                <h3>Defaulters</h3>
                <p>Identify low attendance students.</p>
            </a>
        </div>
    </div>

    <footer>
        &copy; <?php echo date('Y'); ?> UCER Attendance Management System
    </footer>

</body>
</html>