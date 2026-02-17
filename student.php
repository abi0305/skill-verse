<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>


<form action="stu-data.php" method="post">
    <input type="text" placeholder="Student Name" name="student_name">
    <input type="text" placeholder="Register No" name="register_no">
    <input type="text" placeholder="Gender" name="gender">
    <input type="text" placeholder="Age" name="age">
    <!-- <fieldset>
        <legend>Student Enrolled in Autobots</legend>
    <label>ProgrammeA</label><br>
    <input type="text" name="ProgrammeA"><br><br>
    <label>std</label><br>
    <select id="std1" name="std1">
        <option value="">select any one</option>
        <?php
        // for($i=1;$i<=12;$i++)
        // {
        //     echo "<option value=".$i.">".$i."</option>";
        // }
        ?>
</select>
    <br><br>
    <label>Number of boys</label><br>
    <input type="number" name="boys1" required><br><br>
    <label>Number of girls</label><br>
    <input type="number" name="girls1" required><br><br>
</fieldset>
<fieldset>
    <label>ProgrammeB</label><br>
    <input type="text" name="ProgrammeB"><br><br>
    <label>std</label><br>
    <select id="std2" name="std2">
        <option value="">select any one</option>
        <?php
        // for($i=1;$i<=12;$i++)
        // {
        //     echo "<option value=".$i.">".$i."</option>";
        // }

        ?>
</select><br><br>
    <label>Number of boys</label><br>
    <input type="number" name="boys2" required><br><br>
    <label>Number of girls</label><br>
    <input type="number" name="girls2" required><br><br>
</fieldset>
<fieldset>
    <label>ProgrammeC</label><br>
    <input type="text" name="ProgrammeC"><br><br>
    <label>std</label><br>
    <select id="std3" name="std3">
        <option value="">select any one</option>
        <?php
        // for($i=1;$i<=12;$i++)
        // {
        //     echo "<option value=".$i.">".$i."</option>";
        // }
        ?>
</select><br><br>
    <label>Number of boys</label><br>
    <input type="number" name="boys3" required><br><br>
    <label>Number of girls</label><br>
    <input type="number" name="girls3" required><br><br>
</fieldset> -->
    <input type="submit" value="Submit">
</form>

</body>
</html>