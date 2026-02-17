<!DOCTYPE html>
<html>
    <head>
        <title>scope variable</title>
    </head>
    <body>
        <?php
        $x=10;//this variable print outside variable
        function myTest(){
            $x=20;//this variable print inside variable
            echo"my inside variable is $x<br>";
        }
        myTest();
            echo"my outside variable is $x"; 
        ?>
    </body>
</html>