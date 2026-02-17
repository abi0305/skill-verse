<!DOCTYPE html>
<html>
    <head>
        <title>Form</title>
    </head>
    <body>
        <form action="result.php" method="post">
            <label>fname:</label>
            <input type="text" name="fname"><br><br>
            <label>lname:</label>
            <input type="text" name="lname"><br><br>
             <label>Age:</label>
            <input type="num" name="Age"><br><br>
            <input type="submit"value="submit"><br>
            <label>Select your gender</label>
            <select id="gender"name="gender">
                <option value=male>MALE</option>
                <option value=female>FEMALE</option>
                <option value=others>OTHERS</option>
            </select><br><br>

        </form>
</body>
</html>

