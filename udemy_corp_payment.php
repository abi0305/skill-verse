<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: udemy_auth.php?tab=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ensure tables exist
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `payment_type` ENUM('video_access','online_class','training_request') NOT NULL,
    `reference_id` INT DEFAULT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `currency` VARCHAR(10) DEFAULT 'INR',
    `razorpay_order_id` VARCHAR(100) DEFAULT '',
    `razorpay_payment_id` VARCHAR(100) DEFAULT '',
    `transaction_id` VARCHAR(100) DEFAULT '',
    `status` ENUM('pending','processing','paid','failed','refunded') DEFAULT 'pending',
    `payment_method` VARCHAR(50) DEFAULT 'card',
    `card_last4` VARCHAR(4) DEFAULT '',
    `paid_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Get payment details from request
$payment_type = $_GET['type'] ?? $_POST['payment_type'] ?? '';
$ref_id       = intval($_GET['ref_id'] ?? $_POST['ref_id'] ?? 0);
$amount       = floatval($_GET['amount'] ?? $_POST['amount'] ?? 0);
$item_name    = $_GET['item'] ?? $_POST['item_name'] ?? 'Training Service';

// Validate
if (empty($payment_type) || $amount <= 0) {
    header("Location: udemy_corporate.php");
    exit();
}

$msg = '';
$payment_success = false;

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'process_payment') {
    $card_number = preg_replace('/\s/', '', $_POST['card_number'] ?? '');
    $card_expiry = $_POST['card_expiry'] ?? '';
    $card_cvv    = $_POST['card_cvv'] ?? '';
    $card_name   = mysqli_real_escape_string($conn, $_POST['card_name'] ?? '');
    $payment_type = $_POST['payment_type'];
    $ref_id       = intval($_POST['ref_id']);
    $amount       = floatval($_POST['amount']);
    $item_name    = $_POST['item_name'] ?? 'Training Service';

    // Validate card (simulated)
    if (strlen($card_number) < 13 || empty($card_expiry) || strlen($card_cvv) < 3) {
        $msg = "Please enter valid card details.";
    } else {
        // Simulate Razorpay payment processing
        $rzp_order_id   = 'order_' . strtoupper(substr(md5(uniqid()), 0, 14));
        $rzp_payment_id = 'pay_' . strtoupper(substr(md5(rand()), 0, 14));
        $txn_id         = 'TXN' . date('YmdHis') . rand(1000, 9999);
        $card_last4     = substr($card_number, -4);

        // Insert payment record
        $pt = mysqli_real_escape_string($conn, $payment_type);
        mysqli_query($conn, "INSERT INTO udemy_payments
            (user_id, payment_type, reference_id, amount, currency, razorpay_order_id, razorpay_payment_id, transaction_id, status, payment_method, card_last4, paid_at)
            VALUES ($user_id, '$pt', $ref_id, $amount, 'INR', '$rzp_order_id', '$rzp_payment_id', '$txn_id', 'paid', 'card', '$card_last4', NOW())");
        $payment_id = mysqli_insert_id($conn);

        // Post-payment actions based on type
        if ($payment_type === 'video_access') {
            // Grant video course access
            mysqli_query($conn, "INSERT IGNORE INTO udemy_corp_video_access (user_id, course_id, payment_id, expires_at)
                VALUES ($user_id, $ref_id, $payment_id, DATE_ADD(NOW(), INTERVAL 365 DAY))");
            // Also enroll in the course for the player
            mysqli_query($conn, "INSERT IGNORE INTO udemy_enrollments (user_id, course_id) VALUES ($user_id, $ref_id)");
        } elseif ($payment_type === 'online_class') {
            // Update online class with payment and generate Zoom meeting ID
            $zoom_id   = rand(100,999) . '-' . rand(1000,9999) . '-' . rand(1000,9999);
            $zoom_pass = strtoupper(substr(md5(rand()), 0, 6));
            $zoom_link = "https://zoom.us/j/" . str_replace('-', '', $zoom_id) . "?pwd=" . $zoom_pass;

            mysqli_query($conn, "UPDATE udemy_corp_online_classes SET
                payment_id=$payment_id, payment_status='paid',
                zoom_meeting_id='$zoom_id', zoom_passcode='$zoom_pass', zoom_link='$zoom_link',
                class_status='scheduled'
                WHERE id=$ref_id AND user_id=$user_id");

            // Log auto action
            mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description)
                VALUES ('zoom_generated', 'udemy_corp_online_classes', $ref_id, 'Zoom meeting ID $zoom_id generated after payment $txn_id')");
        }

        $payment_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Secure Payment | Razorpay Checkout</title>
<meta name="description" content="Complete your payment securely via Razorpay.">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body { font-family:'Outfit',sans-serif; }
.hero-bg { background: radial-gradient(circle at 50% 0%,rgba(59,130,246,.12) 0%,transparent 50%), #0b0f19; }
@keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
.fade-up { animation: fadeUp .5s ease forwards; }
.glass { background:rgba(15,23,42,.6); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,.05); }
@keyframes checkmark { 0%{transform:scale(0)} 50%{transform:scale(1.2)} 100%{transform:scale(1)} }
.check-anim { animation: checkmark .5s ease forwards; }
@keyframes confetti { 0%{opacity:1;transform:translateY(0) rotate(0)} 100%{opacity:0;transform:translateY(-60px) rotate(360deg)} }
.confetti { animation: confetti 1.2s ease forwards; }
</style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex items-center justify-center p-4 hero-bg">

<?php if ($payment_success): ?>
<!-- ═══ PAYMENT SUCCESS ═══ -->
<div class="max-w-md w-full text-center fade-up">
  <!-- Confetti dots -->
  <div class="relative h-16 mx-auto mb-4">
    <div class="absolute left-1/4 top-0 w-3 h-3 rounded-full bg-emerald-400 confetti" style="animation-delay:.1s"></div>
    <div class="absolute left-1/2 top-2 w-2 h-2 rounded-full bg-blue-400 confetti" style="animation-delay:.2s"></div>
    <div class="absolute left-3/4 top-0 w-3 h-3 rounded-full bg-amber-400 confetti" style="animation-delay:.3s"></div>
    <div class="absolute left-1/3 top-4 w-2 h-2 rounded-full bg-fuchsia-400 confetti" style="animation-delay:.15s"></div>
    <div class="absolute left-2/3 top-3 w-2 h-2 rounded-full bg-cyan-400 confetti" style="animation-delay:.25s"></div>
  </div>

  <div class="glass rounded-3xl p-10">
    <div class="w-20 h-20 mx-auto bg-emerald-500/20 rounded-full flex items-center justify-center mb-6 check-anim">
      <i data-lucide="check-circle-2" class="w-12 h-12 text-emerald-400"></i>
    </div>

    <h1 class="text-2xl font-bold text-white mb-2">Payment Successful! 🎉</h1>
    <p class="text-slate-400 text-sm mb-6">Your transaction has been processed successfully via Razorpay.</p>

    <div class="bg-slate-950/60 rounded-xl p-5 space-y-3 text-left mb-6">
      <div class="flex justify-between text-sm">
        <span class="text-slate-400">Transaction ID</span>
        <span class="text-white font-mono font-bold text-xs"><?= $txn_id ?></span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-400">Razorpay Order</span>
        <span class="text-white font-mono text-xs"><?= $rzp_order_id ?></span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-400">Amount Paid</span>
        <span class="text-emerald-400 font-bold">₹<?= number_format($amount, 2) ?></span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-400">Card</span>
        <span class="text-white">**** **** **** <?= $card_last4 ?></span>
      </div>
      <div class="flex justify-between text-sm">
        <span class="text-slate-400">Service</span>
        <span class="text-white text-xs"><?= htmlspecialchars($item_name) ?></span>
      </div>
      <?php if ($payment_type === 'online_class' && isset($zoom_id)): ?>
      <div class="border-t border-slate-800 pt-3 mt-3">
        <div class="flex justify-between text-sm">
          <span class="text-slate-400">Zoom Meeting ID</span>
          <span class="text-cyan-400 font-mono font-bold"><?= $zoom_id ?></span>
        </div>
        <div class="flex justify-between text-sm mt-2">
          <span class="text-slate-400">Passcode</span>
          <span class="text-cyan-400 font-mono font-bold"><?= $zoom_pass ?></span>
        </div>
      </div>
      <?php endif; ?>
    </div>

    <div class="flex gap-3">
      <a href="udemy_corporate.php" class="flex-1 py-3 bg-gradient-to-r from-emerald-600 to-blue-600 text-white font-bold rounded-xl text-center text-sm hover:opacity-90 transition flex items-center justify-center gap-2">
        <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Go to Dashboard
      </a>
      <?php if ($payment_type === 'video_access'): ?>
      <a href="udemy_player.php?course_id=<?= $ref_id ?>" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 text-white font-bold rounded-xl text-center text-sm transition flex items-center justify-center gap-2">
        <i data-lucide="play-circle" class="w-4 h-4"></i> Watch Now
      </a>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php else: ?>
<!-- ═══ PAYMENT FORM ═══ -->
<div class="max-w-lg w-full fade-up">
  <!-- Razorpay-style header -->
  <div class="glass rounded-t-3xl p-6 border-b-0">
    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-tr from-blue-600 to-blue-400 rounded-xl flex items-center justify-center">
          <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
        </div>
        <div>
          <h2 class="font-bold text-white text-lg">Razorpay Checkout</h2>
          <p class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Secure Payment Gateway</p>
        </div>
      </div>
      <a href="udemy_corporate.php" class="text-slate-500 hover:text-white transition">
        <i data-lucide="x" class="w-5 h-5"></i>
      </a>
    </div>

    <!-- Order Summary -->
    <div class="bg-slate-950/60 rounded-xl p-4">
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 bg-violet-500/20 rounded-lg flex items-center justify-center">
            <i data-lucide="<?= $payment_type === 'video_access' ? 'play-circle' : 'video' ?>" class="w-5 h-5 text-violet-400"></i>
          </div>
          <div>
            <p class="text-sm font-semibold text-white"><?= htmlspecialchars($item_name) ?></p>
            <p class="text-[11px] text-slate-500"><?= $payment_type === 'video_access' ? 'Lifetime Video Access' : 'Live Online Class' ?></p>
          </div>
        </div>
        <div class="text-right">
          <p class="text-lg font-bold text-white">₹<?= number_format($amount, 2) ?></p>
          <p class="text-[10px] text-slate-500">Including GST</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Card Form -->
  <div class="glass rounded-b-3xl p-6 border-t-0" style="border-top:1px solid rgba(255,255,255,.03)">
    <?php if ($msg): ?>
    <div class="bg-red-500/10 border border-red-500/30 text-red-300 p-3 rounded-xl text-sm mb-4 flex items-center gap-2">
      <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i> <?= htmlspecialchars($msg) ?>
    </div>
    <?php endif; ?>

    <form method="POST" id="paymentForm">
      <input type="hidden" name="action" value="process_payment">
      <input type="hidden" name="payment_type" value="<?= htmlspecialchars($payment_type) ?>">
      <input type="hidden" name="ref_id" value="<?= $ref_id ?>">
      <input type="hidden" name="amount" value="<?= $amount ?>">
      <input type="hidden" name="item_name" value="<?= htmlspecialchars($item_name) ?>">

      <!-- Payment Methods -->
      <div class="flex gap-2 mb-6">
        <button type="button" class="flex-1 py-2.5 bg-blue-500/10 border border-blue-500/30 text-blue-400 rounded-lg text-xs font-bold flex items-center justify-center gap-2">
          <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Card
        </button>
        <button type="button" class="flex-1 py-2.5 bg-slate-950/60 border border-slate-800 text-slate-500 rounded-lg text-xs font-bold flex items-center justify-center gap-2" disabled>
          <i data-lucide="building" class="w-3.5 h-3.5"></i> Net Banking
        </button>
        <button type="button" class="flex-1 py-2.5 bg-slate-950/60 border border-slate-800 text-slate-500 rounded-lg text-xs font-bold flex items-center justify-center gap-2" disabled>
          <i data-lucide="smartphone" class="w-3.5 h-3.5"></i> UPI
        </button>
      </div>

      <div class="space-y-4">
        <!-- Card Number -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Card Number</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="credit-card" class="w-4 h-4"></i></span>
            <input type="text" name="card_number" required maxlength="19" placeholder="4111 1111 1111 1111"
              id="cardNumber"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition font-mono tracking-wider">
            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center gap-1.5" id="cardIcons">
              <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-600/20 text-blue-400 font-bold">VISA</span>
              <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-600/20 text-amber-400 font-bold">MC</span>
            </span>
          </div>
        </div>

        <!-- Name -->
        <div>
          <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Cardholder Name</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i data-lucide="user" class="w-4 h-4"></i></span>
            <input type="text" name="card_name" required placeholder="Name on card"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
          </div>
        </div>

        <!-- Expiry + CVV -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Expiry Date</label>
            <input type="text" name="card_expiry" required maxlength="5" placeholder="MM/YY"
              id="cardExpiry"
              class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition font-mono text-center tracking-wider">
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">CVV</label>
            <div class="relative">
              <input type="password" name="card_cvv" required maxlength="4" placeholder="•••"
                class="w-full bg-slate-950/60 border border-slate-800 rounded-xl py-3 px-4 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition font-mono text-center tracking-wider">
              <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-600"><i data-lucide="lock" class="w-3.5 h-3.5"></i></span>
            </div>
          </div>
        </div>
      </div>

      <button type="submit" id="payBtn"
        class="w-full mt-6 py-3.5 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all duration-200 hover:-translate-y-0.5 flex items-center justify-center gap-2 text-sm">
        <i data-lucide="lock" class="w-4 h-4"></i>
        Pay ₹<?= number_format($amount, 2) ?> Securely
      </button>

      <div class="flex items-center justify-center gap-4 mt-4 text-[10px] text-slate-500">
        <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-3 h-3 text-emerald-500"></i> 256-bit SSL</span>
        <span class="flex items-center gap-1"><i data-lucide="lock" class="w-3 h-3 text-blue-500"></i> PCI DSS Compliant</span>
        <span class="flex items-center gap-1"><i data-lucide="check-circle" class="w-3 h-3 text-violet-500"></i> Razorpay Secured</span>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script>
lucide.createIcons();

// Card number formatting
const cn = document.getElementById('cardNumber');
if (cn) cn.addEventListener('input', e => {
  let v = e.target.value.replace(/\D/g,'');
  v = v.replace(/(.{4})/g, '$1 ').trim();
  e.target.value = v.substring(0, 19);
});

// Expiry formatting
const ce = document.getElementById('cardExpiry');
if (ce) ce.addEventListener('input', e => {
  let v = e.target.value.replace(/\D/g,'');
  if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2);
  e.target.value = v.substring(0, 5);
});

// Submit animation
const form = document.getElementById('paymentForm');
const btn  = document.getElementById('payBtn');
if (form) form.addEventListener('submit', () => {
  btn.innerHTML = '<svg class="animate-spin w-5 h-5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="60 30"/></svg> Processing...';
  btn.disabled = true;
  btn.classList.add('opacity-75');
});
</script>
</body>
</html>
