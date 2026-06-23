<?php
include("sql.php");
$msg = "";
$track_res = null;

// Handle New Complaint
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_complaint'])) {
    $complaint_id = "CMP" . mt_rand(10000, 99999);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $reg_no = mysqli_real_escape_string($conn, $_POST['reg_no']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = "Pending";
    
    // Check if an image is uploaded
    $uploaded_image = "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $target_dir = "gallery_images/"; 
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $uploaded_image = $target_file;
    }

    $insert = "INSERT INTO complaints (complaint_id, name, reg_no, department, type, location, description, image, status) 
               VALUES ('$complaint_id', '$name', '$reg_no', '$department', '$type', '$location', '$description', '$uploaded_image', '$status')";
    
    if (mysqli_query($conn, $insert)) {
        $msg = "<div class='bg-green-100 text-green-800 p-4 rounded mb-4 font-semibold shadow-sm border border-green-200'>Complaint Submitted Successfully! Your Tracking ID: <strong>$complaint_id</strong></div>";
    } else {
        $msg = "<div class='bg-red-100 text-red-800 p-4 rounded mb-4 font-semibold shadow-sm border border-red-200'>Error Submitting Complaint: " . mysqli_error($conn) . "</div>";
    }
}

// Handle Tracking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['track_complaint'])) {
    $track_id = mysqli_real_escape_string($conn, $_POST['track_id']);
    $t_sql = "SELECT * FROM complaints WHERE complaint_id='$track_id' LIMIT 1";
    $t_result = mysqli_query($conn, $t_sql);
    if (mysqli_num_rows($t_result) > 0) {
        $track_res = mysqli_fetch_assoc($t_result);
    } else {
        $track_res = "Not Found";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Complaint Form</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
<?php include("header.php"); ?>
<?php include("navbar.php"); ?>

<!-- TRACKING SECTION -->
<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-md border border-indigo-100 w-full mb-6">
    <h3 class="text-2xl font-bold text-indigo-900 mb-4 flex items-center">
        <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        Track Existing Complaint
    </h3>
    <form method="POST" class="flex flex-col sm:flex-row items-center gap-4">
        <input type="text" name="track_id" placeholder="Enter Tracking ID (e.g. CMP12345)" required class="flex-grow w-full sm:w-auto px-4 py-3 border border-indigo-200 rounded-lg focus:ring-2 focus:ring-indigo-600 outline-none">
        <button type="submit" name="track_complaint" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-3 rounded-lg shadow-md transition">
            Check Status
        </button>
    </form>
    
    <?php if($track_res === "Not Found"): ?>
        <div class="mt-6 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200 font-semibold flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Invalid Tracking ID or Complaint not found.
        </div>
    <?php elseif(is_array($track_res)): ?>
        <div class="mt-6 p-6 bg-indigo-50 border border-indigo-100 rounded-xl shadow-inner">
            <h4 class="text-lg font-bold text-indigo-900 border-b border-indigo-200 pb-3 mb-4">Status for <?php echo htmlspecialchars($track_res['complaint_id']); ?></h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <p><span class="font-bold text-gray-500 uppercase tracking-wide text-xs inline-block w-24">Name:</span> <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($track_res['name']); ?></span></p>
                <p><span class="font-bold text-gray-500 uppercase tracking-wide text-xs inline-block w-24">Type:</span> <span class="font-semibold text-gray-800"><?php echo htmlspecialchars($track_res['type']); ?></span></p>
                <p><span class="font-bold text-gray-500 uppercase tracking-wide text-xs inline-block w-24">Date:</span> <span class="font-semibold text-gray-800"><?php echo date("d M Y h:i A", strtotime($track_res['created_at'])); ?></span></p>
                <p><span class="font-bold text-gray-500 uppercase tracking-wide text-xs inline-block w-24">Status:</span> 
                    <span class="px-3 py-1 rounded-full text-white font-bold shadow-sm text-xs <?php echo ($track_res['status']=='Pending') ? 'bg-amber-500' : (($track_res['status']=='In Progress') ? 'bg-blue-500' : 'bg-green-600'); ?>">
                        <?php echo htmlspecialchars($track_res['status']); ?>
                    </span>
                </p>
                <div class="col-span-1 sm:col-span-2 mt-2">
                    <span class="font-bold text-gray-500 uppercase tracking-wide text-xs block mb-1">Description:</span>
                    <p class="text-gray-800 bg-white p-3 rounded border border-gray-200"><?php echo nl2br(htmlspecialchars($track_res['description'])); ?></p>
                </div>
                <?php if(!empty($track_res['remarks'])): ?>
                <div class="col-span-1 sm:col-span-2 mt-2">
                    <span class="font-bold text-indigo-600 uppercase tracking-wide text-xs block mb-1">Admin Remarks:</span>
                    <p class="text-indigo-900 bg-white p-3 rounded border border-indigo-200 font-medium"><?php echo nl2br(htmlspecialchars($track_res['remarks'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="max-w-4xl mx-auto bg-white p-10 rounded-2xl shadow-xl mb-12 w-full border border-gray-100">
    <div class="text-center mb-8 border-b border-gray-200 pb-6">
        <h2 class="text-3xl font-extrabold text-blue-900 tracking-tight">Lodge a New Complaint</h2>
        <p class="text-gray-500 mt-2">Submit your grievances. We are here to help!</p>
    </div>
    
    <?php echo $msg; ?>
    
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Student Name/Staff Name</label>
                <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Registration No / ID No</label>
                <input type="text" name="reg_no" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Department</label>
                <select name="department" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white transition">
                    <option value="">Select Department</option>
                    <option value="Civil Engineering">Civil Engineering</option>
                    <option value="Computer Science and Engineering">Computer Science and Engineering</option>
                    <option value="Electronics and Communication">Electronics and Communication</option>
                    <option value="Electrical and Electronics">Electrical and Electronics</option>
                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Complaint Type</label>
                <select name="type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 bg-white transition">
                    <option value="">Select Type</option>
                    <option value="Infrastructure">Infrastructure Maintenance</option>
                    <option value="Hostel">Hostel Issue</option>
                    <option value="Library">Library Issue</option>
                    <option value="Harassment/Ragging">Harassment / Ragging</option>
                    <option value="IT Support">IT / WiFi Issue</option>
                    <option value="Academic">Academic / Faculty Issue</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-gray-700 font-bold mb-2">Location/Room/Lab (if applicable)</label>
            <input type="text" name="location" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 transition">
        </div>
        <div>
            <label class="block text-gray-700 font-bold mb-2">Complaint Description</label>
            <textarea name="description" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 transition" placeholder="Please describe your issue in detail..."></textarea>
        </div>
        <div>
            <label class="block text-gray-700 font-bold mb-2">Attachment / Image Proof (Optional)</label>
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
        </div>
        <div class="text-right mt-8 border-t border-gray-200 pt-6">
            <button type="submit" name="submit_complaint" class="bg-blue-700 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-blue-800 hover:shadow-xl transition-all duration-300 text-lg">
                Submit Complaint
            </button>
        </div>
    </form>
</div>
<?php include("footer.php"); ?>
</body>
</html>