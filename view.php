<?php
$section = $_GET['section'];

$allowed = ['campus','lab','library','hostel'];

if(!in_array($section,$allowed)){
    die("Invalid Section");
}

$path = "images/$section/";
$images = glob($path . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo ucfirst($section); ?> Gallery</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; }
        .container { width:90%; margin:auto; }
        .gallery {
            display:flex;
            flex-wrap:wrap;
            gap:15px;
        }
        .gallery img {
            width:32%;
            height:250px;
            object-fit:cover;
            border-radius:8px;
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