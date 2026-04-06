<?php
$section = $_GET['section'];

$allowed = ['library','campus','lab','hostel'];

if(!in_array($section,$allowed)){
    die("Invalid Section");
}

$path = "images/$section/";
$images = glob($path . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo ucfirst($section); ?> Images</title>
    <style>
        body{
            margin:0;
            font-family: Arial;
            background:#f2f2f2;
        }

        .container{
            width:95%;
            margin:30px auto;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        .gallery{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:25px;
        }

        .gallery img{
            width:100%;
            height:300px;
            object-fit:cover;
            box-shadow:0 3px 8px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <h2><?php echo ucfirst($section); ?> Images</h2>

    <div class="gallery">
        <?php
        foreach($images as $img){
            echo "<img src='$img'>";
        }
        ?>
    </div>
</div>

</body>
</html>