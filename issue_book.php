<?php 
include "db1.php";

$message = "";

if(isset($_POST['issue'])){

    $student_id = $_POST['student_id'];
    $book_code  = $_POST['book_code'];

    // ✅ Check student exists
    $check_student = $conn->query("SELECT student_id FROM students WHERE student_id='$student_id'");

    if($check_student->num_rows == 0){

        $message = "<div class='alert alert-danger'>Invalid Student ID ❌</div>";

    } else {

        $check = $conn->query("SELECT quantity FROM books WHERE book_code='$book_code'");

        if($check && $check->num_rows > 0){

            $book = $check->fetch_assoc();

            if($book['quantity'] > 0){

                $issue_date  = date("Y-m-d");
                $return_date = date('Y-m-d', strtotime('+7 days'));

                $conn->query("INSERT INTO issued_books(student_id,book_code,issue_date,return_date) 
                              VALUES('$student_id','$book_code','$issue_date','$return_date')");

                $conn->query("UPDATE books SET quantity=quantity-1 WHERE book_code='$book_code'");

                $message = "<div class='alert alert-success'>Book Issued Successfully ✅</div>";

            } else {
                $message = "<div class='alert alert-warning'>Book Out of Stock ⚠</div>";
            }

        } else {
            $message = "<div class='alert alert-danger'>Invalid Book ❌</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #3a1c71, #d76d77, #ffaf7b);
        }
        .card{
            border-radius: 20px;
        }
        .btn-custom{
            background-color: #3a1c71;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover{
            background-color: #2b1254;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 450px;">

        <h3 class="text-center mb-4">📖 Issue Book</h3>

        <?php echo $message; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Student ID</label>
                <input type="number" name="student_id" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Select Book</label>
                <select name="book_code" class="form-select" required>
                    <option value="">Select Book</option>
                    <?php
                    $books = $conn->query("SELECT book_code, book_name FROM books");
                    while($row = $books->fetch_assoc()){
                        echo "<option value='".$row['book_code']."'>
                                ".$row['book_name']." (ID: ".$row['book_code'].")
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" name="issue" class="btn btn-custom">
                    Issue Book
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