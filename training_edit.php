
<?php
include("db.php");

/* -----------------------------
   GET TRAINING REQUEST DETAILS
------------------------------ */

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$class_id = (int)$_GET['id'];

$sql = "
SELECT
    u.id,
    u.user_id,
    c.company_name,
    u.title,
    u.assigned_trainer_id,
    u.preferred_date,
    u.preferred_time,
    u.participants,
    u.duration_hours,
    u.amount,
    u.class_status
FROM udemy_corp_online_classes u
INNER JOIN udemy_corporate_profiles c
ON u.user_id = c.user_id
WHERE u.id = $class_id
";

$result = mysqli_query($conn,$sql);

if(!$result){
    die(mysqli_error($conn));
}

if(mysqli_num_rows($result)==0){
    die("Training request not found.");
}

$row = mysqli_fetch_assoc($result);


/* -----------------------------
   UPDATE DATA
------------------------------ */

if(isset($_POST['update'])){

    $class_id = $_POST['class_id'];

    $title = $_POST['title'];
    $assigned_trainer_id = $_POST['assigned_trainer_id'];
    $preferred_date = $_POST['preferred_date'];
    $preferred_time = $_POST['preferred_time'];
    $participants = $_POST['participants'];
    $duration_hours = $_POST['duration_hours'];
    $amount = $_POST['amount'];
    $class_status = $_POST['class_status'];

    $sql = "
    UPDATE udemy_corp_online_classes
    SET
        title='$title',
        assigned_trainer_id='$assigned_trainer_id',
        preferred_date='$preferred_date',
        preferred_time='$preferred_time',
        participants='$participants',
        duration_hours='$duration_hours',
        amount='$amount',
        class_status='$class_status'
    WHERE id='$class_id'
    ";

    if(!mysqli_query($conn,$sql)){
        die(mysqli_error($conn));
    }

    header("Location: udemy_admin.php#requests");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Training Request</title>

<style>

body{
    font-family:Poppins,sans-serif;
    background:#0f172a;
    color:white;
    padding:40px;
}

.container{
    width:550px;
    margin:auto;
    background:#1e293b;
    padding:30px;
    border-radius:10px;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:20px;
    border:none;
    border-radius:6px;
}

button{
    background:#22c55e;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#16a34a;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Training Request</h2>

<form method="POST">

<input type="hidden"
name="class_id"
value="<?php echo $row['id']; ?>">

<label>Company Name</label>

<input type="text"
value="<?php echo htmlspecialchars($row['company_name']); ?>"
readonly>

<label>Program Title</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($row['title']); ?>">

<label>Assigned Trainer ID</label>

<input
type="number"
name="assigned_trainer_id"
value="<?php echo $row['assigned_trainer_id']; ?>">

<label>Preferred Date</label>

<input
type="date"
name="preferred_date"
value="<?php echo $row['preferred_date']; ?>">

<label>Preferred Time</label>

<input
type="time"
name="preferred_time"
value="<?php echo $row['preferred_time']; ?>">

<label>Participants</label>

<input
type="number"
name="participants"
value="<?php echo $row['participants']; ?>">

<label>Duration (Hours)</label>

<input
type="number"
name="duration_hours"
value="<?php echo $row['duration_hours']; ?>">

<label>Amount</label>

<input
type="number"
step="0.01"
name="amount"
value="<?php echo $row['amount']; ?>">

<label>Status</label>

<select name="class_status">

<option value="pending" <?php if($row['class_status']=="pending") echo "selected"; ?>>Pending</option>

<option value="trainer_assigned" <?php if($row['class_status']=="trainer_assigned") echo "selected"; ?>>Trainer Assigned</option>

<option value="payment_pending" <?php if($row['class_status']=="payment_pending") echo "selected"; ?>>Payment Pending</option>

<option value="scheduled" <?php if($row['class_status']=="scheduled") echo "selected"; ?>>Scheduled</option>

<option value="in_progress" <?php if($row['class_status']=="in_progress") echo "selected"; ?>>In Progress</option>

<option value="completed" <?php if($row['class_status']=="completed") echo "selected"; ?>>Completed</option>

<option value="cancelled" <?php if($row['class_status']=="cancelled") echo "selected"; ?>>Cancelled</option>

</select>

<button type="submit" name="update">
Update Training Request
</button>

</form>

</div>

</body>
</html>