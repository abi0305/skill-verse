<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php
$courses = [
    ["B.E. – Civil Engineering", 2008, 30],
    ["B.E. – Computer Science and Engineering", 2008, 60],
    ["B.E. – Electronics and Communication Engineering", 2008, 60],
    ["B.E. – Mechanical Engineering", 2008, 30],
    ["B.E. – Electrical and Computer Engineering", 2024, 30],
    ["B.E. – Civil Engineering (Tamil Medium)", 2010, 30],
    ["B.E. – Mechanical Engineering (Tamil Medium)", 2010, 30],
    ["B.E. - Engineering Fundamentals", 2024, 30]
];
?>

<table class="min-w-full border border-gray-300 shadow-lg rounded-lg overflow-hidden text-center">
    
    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
        <tr>
            <th class="py-3 px-4">S.No</th>
            <th class="py-3 px-4">Courses Offered</th>
            <th class="py-3 px-4">Year of Commencement</th>
            <th class="py-3 px-4">Intake</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $sn = 1;

        foreach($courses as $course){
            echo "<tr class='odd:bg-blue-50 even:bg-white hover:bg-yellow-100 transition'>";
            echo "<td class='py-2 px-4 font-semibold text-gray-700'>".$sn++."</td>";
            echo "<td class='py-2 px-4 text-gray-800'>".$course[0]."</td>";
            echo "<td class='py-2 px-4 text-gray-800'>".$course[1]."</td>";
            echo "<td class='py-2 px-4 text-gray-800 font-medium'>".$course[2]."</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
</body>
</html>
