<?php
 $x=10;
 $y=8;
 //Arithmetic operator
  echo $x+$y;
  echo"<br>";
  echo $x-$y;
  echo"<br>";
  echo $x*$y;
  echo"<br>";
  echo $x/$y;
  echo"<br>";
  echo $x%$y;
  echo"<br>";
  echo $x**$y;
  echo"<br>";
  //Assignment operator
  echo $x+=$y;
  echo"<br>";
  echo $x-=$y;
  echo"<br>";
  echo $x*=$y;
  echo"<br>";
  echo $x/=$y;
  echo"<br>";
  echo $x%=$y;
  echo"<br>";
  $z=10;
  $a=15;
  //comparision
  var_dump($z==$a);
  var_dump($z===$a);
  var_dump($z!=$a);
  var_dump($z<>$a);
  var_dump($z!==$a);
  var_dump($z>$a);
  var_dump($z<$a);
  var_dump($z>=$a);
  var_dump($z<=$a);
  //logicaal
  if($z==10 and $a==15){
  echo "succes";
  }
  else{
    echo "fail";
}
echo"<br>";
if($z==1 or $a==5){
  echo "succes";
  }
  else{
    echo "fail";
}
echo"<br>";
if($z==50 xor $a==5){
  echo "succes";
  }
  else{
    echo "fail";
}
echo"<br>";
if($z==10 && $a==15){
  echo "succes";
  }
  else{
    echo "fail";
}
echo"<br>";
if($z==50 || $a==15){
  echo "succes";
  }
  else{
    echo "fail";
}
echo"<br>";
if(!($a==15)){
  echo "succes";
  }
  else{
    echo "fail";
}
echo"<br>";
//concatenation
$txt1="Hello";
$txt2="Guys";
echo $txt1 . $txt2;
echo "<br>";
echo $txt1 .= $txt2;
echo "<br>"
//array
//$x1 = array("a" => "red", "b" => "green");  
//$y1 = array("c" => "blue", "d" => "yellow");  

//print_r($x1 + $y1);
$x1 = array("a" => "red", "b" => "green");  
$y1 = array("c" => "blue", "d" => "yellow");  

var_dump($x == $y);



?>
 