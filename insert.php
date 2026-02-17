!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>


<form action="insertdata.php" method="post">
    <input type="text" placeholder="Customer_Name" name="customer_name">
    <input type="number" placeholder="Mobile_No" name="mobile_no">
    <input type="text" placeholder="Address" name="address">
    <input type="text" placeholder="Email" name="email">
    <input type="submit" value="Submit">
</form>

</body>
</html>