<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
</head>
<body>

<?php
  $name=$_post("fname");
  $age=$_post("Age");
  echo "welcome";
if (age >= 18) {
    echo "<p>Hi $name welcome to our organization you are register as an <strong> Adult</strong>.</p>";
} else {
    echo "<p>Hi $name welcome to our organization you are register as a <strong>Child</strong>.</p>";
}
?>

</body>
</html>
