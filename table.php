<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
</head>
<body>

<h2>User Registration Form</h2>

<form action="data.php" method="post">
    <label>firstName:</label><br>
    <input type="text" name="name"><br><br>
    <label>LastName:</label><br>
    <input type="text" name="lname"><br><br>


    <label>Age:</label><br>
    <input type="number" name="age" required><br><br>

    <label>Gender:</label><br>
    <select id="gender"name="gender">
                <option value=male>MALE</option>
                <option value=female>FEMALE</option>
                <option value=others>OTHERS</option>
            </select><br><br>

    <input type="submit" value="Submit">
</form>

</body>
</html>