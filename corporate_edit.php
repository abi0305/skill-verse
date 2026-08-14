<?php
include("db.php");

/* -----------------------------
   GET TRAINER DETAILS
------------------------------ */

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$user_id = (int)$_GET['id'];

$sql = "SELECT
    c.user_id,
    c.email,
    c.company_name,
    c.industry,
    c.company_size,
    c.contact_person,
    c.phone,
    c.website,
    c.address,
    u.title,
    u.duration_hours,
    u.assigned_trainer_id,
    u.amount,
    u.preferred_date,
    u.class_status
FROM udemy_corp_online_classes u
INNER JOIN udemy_corporate_profiles c
ON u.user_id = c.user_id
WHERE c.user_id='$user_id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)==0){
    die("No course are applied");
}

$row = mysqli_fetch_assoc($result);


/* -----------------------------
   UPDATE DATA
------------------------------ */

if(isset($_POST['update'])){



            $user_id=$_POST['user_id'];
            $company_name=$_POST['company_name'];
            $email = $_POST['email'];
            $industry=$_POST['industry'];
            $company_size=$_POST['company_size'];
            $contact_person=$_POST['contact_person'];
            $phone=$_POST['phone'];
            $address=$_POST['address'];
            $website=$_POST['website'];
            $title=$_POST['title'];
            $duration_hours=$_POST['duration_hours'];
            $assigned_trainer_id=$_POST['assigned_trainer_id'];
            $amount=$_POST['amount'];
            $preferred_date=$_POST['preferred_date'];
            $class_status=$_POST['class_status'];

    

    /* Update User Table */

    $sql1 = "UPDATE udemy_corporate_profiles
SET
    company_name='$company_name',
    email='$email',
    industry='$industry',
    company_size='$company_size',
    contact_person='$contact_person',
    phone='$phone',
    address='$address',
    website='$website'
WHERE user_id='$user_id'";

    if(!mysqli_query($conn,$sql1)){
        die(mysqli_error($conn));
    }


    /* Update Student Training Table */

    $sql2 = "UPDATE udemy_corp_online_classes
SET
    title='$title',
    duration_hours='$duration_hours',
    assigned_trainer_id='$assigned_trainer_id',
    amount='$amount',
    preferred_date='$preferred_date',
    class_status='$class_status'
WHERE user_id='$user_id'";

    if(!mysqli_query($conn,$sql2)){
        die(mysqli_error($conn));
    }

    header("Location: udemy_admin.php?students#corporate");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Corporate</title>

<style>

body{
    font-family:Poppins,sans-serif;
    background:#0f172a;
    color:white;
    padding:40px;
}

.container{
    width:500px;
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
    border-radius:6px;
    border:none;
}

button{

    background:#22c55e;
    color:white;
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

<h2>Edit Student</h2>

<form method="POST">

    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

    <label>Company Name</label>
    <input
        type="text"
        name="company_name"
        value="<?php echo htmlspecialchars($row['company_name']); ?>"
        required>

    <label>Email</label>
    <input
        type="email"
        name="email"
        value="<?php echo htmlspecialchars($row['email']); ?>"
        required>

    <label>Industry</label>
    <input
        type="text"
        name="industry"
        value="<?php echo htmlspecialchars($row['industry']); ?>">

    <label>Company Size</label>
    <input
        type="text"
        name="company_size"
        value="<?php echo htmlspecialchars($row['company_size']); ?>">

    <label>Contact Person</label>
    <input
        type="text"
        name="contact_person"
        value="<?php echo htmlspecialchars($row['contact_person']); ?>">

    <label>Phone</label>
    <input
        type="text"
        name="phone"
        value="<?php echo htmlspecialchars($row['phone']); ?>">

    <label>Website</label>
    <input
        type="text"
        name="website"
        value="<?php echo htmlspecialchars($row['website']); ?>">

    <label>Address</label>
    <input type="textarea"
        name="address"
        value="<?php echo htmlspecialchars($row['address']); ?>">

    <hr>

    <h3>Training Details</h3>

    <label>Course Title</label>
    <input
        type="text"
        name="title"
        value="<?php echo htmlspecialchars($row['title']); ?>">

    <label>Duration (Hours)</label>
    <input
        type="number"
        name="duration_hours"
        value="<?php echo htmlspecialchars($row['duration_hours']); ?>">

    <label>Assigned Trainer ID</label>
    <input
        type="number"
        name="assigned_trainer_id"
        value="<?php echo htmlspecialchars($row['assigned_trainer_id']); ?>">

    <label>Amount</label>
    <input
        type="number"
        name="amount"
        value="<?php echo htmlspecialchars($row['amount']); ?>">

    <label>Preferred Date</label>
    <input
        type="date"
        name="preferred_date"
        value="<?php echo htmlspecialchars($row['preferred_date']); ?>">

    <label>Class Status</label>
    <select name="class_status">
        <option value="Pending" <?php if($row['class_status']=="Pending") echo "selected"; ?>>Pending</option>
        <option value="Approved" <?php if($row['class_status']=="Approved") echo "selected"; ?>>Approved</option>
        <option value="Completed" <?php if($row['class_status']=="Completed") echo "selected"; ?>>Completed</option>
        <option value="Rejected" <?php if($row['class_status']=="Rejected") echo "selected"; ?>>Rejected</option>
    </select>

    <br><br>

    <button type="submit" name="update">
        Update Corporate
    </button>

</form>

</div>

</body>
</html>