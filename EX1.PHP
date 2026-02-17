<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<?php
$ProgrammeA = $_POST['ProgrammeA'];
$ProgrammeB = $_POST['ProgrammeB'];
$ProgrammeC = $_POST['ProgrammeC'];

$std1 = $_POST['std1'];
$std2 = $_POST['std2'];
$std3 = $_POST['std3'];

$boys1 = $_POST['boys1'];
$girls1 = $_POST['girls1'];
$boys2 = $_POST['boys2'];
$girls2 = $_POST['girls2'];
$boys3 = $_POST['boys3'];
$girls3 = $_POST['girls3'];

$total1 = $boys1 + $girls1;
$total2 = $boys2 + $girls2;
$total3 = $boys3 + $girls3;
?>
<div class="overflow-x-auto">
<table class="min-w-full border-4 border-red-500/100">
    
    <thead class="bg-blue-500 text-black text-xl">
        <tr>
            <th class="px-4 py-2 border">SI.NO</th>
            <th class="px-4 py-2 border">PROGRAMME</th>
            <th class="px-4 py-2 border">STD</th>
            <th class="px-4 py-2 border">BOYS</th>
            <th class="px-4 py-2 border">GIRLS</th>
            <th class="px-4 py-2 border">TOTAL</th>
        </tr>
    </thead>

    <tbody class="text-center bg-yellow-300 font-medium italic hover:not-italic mt-4 mb-4 ml-6 mr-6">
        <tr class="hover:bg-green-100 text-base">
            <td class="px-8 py-2 border">1</td>
            <td class="px-8 py-2 border"><?= $ProgrammeA ?></td>
            <td class="px-8 py-2 border"><?= $std1 ?></td>
            <td class="px-8 py-2 border"><?= $boys1 ?></td>
            <td class="px-8 py-2 border"><?= $girls1 ?></td>
            <td class="px-8 py-2 border font-semibold"><?= $total1 ?></td>
        </tr>

        <tr class="hover:bg-green-100 ">
            <td class="px-4 py-2 border">2</td>
            <td class="px-4 py-2 border"><?= $ProgrammeB ?></td>
            <td class="px-4 py-2 border"><?= $std2 ?></td>
            <td class="px-4 py-2 border"><?= $boys2 ?></td>
            <td class="px-4 py-2 border"><?= $girls2 ?></td>
            <td class="px-4 py-2 border font-semibold"><?= $total2 ?></td>
        </tr>

        <tr class="hover:bg-green-100">
            <td class="px-4 py-2 border">3</td>
            <td class="px-4 py-2 border"><?= $ProgrammeC ?></td>
            <td class="px-4 py-2 border"><?= $std3 ?></td>
            <td class="px-4 py-2 border"><?= $boys3 ?></td>
            <td class="px-4 py-2 border"><?= $girls3 ?></td>
            <td class="px-4 py-2 border font-semibold"><?= $total3 ?></td>
        </tr>
    </tbody>

</table>
</div>

</body>
</html>
