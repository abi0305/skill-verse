<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>3 Div Layout</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            display: flex;              /* layout the divs */
            gap: 20px;                  /* space between divs */
        }

        .box {
            flex: 1;                    /* equal width divs */
            padding: 20px;
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="box">Div 1</div>
        <div class="box">Div 2</div>
        <div class="box">Div 3</div>
    </div>

</body>
</html>
