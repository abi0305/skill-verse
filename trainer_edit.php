<?php

include("db.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];
    

    $sql = "SELECT
     u.id AS user_id,
            t.id AS training_id,
            u.name,
            u.email,
            t.college_name,
            t.department,
            t.experience_years,
            t.skills
        FROM udemy_users u
        INNER JOIN udemy_trainer_profiles t
        ON u.id = t.user_id
        WHERE t.id='$id'";
    $result = mysqli_query($conn,$sql);

    $trainer = mysqli_fetch_assoc($result);
   
}
    if(isset($_POST['update'])){

    $id = $_POST['id'];
    $user_id = $_POST['user_id'];

    $name = $_POST['name'];
    $email = $_POST['email'];

    $college = $_POST['college_name'];
    $department = $_POST['department'];
    $experience = $_POST['experience_years'];
    $skills = $_POST['skills'];

    // Update user table
    $sql1 = "UPDATE udemy_users
             SET
                name='$name',
                email='$email'
             WHERE id='$user_id'";

    if(!mysqli_query($conn,$sql1)){
        die(mysqli_error($conn));
    }

    // Update trainer profile
    $sql2 = "UPDATE udemy_trainer_profiles
             SET
                college_name='$college',
                department='$department',
                experience_years='$experience',
                skills='$skills'
             WHERE id='$id'";

    if(!mysqli_query($conn,$sql2)){
        die(mysqli_error($conn));
    }

    header("Location: udemy_admin.php?updated=1#trainers");
    exit();
}




?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Trainer</title>

    <style>

    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body{
    background:linear-gradient(135deg,#eef2ff,#dbeafe);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    padding:30px;
}

.form-container{
    width:100%;
    max-width:550px;
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.form-container h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:25px;
    font-size:28px;
}

label{
    display:block;
    margin-top:18px;
    margin-bottom:8px;
    font-weight:600;
    color:#374151;
}

input[type="text"],
input[type="number"],
textarea{
    width:100%;
    padding:12px 15px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    font-size:16px;
    transition:0.3s;
    outline:none;
}

input:focus,
textarea:focus{
    border-color:#2563eb;
    box-shadow:0 0 8px rgba(37,99,235,.2);
}

textarea{
    resize:vertical;
    min-height:120px;
}

button{
    width:100%;
    margin-top:25px;
    padding:14px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

button:active{
    transform:scale(0.98);
}

@media(max-width:600px){

.form-container{
    padding:25px;
}

.form-container h2{
    font-size:24px;
}

}

    </style>

</head>
<body>



<form method="POST">

<input type="hidden"
name="id"
value="<?php echo $trainer['training_id']; ?>">

<input type="hidden"
name="user_id"
value="<?php echo $trainer['user_id']; ?>">
<label>Name</label>
<input
type="text"
name="name"
value="<?php echo htmlspecialchars($trainer['name']); ?>"
required>

<label>Email</label>
<input
type="email"
name="email"
value="<?php echo htmlspecialchars($trainer['email']); ?>"
required>




<label>College</label>

<input type="text"
name="college_name"
value="<?php echo htmlspecialchars($trainer['college_name']); ?>">

<label>Department</label>

<input type="text"
name="department"
value="<?php echo htmlspecialchars($trainer['department']); ?>">

<label>Experience</label>

<input type="number"
name="experience_years"
value="<?php echo $trainer['experience_years']; ?>">

<label>Skills</label>

<textarea name="skills"><?php echo htmlspecialchars($trainer['skills']); ?></textarea>

<button type="submit" name="update">
Update Trainer
</button>

</form>
</html>