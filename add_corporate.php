<?php
include("db.php");

if(isset($_POST['save'])){

    // Get form data
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $company_name = mysqli_real_escape_string($conn,$_POST['company_name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "corporate";
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $email_verified = mysqli_real_escape_string($conn,$_POST['email_verified']);

    // Optional company fields
    $industry = mysqli_real_escape_string($conn,$_POST['industry']);
    $company_size = mysqli_real_escape_string($conn,$_POST['company_size']);
    $contact_person = mysqli_real_escape_string($conn,$_POST['contact_person']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $gst_number = mysqli_real_escape_string($conn,$_POST['gst_number']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $website = mysqli_real_escape_string($conn,$_POST['website']);

    // Insert into udemy_users
    $sql1 = "INSERT INTO udemy_users
    (name,email,password,role,status,email_verified)
    VALUES
    ('$name','$email','$password','$role','$status','$email_verified')";

    if(mysqli_query($conn,$sql1)){

        $user_id = mysqli_insert_id($conn);

        // Insert into udemy_corporate_profiles
        $sql2 = "INSERT INTO udemy_corporate_profiles
        (
            user_id,
            company_name,
            email,
            industry,
            company_size,
            contact_person,
            phone,
            gst_number,
            address,
            website,
            is_profile_complete
        )
        VALUES
        (
            '$user_id',
            '$company_name',
            '$email',
            '$industry',
            '$company_size',
            '$contact_person',
            '$phone',
            '$gst_number',
            '$address',
            '$website',
            1
        )";

        if(mysqli_query($conn,$sql2)){

            header("Location: udemy_admin.php?corporate#corporate");
            exit();

        }else{

            die("Corporate Profile Error : ".mysqli_error($conn));

        }

    }else{

        die("User Table Error : ".mysqli_error($conn));

    }

}
?>

<!DOCTYPE html>
<html>
<head>
   <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Corporate</title>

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

<body>

    <!-- Your complete HTML form starts here -->

    <form method="POST" class="space-y-10">

    <!-- ================= BASIC INFORMATION ================= -->

    <div>

        <h2 class="text-xl font-bold text-white border-b border-slate-700 pb-3 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-user text-blue-400"></i>
            BASIC INFORMATION
        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            <div>
                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    FULL NAME *
                </label>

                <div class="relative">
                    <i class="fa-solid fa-user absolute left-4 top-4 text-slate-500"></i>

                    <input
                    type="text"
                    name="name"
                    required
                    placeholder="Enter Full Name"
                    class="input w-full rounded-xl py-3 pl-12 pr-4 text-white">
                </div>
            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    COMPANY NAME *
                </label>

                <div class="relative">

                    <i class="fa-solid fa-building absolute left-4 top-4 text-slate-500"></i>

                    <input
                    type="text"
                    name="company_name"
                    required
                    placeholder="ABC Pvt Ltd"
                    class="input w-full rounded-xl py-3 pl-12 pr-4 text-white">

                </div>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    OFFICIAL EMAIL *
                </label>

                <div class="relative">

                    <i class="fa-solid fa-envelope absolute left-4 top-4 text-slate-500"></i>

                    <input
                    type="email"
                    name="email"
                    required
                    placeholder="company@gmail.com"
                    class="input w-full rounded-xl py-3 pl-12 pr-4 text-white">

                </div>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    PASSWORD *
                </label>

                <div class="relative">

                    <i class="fa-solid fa-lock absolute left-4 top-4 text-slate-500"></i>

                    <input
                    type="password"
                    name="password"
                    required
                    placeholder="Password"
                    class="input w-full rounded-xl py-3 pl-12 pr-4 text-white">

                </div>

            </div>

        </div>

    </div>



    <!-- ================= COMPANY DETAILS ================= -->

    <div>

        <h2 class="text-xl font-bold text-white border-b border-slate-700 pb-3 mb-6 flex items-center gap-2">

            <i class="fa-solid fa-building text-emerald-400"></i>

            COMPANY DETAILS

        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    INDUSTRY
                </label>

                <select
                name="industry"
                class="input w-full rounded-xl py-3 px-4 text-white">

                    <option value="">Select Industry</option>
                    <option>IT & Software</option>
                    <option>Finance</option>
                    <option>Healthcare</option>
                    <option>Education</option>
                    <option>Manufacturing</option>
                    <option>Retail</option>

                </select>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    COMPANY SIZE
                </label>

                <select
                name="company_size"
                class="input w-full rounded-xl py-3 px-4 text-white">

                    <option>1-50 Employees</option>
                    <option>51-200 Employees</option>
                    <option>201-500 Employees</option>
                    <option>501-1000 Employees</option>
                    <option>1000+ Employees</option>

                </select>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    CONTACT PERSON
                </label>

                <div class="relative">

                    <i class="fa-solid fa-id-card absolute left-4 top-4 text-slate-500"></i>

                    <input
                    type="text"
                    name="contact_person"
                    class="input w-full rounded-xl py-3 pl-12 pr-4 text-white">

                </div>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    PHONE NUMBER
                </label>

                <div class="relative">

                    <i class="fa-solid fa-phone absolute left-4 top-4 text-slate-500"></i>

                    <input
                    type="text"
                    name="phone"
                    class="input w-full rounded-xl py-3 pl-12 pr-4 text-white">

                </div>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    GST NUMBER
                </label>

                <input
                type="text"
                name="gst_number"
                class="input w-full rounded-xl py-3 px-4 text-white">

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    WEBSITE
                </label>

                <input
                type="url"
                name="website"
                class="input w-full rounded-xl py-3 px-4 text-white">

            </div>

        </div>

    </div>



    <!-- ================= ADDRESS ================= -->

    <div>

        <h2 class="text-xl font-bold text-white border-b border-slate-700 pb-3 mb-6 flex items-center gap-2">

            <i class="fa-solid fa-location-dot text-pink-400"></i>

            COMPANY ADDRESS

        </h2>

        <textarea
        name="address"
        rows="5"
        placeholder="Enter Company Address"
        class="input w-full rounded-xl py-3 px-4 text-white resize-none"></textarea>

    </div>



    <!-- ================= ACCOUNT SETTINGS ================= -->

    <div>

        <h2 class="text-xl font-bold text-white border-b border-slate-700 pb-3 mb-6 flex items-center gap-2">

            <i class="fa-solid fa-gear text-cyan-400"></i>

            ACCOUNT SETTINGS

        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    STATUS
                </label>

                <select
                name="status"
                class="input w-full rounded-xl py-3 px-4 text-white">

                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>

                </select>

            </div>

            <div>

                <label class="block text-slate-400 text-sm font-semibold mb-2">
                    EMAIL VERIFIED
                </label>

                <select
                name="email_verified"
                class="input w-full rounded-xl py-3 px-4 text-white">

                    <option value="1">Yes</option>
                    <option value="0">No</option>

                </select>

            </div>

        </div>

    </div>



    <button
    type="submit"
    name="save"
    class="w-full py-4 rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-emerald-500 text-white font-bold text-lg hover:scale-105 transition-all">

        <i class="fa-solid fa-building mr-2"></i>

        CREATE CORPORATE ACCOUNT

    </button>

</form>

</body>
</html>