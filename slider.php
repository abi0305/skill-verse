<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scrollable Slider</title>
<style>
  .slider-container {
    width: 80%;
    margin: auto;
    overflow-x: auto; /* allows horizontal scrolling */
    white-space: nowrap; /* keeps images in a row */
    border: 2px solid #ccc;
    padding: 10px;
  }

  .slider-container img {
    width: 300px; /* image width */
    height: 200px; /* optional fixed height */
    margin-right: 10px;
    display: inline-block; /* keeps them in a row */
    border-radius: 5px;
  }

  /* Optional: hide scrollbar on Webkit browsers */
  .slider-container::-webkit-scrollbar {
    height: 8px;
  }
  .slider-container::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 4px;
  }
</style>
</head>
<body>

<h2 style="text-align:center;">Scrollable Image Slider</h2>

<div class="slider-container">
  <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermdcollege1.jpg">
  <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College1-scaled.jpg">
  <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College2-1-scaled.jpg">
  <img src="https://www.aucermd.edu.in/wp-content/uploads/2020/06/Aucermd-College-scaled.jpg">
</div>

</body>
</html>
