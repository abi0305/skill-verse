<!DOCTYPE html>
<html>
<head>
<title>College Gallery</title>

<style>
body{
  font-family: Arial;
  margin:0;
  padding:0;
}

.section{
  padding:20px;
}

.section h2{
  background:#0b3d91;
  color:white;
  padding:10px;
}

.gallery{
  display:flex;
  flex-wrap:wrap;
  gap:15px;
}

.gallery img{
  width:200px;
  height:150px;
  object-fit:cover;
  cursor:pointer;
  border-radius:5px;
  transition:0.3s;
}

.gallery img:hover{
  transform:scale(1.05);
}

/* Popup */
.popup{
  display:none;
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.8);
  justify-content:center;
  align-items:center;
}

.popup img{
  width:60%;
}

.close{
  position:absolute;
  top:20px;
  right:40px;
  color:white;
  font-size:30px;
  cursor:pointer;
}

.arrow{
  position:absolute;
  top:50%;
  color:white;
  font-size:40px;
  cursor:pointer;
  user-select:none;
}

.left{
  left:30px;
}

.right{
  right:30px;
}
</style>
</head>

<body>

<!-- Event 1 -->
<div class="section">
  <h2>Campus Event</h2>
  <div class="gallery">
    <img src="images/c1.jpg" onclick="openPopup(0)">
    <img src="images/c2.jpg" onclick="openPopup(1)">
    <img src="images/c3.jpg" onclick="openPopup(2)">
  </div>
</div>

<!-- Event 2 -->
<div class="section">
  <h2>Sports Day</h2>
  <div class="gallery">
    <img src="images/s1.jpg" onclick="openPopup(3)">
    <img src="images/s2.jpg" onclick="openPopup(4)">
    <img src="images/s3.jpg" onclick="openPopup(5)">
  </div>
</div>

<!-- Popup -->
<div class="popup" id="popup">
  <span class="close" onclick="closePopup()">×</span>
  <span class="arrow left" onclick="prevImage()">❮</span>
  <img id="popupImg">
  <span class="arrow right" onclick="nextImage()">❯</span>
</div>

<script>
let images = [
"images/c1.jpg",
"images/c2.jpg",
"images/c3.jpg",
"images/s1.jpg",
"images/s2.jpg",
"images/s3.jpg"
];

let currentIndex = 0;

function openPopup(index){
  currentIndex = index;
  document.getElementById("popup").style.display="flex";
  document.getElementById("popupImg").src = images[currentIndex];
}

function closePopup(){
  document.getElementById("popup").style.display="none";
}

function nextImage(){
  currentIndex++;
  if(currentIndex >= images.length){
    currentIndex = 0;
  }
  document.getElementById("popupImg").src = images[currentIndex];
}

function prevImage(){
  currentIndex--;
  if(currentIndex < 0){
    currentIndex = images.length - 1;
  }
  document.getElementById("popupImg").src = images[currentIndex];
}
</script>

</body>
</html>