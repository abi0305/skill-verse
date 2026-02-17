<?php
$x = array("a" => "red", "b" => "green");  
$y = array("c" => "blue", "d" => "yellow");  

print_r($x + $y);
echo"<br>";
$x1 = array("a" => "red", "b" => "green");  
$y1 = array("c" => "blue", "d" => "yellow");  

var_dump($x1 == $y1);
echo"<br>";
$x2 = array("a" => "blue", "b" => "green");  
$y2 = array("c" => "red", "d" => "yellow");  

var_dump($x2 === $y2);
echo"<br>";
$x3 = array("a" => "red", "b" => "green");  
$y3 = array("c" => "blue", "d" => "yellow");  

var_dump($x3 != $y3);
echo"<br>";
$x4 = array("a" => "red", "b" => "green");  
$y4 = array("c" => "blue", "d" => "yellow");  

var_dump($x4 <> $y4);
echo"<br>";
$x5 = array("a" => "red", "b" => "green");  
$y5 = array("c" => "blue", "d" => "yellow");  

var_dump($x5 !== $y5);
echo"<br>";
?>  