<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<div class=" center bg-blue-500">
<body>


<form action="stu-data2.php" method="post">

    <fieldset>
        <legend>Student Enrolled in Autobots</legend>
    <label class="bg-pink-500">ProgrammeA</label><br>
    <input type="text" name="ProgrammeA"><br><br>
    <label class="bg-pink-500">std</label><br>
    <select id="std1" name="std1">
        <option value="">select any one</option>
        <?php
         for($i=1;$i<=12;$i++)
         {
         echo "<option value=".$i.">".$i."</option>";
         }
        ?>
</select>
    <br><br>
    <label class="bg-pink-500">Number of boys</label><br>
    <input type="number" name="Number_of_boys" required><br><br>
    <label class="bg-pink-500">Number of girls</label><br>
    <input type="number" name="Number_of_girls" required><br><br>

</fieldset>
<fieldset>
    <legend>Student Enrolled in Autobots</legend>
    <label>ProgrammeB</label><br>
    <input type="text" name="ProgrammeB"><br><br>
    <label>std</label><br>
    <select id="Std2" name="Std2">
        <option value="">select any one</option>
        <?php
        for($i=1;$i<=12;$i++)
         {
            echo "<option value=".$i.">".$i."</option>";
         }

        ?>
</select><br><br>
    <label>Number of boys</label><br>
    <input type="number" name="Number_of_boys2" required><br><br>
    <label>Number of girls</label><br>
    <input type="number" name="Number_of_girls2" required><br><br>
</legend>
</fieldset>
<fieldset>
    <legend>Student Enrolled in Autobots</legend>
    <label>ProgrammeC</label><br>
    <input type="text" name="ProgrammeC"><br><br>
    <label>std</label><br>
    <select id="Std3" name="Std3">
        <option value="">select any one</option>
        <?php
         for($i=1;$i<=12;$i++)
         {
            echo "<option value=".$i.">".$i."</option>";
     }
        ?>
</select><br><br>
    <label>Number of boys</label><br>
    <input type="number" name="Number_of_boys3" required><br><br>
    <label>Number of girls</label><br>
    <input type="number" name="Number_of_girls3" required><br><br>
</legend>
</fieldset> 
</div>
<div class="border-4 w-32 font-semibold border-red-500 bg-green-500 hover:red ...">
    <input type="submit" name="Submit">
</div>
</form>
</div>
</body>
</html>