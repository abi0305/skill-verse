<!DOCTYPE html>
<html>
<head>
    <title>Event Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body="bg-gray-100 p-6">

<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = $_POST['customer_name'] ?? '';
    $mobile_no         = $_POST['mobile_no'] ?? '';
    $address          = $_POST['address'] ?? '';
    $email           =$_POST['email'] ?? '';
    if ($customer_name && $mobile_no && $address && $email) {
        $sql_insert = "INSERT INTO customer (customer_name, mobile_no, address, email)
                       VALUES ('$customer_name', '$mobile_no', '$address','$email')";

        if ($conn->query($sql_insert)) {
            echo "<p class='text-green-600 font-semibold mb-4'>Registered successfully </p>";
        } else {
            echo "<p class='text-red-600'>Error: " . $conn->error . "</p>";
        }
    }
}
$sql = "SELECT * FROM customer";
$result = $conn->query($sql);
?>

<div class="overflow-x-auto bg-white shadow-lg rounded-lg p-4">
    <table class="min-w-full border border-gray-300 text-center">
        <thead class="bg-purple-500 text-white">
            <tr>
                <th class="p-2 border">customer_name</th>
                <th class="p-2 border">mobile_no</th>
                <th class="p-2 border">address</th>
                <th class="p-2 border">email</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            $sr = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr class='hover:bg-gray-100'>
                        <td class='border p-2'>{$customer_name}</td>
                        <td class='border p-2'>{$row['mobile_no']}</td>
                        <td class='border p-2'>{$row['address']}</td>
                        <td class='border p-2'>{$row['email']}</td>
                      </tr>";
                $sr++;
            }
        } else {
            echo "<tr><td colspan='4' class='p-4'>No records found</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<?php $conn->close(); ?>

</body>
</html>