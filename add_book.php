<?php 
include "db1.php";

$message = "";

if(isset($_POST['add'])){
    $name   = $_POST['book_name'];
    $author = $_POST['author'];
    $qty    = $_POST['quantity'];

    if($conn->query("INSERT INTO books(book_name,author,quantity) 
                     VALUES('$name','$author','$qty')")){
        $message = "<div class='alert alert-success'>Book Added Successfully ✅</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: ".$conn->error."</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .card{
            border-radius: 20px;
        }
        .btn-custom{
            background-color: #764ba2;
            color: white;
            font-weight: bold;
        }
        .btn-custom:hover{
            background-color: #5a3a8a;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width: 400px;">

        <h3 class="text-center mb-4">📚 Add New Book</h3>

        <?php echo $message; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Book Name</label>
                <input type="text" name="book_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" min="1" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="add" class="btn btn-custom">
                    Add Book
                </button>
            </div>

        </form>

        <div class="text-center mt-3">
            <a href="home.php" class="text-decoration-none">⬅ Back to Dashboard</a>
        </div>

    </div>
</div>

</body>
</html>