<?php
include "db1.php";

if(isset($_GET['barcode'])){
    $barcode = mysqli_real_escape_string($conn, $_GET['barcode']);
    $query = "SELECT * FROM books WHERE barcode = '$barcode'";
    $result = $conn->query($query);
    
    if($result && $result->num_rows > 0){
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode(['error' => 'Book not found']);
    }
} else {
    echo json_encode(['error' => 'No barcode provided']);
}
?>
