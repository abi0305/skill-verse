<?php 
include "db1.php";

$message = "";

if(isset($_POST['return'])){
    $student_id = mysqli_real_escape_string($conn, $_POST['student_reg_no']);
    $book_code  = mysqli_real_escape_string($conn, $_POST['book_code']);

    // Check if this book is currently issued to THIS student
    $data = $conn->query("SELECT id FROM issued_books 
                          WHERE book_code='$book_code' 
                          AND student_id='$student_id'
                          AND status='Issued'
                          LIMIT 1");

    if($data && $data->num_rows > 0){
        $row = $data->fetch_assoc();
        $issue_id = $row['id'];

        // Update issued_books table
        $conn->query("UPDATE issued_books SET status='Returned' WHERE id='$issue_id'");

        // Increase quantity
        $conn->query("UPDATE books SET quantity=quantity+1 WHERE book_code='$book_code'");

        $message = "<div class='alert alert-success border-0 shadow-sm'>✨ Book Returned Successfully! ✅</div>";
    } else {
        $message = "<div class='alert alert-danger border-0 shadow-sm'>❌ This book is not currently issued to this student.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Library Book | UCER</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body { background: #f0fdf4; font-family: 'Inter', sans-serif; }
        .main-card { border: none; border-radius: 20px; overflow: hidden; }
        .header-bg { background: linear-gradient(135deg, #065f46, #10b981); color: white; padding: 30px; text-align: center; }
        .btn-custom { background: #10b981; color: white; border-radius: 12px; padding: 12px; font-weight: 600; transition: 0.3s; border: none; }
        .btn-custom:hover { background: #065f46; color: white; transform: translateY(-2px); }
        .scanner-box { background: #fff; border: 2px dashed #10b981; padding: 20px; border-radius: 15px; margin-bottom: 20px; }
        #reader { width: 100%; border-radius: 10px; overflow: hidden; display: none; background: #000; }
        .book-details-card { background: #f0fdf4; border: 1px solid #d1fae5; border-radius: 15px; padding: 20px; margin-top: 20px; }
        .form-control[readonly] { background-color: #f8fafc; cursor: not-allowed; color: #475569; }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card main-card shadow-xl">
                <div class="header-bg">
                    <i class="fas fa-undo fa-3x mb-3"></i>
                    <h2 class="mb-0">Book Circulation : Return</h2>
                    <p class="mb-0 opacity-75">Automated return processing via barcode scan</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <?php echo $message; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="fw-bold mb-2">Student Information</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-white"><i class="fas fa-id-card text-success"></i></span>
                                    <input type="text" name="student_reg_no" class="form-control" placeholder="Enter Student Register Number" required>
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <div class="scanner-box">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="fw-bold m-0"><i class="fas fa-barcode me-2"></i> Scan or Type Barcode</label>
                                        <div class="btn-group">
                                            <button type="button" id="start-btn" class="btn btn-success btn-sm px-3">
                                                <i class="fas fa-camera me-1"></i> Start Camera
                                            </button>
                                            <button type="button" id="search-btn" class="btn btn-outline-success btn-sm px-3">
                                                <i class="fas fa-search me-1"></i> Fetch
                                            </button>
                                            <button type="button" id="stop-btn" class="btn btn-danger btn-sm px-3 d-none">
                                                Stop Camera
                                            </button>
                                        </div>
                                    </div>
                                    <div id="reader"></div>
                                    <input type="text" id="barcode-input" name="barcode" class="form-control form-control-lg mt-3" placeholder="Click Fetch after typing barcode...">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="book-details-card">
                                    <h6 class="text-success fw-bold mb-3"><i class="fas fa-book-open me-2"></i> Book Information</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="small fw-bold">Book ID (Required)</label>
                                            <input type="text" name="book_code" id="view-id" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="small fw-bold">Title</label>
                                            <input type="text" id="view-name" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold">Author</label>
                                            <input type="text" id="view-author" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold">Department</label>
                                            <input type="text" id="view-dept" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold">Publisher</label>
                                            <input type="text" id="view-publisher" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold">Edition/Year</label>
                                            <input type="text" id="view-edition" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <button type="submit" name="return" class="btn btn-custom w-100 shadow-sm">
                                    <i class="fas fa-check-double me-2"></i> Process Return
                                </button>
                                <div class="text-center mt-4">
                                    <a href="librarian_dashboard.php" class="text-decoration-none text-muted small">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const html5QrCode = new Html5Qrcode("reader");
    const barcodeInput = document.getElementById("barcode-input");
    const startBtn = document.getElementById("start-btn");
    const stopBtn = document.getElementById("stop-btn");
    const searchBtn = document.getElementById("search-btn");

    function fetchBookDetails(barcode) {
        if(!barcode) return;
        fetch(`get_book_details.php?barcode=${barcode}`)
            .then(res => res.json())
            .then(data => {
                if(data.error) {
                    alert("Book not found! ❌ You can enter the ID manually.");
                    document.getElementById("view-id").focus();
                } else {
                    document.getElementById("view-id").value = data.book_code;
                    document.getElementById("view-name").value = data.book_name;
                    document.getElementById("view-author").value = data.author;
                    document.getElementById("view-dept").value = data.department;
                    document.getElementById("view-publisher").value = data.publisher;
                    document.getElementById("view-edition").value = `${data.edition} (${data.publisher_year})`;
                }
            });
    }

    function onScanSuccess(decodedText) {
        barcodeInput.value = decodedText;
        fetchBookDetails(decodedText);
        stopScanner();
    }

    function stopScanner() {
        html5QrCode.stop().then(() => {
            document.getElementById("reader").style.display = "none";
            startBtn.classList.remove("d-none");
            stopBtn.classList.add("d-none");
        });
    }

    startBtn.addEventListener("click", () => {
        document.getElementById("reader").style.display = "block";
        startBtn.classList.add("d-none");
        stopBtn.classList.remove("d-none");
        html5QrCode.start({ facingMode: "environment" }, { fps: 10, qrbox: 250 }, onScanSuccess);
    });

    stopBtn.addEventListener("click", stopScanner);
    
    searchBtn.addEventListener("click", () => fetchBookDetails(barcodeInput.value));

    barcodeInput.addEventListener("keypress", (e) => {
        if(e.key === "Enter") {
            e.preventDefault();
            fetchBookDetails(barcodeInput.value);
        }
    });
</script>

</body>
</html>