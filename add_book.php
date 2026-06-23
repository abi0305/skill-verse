<?php 
include "db1.php";

$message = "";

if(isset($_POST['add'])){
    $book_id   = mysqli_real_escape_string($conn, $_POST['book_id']);
    $name      = mysqli_real_escape_string($conn, $_POST['book_name']);
    $author    = mysqli_real_escape_string($conn, $_POST['author']);
    $dept      = mysqli_real_escape_string($conn, $_POST['department']);
    $publisher = mysqli_real_escape_string($conn, $_POST['publisher']);
    $pub_year  = mysqli_real_escape_string($conn, $_POST['pub_year']);
    $edition   = mysqli_real_escape_string($conn, $_POST['edition']);
    $barcode   = mysqli_real_escape_string($conn, $_POST['barcode']);
    $qty       = (int)$_POST['quantity'];
    $desc      = mysqli_real_escape_string($conn, $_POST['description']);

    // Check if Book ID already exists to avoid PK conflict
    $check_id = $conn->query("SELECT book_code FROM books WHERE book_code='$book_id'");
    if($check_id->num_rows > 0) {
        $message = "<div class='alert alert-danger border-0 shadow-sm'>❌ Error: Book ID '$book_id' already exists!</div>";
    } else {
        $query = "INSERT INTO books(book_code, book_name, author, department, publisher, publisher_year, edition, barcode, quantity, description) 
                  VALUES('$book_id', '$name', '$author', '$dept', '$publisher', '$pub_year', '$edition', '$barcode', '$qty', '$desc')";

        if($conn->query($query)){
            $message = "<div class='alert alert-success border-0 shadow-sm'>✨ Book Added Successfully! ✅</div>";
        } else {
            $message = "<div class='alert alert-danger border-0 shadow-sm'>❌ Error: ".$conn->error."</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book | UCER Library</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- QR/Barcode Scanner -->
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .header-bg {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 35px;
            text-align: center;
        }
        .btn-custom {
            background: #1e3a8a;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: #172554;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
        }
        .form-label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.1);
        }
        .barcode-section {
            background: #fff;
            border: 2px dashed #3b82f6;
            padding: 25px;
            border-radius: 20px;
            position: relative;
        }
        #reader {
            width: 100%;
            border-radius: 15px;
            overflow: hidden;
            background: #000;
            margin-top: 15px;
            display: none;
        }
        .scanner-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 14px;
            transition: 0.3s;
        }
        .scanner-btn:hover {
            background: #2563eb;
        }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card main-card shadow-lg">
                <div class="header-bg">
                    <i class="fas fa-book-medical fa-3x mb-3"></i>
                    <h2 class="mb-0">Library Catalog Entry</h2>
                    <p class="mb-0 opacity-75">Register and categorize new acquisitions</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <?php echo $message; ?>

                    <form method="POST" id="addBookForm">
                        <div class="row g-4">
                            <!-- Book ID -->
                            <div class="col-md-6">
                                <label class="form-label">Book Accession ID <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-fingerprint text-primary"></i></span>
                                    <input type="text" name="book_id" class="form-control border-start-0" placeholder="Required uniquely" required>
                                </div>
                            </div>

                            <!-- Book Name -->
                            <div class="col-md-6">
                                <label class="form-label">Book Name / Title <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-book text-primary"></i></span>
                                    <input type="text" name="book_name" class="form-control border-start-0" placeholder="Full title of the book" required>
                                </div>
                            </div>

                            <!-- Author Name -->
                            <div class="col-md-6">
                                <label class="form-label">Primary Author <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user-tie text-primary"></i></span>
                                    <input type="text" name="author" class="form-control border-start-0" placeholder="Author name" required>
                                </div>
                            </div>

                            <!-- Department -->
                            <div class="col-md-6">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-graduation-cap text-primary"></i></span>
                                    <select name="department" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <option value="CSE">Computer Science & Engineering</option>
                                        <option value="Mechanical">Mechanical Engineering</option>
                                        <option value="Civil">Civil Engineering</option>
                                        <option value="EEE">Electrical & Electronics Engineering</option>
                                        <option value="ECE">Electronics & Communication Engineering</option>
                                        <option value="General">General / Others</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Publisher -->
                            <div class="col-md-6">
                                <label class="form-label">Publisher</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-building text-primary"></i></span>
                                    <input type="text" name="publisher" class="form-control border-start-0" placeholder="Publisher name">
                                </div>
                            </div>

                             <!-- Publisher Year -->
                             <div class="col-md-4">
                                <label class="form-label">Year of Publication</label>
                                <input type="number" name="pub_year" class="form-control" placeholder="YYYY">
                            </div>

                            <!-- Edition -->
                            <div class="col-md-4">
                                <label class="form-label">Edition</label>
                                <input type="text" name="edition" class="form-control" placeholder="e.g. Volume 2">
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-4">
                                <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                            </div>

                            <!-- Description -->
                            <div class="col-12">
                                <label class="form-label">Short Description / Remarks</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Brief details about the book, keywords, or physical condition..."></textarea>
                            </div>

                            <!-- Barcode Scanner -->
                            <div class="col-12 mt-4">
                                <div class="barcode-section">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="form-label mb-0">
                                            <i class="fas fa-barcode me-2 text-primary"></i> 
                                            Bar Code Integration (Optional)
                                        </label>
                                        <button type="button" id="start-scan-btn" class="scanner-btn">
                                            <i class="fas fa-camera me-1"></i> Use Camera
                                        </button>
                                        <button type="button" id="stop-scan-btn" class="scanner-btn bg-danger border-0 d-none">
                                            Stop Camera
                                        </button>
                                    </div>
                                    
                                    <div id="reader"></div>
                                    
                                    <input type="text" name="barcode" id="barcode-input" class="form-control form-control-lg mt-3" placeholder="Scanned code will appear here">
                                    <small class="text-muted d-block mt-2">Compatible with both camera-based scanning and physical laser scanners.</small>
                                </div>
                            </div>

                            <div class="col-12 text-center mt-4">
                                <button type="submit" name="add" class="btn btn-custom w-100 py-3 text-uppercase tracking-wider">
                                    <i class="fas fa-save me-2"></i> Confirm and Save Book
                                </button>
                                <div class="mt-4">
                                    <a href="librarian_dashboard.php" class="text-decoration-none text-secondary">
                                        <i class="fas fa-chevron-left me-2"></i> Return to Librarian Dashboard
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
    const startBtn = document.getElementById("start-scan-btn");
    const stopBtn = document.getElementById("stop-scan-btn");

    function onScanSuccess(decodedText, decodedResult) {
        barcodeInput.value = decodedText;
        stopScanner();
        // Visual feedback
        barcodeInput.classList.add("is-valid");
        setTimeout(() => barcodeInput.classList.remove("is-valid"), 2000);
    }

    function stopScanner() {
        html5QrCode.stop().then((ignore) => {
            document.getElementById("reader").style.display = "none";
            startBtn.classList.remove("d-none");
            stopBtn.classList.add("d-none");
        }).catch((err) => {
            console.warn("Stop failed: ", err);
        });
    }

    startBtn.addEventListener("click", () => {
        document.getElementById("reader").style.display = "block";
        startBtn.classList.add("d-none");
        stopBtn.classList.remove("d-none");
        
        const config = { fps: 10, qrbox: { width: 250, height: 150 } };
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
    });

    stopBtn.addEventListener("click", stopScanner);
</script>

</body>
</html>