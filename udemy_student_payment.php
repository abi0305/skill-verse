<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: udemy_auth.php?tab=login");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$user_name = $_SESSION['user_name'];

$type = isset($_GET['type']) ? $_GET['type'] : '';
$ref_id = isset($_GET['ref_id']) ? intval($_GET['ref_id']) : 0;
$amount = isset($_GET['amount']) ? floatval($_GET['amount']) : 0;
$item = isset($_GET['item']) ? $_GET['item'] : 'Item';

if (!$type || !$ref_id) {
    die("Invalid payment request.");
}

$msg = '';
$msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
    // Payment Successful
    $payment_id = rand(100000, 999999);
    
    if ($type === 'video_access') {
        // Enroll in course
        mysqli_query($conn, "INSERT IGNORE INTO udemy_enrollments (user_id, course_id) VALUES ($user_id, $ref_id)");
        
        $msg = "Payment successful! You are now enrolled in the course.";
        $msg_type = 'success';
        $redirect = 'udemy_student.php?tab=enrollment';
        
    } elseif ($type === 'training') {
        // Fetch training details
        $q = mysqli_query($conn, "SELECT * FROM udemy_student_training WHERE id=$ref_id AND user_id=$user_id");
        if ($q && mysqli_num_rows($q) > 0) {
            $train = mysqli_fetch_assoc($q);
            
            $zoom_id = '';
            $zoom_pass = '';
            $zoom_link = '';
            $venue = '';
            
            if ($train['mode'] === 'online') {
                $zoom_id = rand(100, 999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999);
                $zoom_pass = substr(md5(mt_rand()), 0, 6);
                $zoom_link = 'https://zoom.us/j/' . str_replace(' ', '', $zoom_id) . '?pwd=' . $zoom_pass;
            } else {
                $venue = "UCER Training Center, Block B, Floor 2, Room 204";
            }
            
            mysqli_query($conn, "UPDATE udemy_student_training SET 
                payment_status='paid',
                payment_id=$payment_id,
                class_status='scheduled',
                zoom_meeting_id='$zoom_id',
                zoom_passcode='$zoom_pass',
                zoom_link='$zoom_link',
                venue_address='$venue'
                WHERE id=$ref_id");
                
            $msg = "Payment successful! Your training session has been scheduled.";
            $msg_type = 'success';
            $redirect = 'udemy_student.php?tab=training';
        } else {
            $msg = "Training session not found.";
            $msg_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Udemy Razorpay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background: #f8fafc; }
        .razorpay-bg { background: linear-gradient(135deg, #02042b 0%, #1c367b 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200 relative">
        <?php if ($msg): ?>
            <div class="absolute inset-0 bg-white z-50 flex flex-col items-center justify-center p-8 text-center">
                <div class="w-16 h-16 <?= $msg_type==='success'?'bg-green-100 text-green-500':'bg-red-100 text-red-500' ?> rounded-full flex items-center justify-center mb-4">
                    <i data-lucide="<?= $msg_type==='success'?'check-circle':'x-circle' ?>" class="w-8 h-8"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-800 mb-2"><?= $msg_type==='success'?'Payment Successful!':'Payment Failed' ?></h2>
                <p class="text-slate-500 mb-6"><?= htmlspecialchars($msg) ?></p>
                <?php if ($msg_type==='success'): ?>
                    <a href="<?= $redirect ?>" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition text-center">Return to Dashboard</a>
                <?php else: ?>
                    <a href="udemy_student.php" class="text-blue-600 font-semibold hover:underline">Back to Dashboard</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Razorpay Header -->
        <div class="razorpay-bg p-6 text-white text-center">
            <h1 class="text-xl font-bold tracking-wide flex items-center justify-center gap-2">
                <i data-lucide="shield-check" class="w-5 h-5 text-blue-400"></i> Razorpay Secure
            </h1>
            <p class="text-sm text-blue-200 mt-1">UCER Learning Platform</p>
        </div>

        <div class="p-6">
            <div class="mb-6 pb-6 border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-2">Order Summary</h3>
                <div class="flex justify-between items-start mb-2">
                    <span class="text-slate-800 font-medium"><?= htmlspecialchars($item) ?></span>
                    <span class="text-lg font-bold text-slate-800">₹<?= number_format($amount, 2) ?></span>
                </div>
                <div class="text-xs text-slate-500 flex items-center gap-1"><i data-lucide="user" class="w-3 h-3"></i> <?= htmlspecialchars($user_name) ?></div>
            </div>

            <form method="POST">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Select Payment Method</h3>
                
                <div class="space-y-3 mb-6">
                    <label class="flex items-center p-4 border border-blue-500 bg-blue-50/50 rounded-xl cursor-pointer">
                        <input type="radio" name="method" value="upi" checked class="w-4 h-4 text-blue-600">
                        <div class="ml-3 flex-1">
                            <span class="block text-sm font-bold text-slate-800">UPI / QR</span>
                            <span class="block text-xs text-slate-500">Google Pay, PhonePe, Paytm</span>
                        </div>
                        <i data-lucide="smartphone" class="text-slate-400"></i>
                    </label>
                    <label class="flex items-center p-4 border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 rounded-xl cursor-pointer transition">
                        <input type="radio" name="method" value="card" class="w-4 h-4 text-blue-600">
                        <div class="ml-3 flex-1">
                            <span class="block text-sm font-bold text-slate-800">Card</span>
                            <span class="block text-xs text-slate-500">Visa, MasterCard, RuPay</span>
                        </div>
                        <i data-lucide="credit-card" class="text-slate-400"></i>
                    </label>
                </div>

                <button type="submit" name="pay" class="w-full py-4 bg-[#3399cc] hover:bg-[#2b82ad] text-white font-bold rounded-xl transition shadow-lg shadow-blue-500/30 flex justify-between items-center px-6">
                    <span>Pay ₹<?= number_format($amount, 2) ?></span>
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </button>
            </form>
            
            <div class="mt-6 text-center text-xs text-slate-400 flex items-center justify-center gap-1">
                <i data-lucide="lock" class="w-3 h-3"></i> 100% Secure Payments
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
