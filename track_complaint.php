<?php
session_start();
if(!isset($_SESSION['staff'])) {
    header("Location: login_atten.php");
    exit();
}

include("sql.php");

/* UPDATE STATUS */
if(isset($_POST['update_status'])){
  $id = mysqli_real_escape_string($conn, $_POST['id']);
  $status = mysqli_real_escape_string($conn, $_POST['status']);
  $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

  $update = "UPDATE complaints SET status='$status', remarks='$remarks' WHERE id='$id'";
  mysqli_query($conn,$update);
}

/* FETCH DATA */
$sql = "SELECT * FROM complaints ORDER BY id DESC";
$result = mysqli_query($conn,$sql);

if(!$result){
  die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Complaint Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
<?php include("header.php"); ?>
<?php include("navbar.php"); ?>

<div class="max-w-7xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg">

<h2 class="text-3xl font-bold text-blue-900 mb-6 text-center">
Admin Complaint Dashboard
</h2>

<div class="overflow-x-auto">
<table class="min-w-full border border-gray-300">

<thead class="bg-blue-800 text-white">
<tr>
<th class="py-2 px-3 border border-gray-300">Complaint ID</th>
<th class="py-2 px-3 border border-gray-300">Name</th>
<th class="py-2 px-3 border border-gray-300">Details</th>
<th class="py-2 px-3 border border-gray-300">Status</th>
<th class="py-2 px-3 border border-gray-300">Staff Response & Update</th>
</tr>
</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr class="text-center border">

<td class="py-3 px-2 border border-gray-300 font-medium"><?php echo htmlspecialchars($row['complaint_id']); ?></td>
<td class="py-3 px-2 border border-gray-300"><?php echo htmlspecialchars($row['name']); ?></td>
<td class="py-3 px-2 border border-gray-300 text-left text-sm max-w-xs truncate" title="<?php echo htmlspecialchars($row['description']); ?>">
  <strong><?php echo htmlspecialchars($row['type']); ?></strong><br>
  <span class="text-gray-500"><?php echo htmlspecialchars($row['description']); ?></span>
</td>

<td class="py-3 px-2 border border-gray-300">
<span class="px-3 py-1 rounded-full font-bold shadow-sm text-xs text-white
<?php
if($row['status']=="Pending") echo "bg-amber-500";
elseif($row['status']=="In Progress") echo "bg-blue-500";
else echo "bg-green-600";
?>">
<?php echo htmlspecialchars($row['status']); ?>
</span>
</td>

<td class="py-3 px-2 border border-gray-300">
<form method="POST" class="flex flex-col gap-2 p-1">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status" class="border border-indigo-200 p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
<option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
<option <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>
<option <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>
</select>

<textarea name="remarks" placeholder="Admin remarks (sent to student)" class="border border-indigo-200 p-2 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" rows="2"><?php echo htmlspecialchars($row['remarks'] ?? ''); ?></textarea>

<button type="submit" name="update_status"
class="bg-indigo-600 text-white font-bold px-4 py-2 rounded-lg hover:bg-indigo-700 transition shadow">
Update
</button>
</form>
</td>

</tr>

<?php } ?>

</tbody>
</table>
</div>

</div>
<?php include("footer.php"); ?>
</body>
</html>