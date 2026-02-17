<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
</head>
<body>

<?php
extract($_POST);


if ($age >= 18) {
    echo "<p>Hi     ".$fname." ".$lname." welcome to our organization you are register as an Adult</p>";
} else {
    echo "<p>Hi ".$fname." ".$lname." welcome to our organization you are register as child gender as ".$gender."</p>";
}
?>

</body>
</html>