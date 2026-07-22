<?php
include("db.php");

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "student";
    $status = $_POST['status'];
    $email_verified = $_POST['email_verified'];

    $sql = "INSERT INTO udemy_users
            (name,email,password,role,status,email_verified)
            VALUES
            ('$name','$email','$password','$role','$status','$email_verified')";

    if(mysqli_query($conn,$sql)){

        $user_id = mysqli_insert_id($conn);

        mysqli_query($conn,"
            INSERT INTO udemy_student_training(user_id)
            VALUES('$user_id')
        ");

        header("Location: udemy_admin.php?students#students");
        exit();

    }else{
        die("MySQL Error : ".mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Student</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

body{
font-family:'Poppins',sans-serif;
    background:#020617;
    overflow-x:hidden;
    overflow-y:auto;
    min-height:100vh;
    padding:40px 20px;
}

.bg1{
position:absolute;
width:450px;
height:450px;
background:#3b82f6;
border-radius:50%;
filter:blur(180px);
top:-120px;
left:-120px;
opacity:.4;
animation:move1 10s infinite alternate;
}

.bg2{
position:absolute;
width:450px;
height:450px;
background:#10b981;
border-radius:50%;
filter:blur(180px);
bottom:-120px;
right:-120px;
opacity:.35;
animation:move2 10s infinite alternate;
}

@keyframes move1{
from{transform:translateY(0);}
to{transform:translateY(60px);}
}

@keyframes move2{
from{transform:translateY(0);}
to{transform:translateY(-60px);}
}

.glass{
background:rgba(15,23,42,.65);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.08);
box-shadow:0 20px 60px rgba(0,0,0,.45);
}

.input{
background:#0f172a;
border:1px solid #334155;
transition:.3s;
}

.input:focus{
border-color:#3b82f6;
box-shadow:0 0 20px rgba(59,130,246,.35);
outline:none;
}

</style>

</head>

<body class="flex items-center justify-center min-h-screen">

<div class="bg1"></div>
<div class="bg2"></div>

<div class="glass w-full max-w-3xl rounded-3xl p-10 z-10">

<div class="text-center mb-10">

<div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-600 to-emerald-500 flex items-center justify-center mx-auto text-white text-3xl shadow-lg">
<i class="fa-solid fa-user-graduate"></i>
</div>

<h1 class="text-4xl font-bold text-white mt-5">
Add New Student
</h1>

<p class="text-slate-400 mt-2">
Create a student account for the training portal
</p>

</div>

<form method="POST">

<div class="grid md:grid-cols-2 gap-6">

<div>
<label class="text-slate-300 mb-2 block">Full Name</label>

<div class="relative">
<i class="fa-solid fa-user absolute left-4 top-4 text-slate-500"></i>

<input
type="text"
name="name"
required
class="input w-full rounded-xl py-3 pl-12 pr-4 text-white"
placeholder="Enter student name">

</div>

</div>

<div>

<label class="text-slate-300 mb-2 block">Email</label>

<div class="relative">

<i class="fa-solid fa-envelope absolute left-4 top-4 text-slate-500"></i>

<input
type="email"
name="email"
required
class="input w-full rounded-xl py-3 pl-12 pr-4 text-white"
placeholder="Enter email">

</div>

</div>

<div>

<label class="text-slate-300 mb-2 block">Password</label>

<div class="relative">

<i class="fa-solid fa-lock absolute left-4 top-4 text-slate-500"></i>

<input
type="password"
name="password"
required
class="input w-full rounded-xl py-3 pl-12 pr-4 text-white"
placeholder="Enter password">

</div>

</div>

<div>

<label class="text-slate-300 mb-2 block">Role</label>

<input
type="text"
value="Student"
readonly
class="input w-full rounded-xl py-3 px-4 text-slate-300">

</div>

<div>

<label class="text-slate-300 mb-2 block">Status</label>

<select
name="status"
class="input w-full rounded-xl py-3 px-4 text-white">

<option value="active">🟢 Active</option>
<option value="inactive">🔴 Inactive</option>

</select>

</div>

<div>

<label class="text-slate-300 mb-2 block">
Email Verified
</label>

<select
name="email_verified"
class="input w-full rounded-xl py-3 px-4 text-white">

<option value="1">✅ Yes</option>
<option value="0">❌ No</option>

</select>

</div>

</div>

<button
type="submit"
name="save"
class="mt-10 w-full py-4 rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-emerald-500 text-white font-semibold text-lg hover:scale-[1.02] transition duration-300 shadow-xl shadow-blue-900">

<i class="fa-solid fa-plus mr-2"></i>
Add Student

</button>

</form>

</div>

</body>
</html>