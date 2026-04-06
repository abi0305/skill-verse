<?php 
include "db1.php";

$message = "";

if(isset($_POST['return'])){

    $book_code = $_POST['book_code'];

    // Get issued record for this book (only if still issued)
    $data = $conn->query("SELECT id FROM issued_books 
                          WHERE book_code='$book_code' 
                          AND status='Issued'
                          LIMIT 1");

    if($data && $data->num_rows > 0){

        $row = $data->fetch_assoc();
        $issue_id = $row['id'];

        // Update issued_books table
        $conn->query("UPDATE issued_books 
                      SET status='Returned' 
                      WHERE id='$issue_id'");

        // Increase quantity
        $conn->query("UPDATE books 
                      SET quantity=quantity+1 
                      WHERE book_code='$book_code'");

        $message = "<div class='alert alert-success'>Book Returned Successfully ✅</div>";

    } else {
        $message = "<div class='alert alert-danger'>This Book is Not Currently Issued ❌</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }
        .card{
            border-radius: 20px;
        }
        .btn-custom{
            background-color: #11998e;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover{
            background-color: #0e7c73;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 450px;">

        <h3 class="text-center mb-4">📕 Return Book</h3>

        <?php echo $message; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Select Book</label>
                <select name="book_code" class="form-select" required>
                    <option value="">Select Book</option>

                    <?php
                    $books = $conn->query("SELECT book_code, book_name FROM books");

                    while($row = $books->fetch_assoc()){
                        echo "<option value='".$row['book_code']."'>
                                ".$row['book_name']."
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" name="return" class="btn btn-custom">
                    Return Book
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