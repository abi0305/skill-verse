<?php 
include "db1.php";

$message = "";

if(isset($_POST['issue'])){
    $student_id = mysqli_real_escape_string($conn, $_POST['student_reg_no']);
    $book_code  = mysqli_real_escape_string($conn, $_POST['book_code']); // Hidden field populated by scan

    // ✅ Check student exists
    $check_student = $conn->query("SELECT student_id FROM students WHERE student_id='$student_id'");

    if($check_student->num_rows == 0){
        $message = "<div class='alert alert-danger border-0 shadow-sm'>❌ Invalid Student Register Number!</div>";
    } elseif(empty($book_code)) {
        $message = "<div class='alert alert-warning border-0 shadow-sm'>⚠️ Please scan a valid book first.</div>";
    } else {
        $check = $conn->query("SELECT quantity FROM books WHERE book_code='$book_code'");

        if($check && $check->num_rows > 0){
            $book = $check->fetch_assoc();
            if($book['quantity'] > 0){
                $issue_date  = date("Y-m-d");
                $return_date = date('Y-m-d', strtotime('+30 days'));

                $conn->query("INSERT INTO issued_books(student_id,book_code,issue_date,return_date) 
                              VALUES('$student_id','$book_code','$issue_date','$return_date')");

                $conn->query("UPDATE books SET quantity=quantity-1 WHERE book_code='$book_code'");

                $message = "<div class='alert alert-success border-0 shadow-sm'>✨ Book Issued Successfully! ✅</div>";
            } else {
                $message = "<div class='alert alert-warning border-0 shadow-sm'>⚠️ Book Out of Stock!</div>";
            }
        } else {
            $message = "<div class='alert alert-danger border-0 shadow-sm'>❌ Invalid Book Reference!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Library Book | UCER</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- QR/Barcode Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        .main-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .header-bg {
            background: linear-gradient(135deg, #3730a3, #4f46e5);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .btn-custom {
            background: #4f46e5;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #3730a3;
            color: white;
            transform: translateY(-2px);
        }
        .scanner-box {
            background: #fff;
            border: 2px dashed #4f46e5;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        #reader {
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            display: none;
            background: #000;
        }
        .book-details-card {
            background: #f1f5f9;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }
        .form-control[readonly] {
            background-color: #e2e8f0;
            cursor: not-allowed;
            color: #475569;
            font-weight: 500;
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card main-card shadow-xl">
                <div class="header-bg">
                    <i class="fas fa-hand-holding-heart fa-3x mb-3"></i>
                    <h2 class="mb-0">Book Circulation : Issue</h2>
                    <p class="mb-0 opacity-75">Scan barcode to automatically fetch book details</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <?php echo $message; ?>

                    <form method="POST" id="issueForm">
                        <div class="row">
                            <!-- Student Section -->
                            <div class="col-md-12 mb-4">
                                <label class="fw-bold mb-2">Student Information</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-white"><i class="fas fa-id-card text-primary"></i></span>
                                    <input type="text" name="student_reg_no" class="form-control" placeholder="Enter Student Register Number (e.g. 9130...)" required>
                                </div>
                            </div>

                            <!-- Barcode Scanner Section -->
                            <div class="col-md-12 mb-4">
                                <div class="scanner-box">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="fw-bold m-0"><i class="fas fa-barcode me-2"></i> Book Barcode (Optional Scanner)</label>
                                        <div class="btn-group">
                                            <button type="button" id="start-btn" class="btn btn-primary btn-sm px-3 shadow-sm">
                                                <i class="fas fa-camera me-1"></i> Start Camera
                                            </button>
                                            <button type="button" id="search-btn" class="btn btn-outline-primary btn-sm px-3 shadow-sm">
                                                <i class="fas fa-search me-1"></i> Fetch Details
                                            </button>
                                            <button type="button" id="stop-btn" class="btn btn-danger btn-sm px-3 d-none">
                                                Stop Camera
                                            </button>
                                        </div>
                                    </div>
                                    <div id="reader"></div>
                                    <input type="text" id="barcode-input" name="barcode" class="form-control form-control-lg mt-3" placeholder="Scan or Type Barcode manually...">
                                </div>
                            </div>

                            <!-- Automatic Book Details (Now Editable) -->
                            <div class="col-md-12">
                                <div class="book-details-card">
                                    <h6 class="text-primary fw-bold mb-3 d-flex align-items-center">
                                        <i class="fas fa-edit me-2"></i> Book Information
                                    </h6>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="small fw-bold text-muted">Book Accession ID (Required)</label>
                                            <input type="text" name="book_code" id="view-book-id" class="form-control" placeholder="Acc. No" required>
                                        </div>
                                        <div class="col-md-8">
                                            <label class="small fw-bold text-muted">Book Name</label>
                                            <input type="text" id="view-book-name" class="form-control" placeholder="Book Title">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold text-muted">Author</label>
                                            <input type="text" id="view-author" class="form-control" placeholder="Author">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold text-muted">Department</label>
                                            <input type="text" id="view-dept" class="form-control" placeholder="Department">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="small fw-bold text-muted">Publisher</label>
                                            <input type="text" id="view-publisher" class="form-control" placeholder="Publisher">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small fw-bold text-muted">Year</label>
                                            <input type="text" id="view-year" class="form-control" placeholder="Year">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="small fw-bold text-muted">Edition</label>
                                            <input type="text" id="view-edition" class="form-control" placeholder="Edition">
                                        </div>
                                    </div>
                                    <p class="text-xs text-muted mt-3 mb-0">Note: The Accession ID must correlate to a registered book in the inventory.</p>
                                </div>
                            </div>

                            <div class="col-12 mt-5">
                                <button type="submit" name="issue" class="btn btn-custom w-100 shadow-sm">
                                    <i class="fas fa-check-circle me-2"></i> Confirm and Issue Book
                                </button>
                                <div class="text-center mt-4">
                                    <a href="librarian_dashboard.php" class="text-decoration-none text-muted small">
                                        <i class="fas fa-arrow-left me-1"></i> Back to Librarian Dashboard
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

    // Book Detail Fields
    const viewId = document.getElementById("view-book-id");
    const viewName = document.getElementById("view-book-name");
    const viewAuthor = document.getElementById("view-author");
    const viewDept = document.getElementById("view-dept");
    const viewPublisher = document.getElementById("view-publisher");
    const viewYear = document.getElementById("view-year");
    const viewEdition = document.getElementById("view-edition");

    function fetchBookDetails(barcode) {
        if(!barcode) return;
        
        fetch(`get_book_details.php?barcode=${barcode}`)
            .then(response => response.json())
            .then(data => {
                if(data.error) {
                    alert("Book not found! ❌ Please enter details manually if needed.");
                    viewId.focus();
                } else {
                    viewId.value = data.book_code;
                    viewName.value = data.book_name;
                    viewAuthor.value = data.author;
                    viewDept.value = data.department;
                    viewPublisher.value = data.publisher;
                    viewYear.value = data.publisher_year;
                    viewEdition.value = data.edition;
                }
            })
            .catch(err => console.error("Error fetching book:", err));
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
        }).catch(err => console.warn(err));
    }

    startBtn.addEventListener("click", () => {
        document.getElementById("reader").style.display = "block";
        startBtn.classList.add("d-none");
        stopBtn.classList.remove("d-none");
        html5QrCode.start({ facingMode: "environment" }, { fps: 10, qrbox: 250 }, onScanSuccess);
    });

    stopBtn.addEventListener("click", stopScanner);
    
    searchBtn.addEventListener("click", () => {
        fetchBookDetails(barcodeInput.value);
    });

    barcodeInput.addEventListener("keypress", (e) => {
        if(e.key === "Enter") {
            e.preventDefault();
            fetchBookDetails(barcodeInput.value);
        }
    });
</script>

</body>
</html>