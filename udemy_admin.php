<?php
session_start();
require_once "db.php";

// ─── Auth Gate ────────────────────────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_admin.php");
    exit();
}

$admin_name = $_SESSION['user_name'] ?? 'Administrator';

// ─── Handle POST Actions ──────────────────────────────────────────────────────
$msg = '';
$msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'approve_trainer') {
        $tid = intval($_POST['trainer_id']);
        mysqli_query($conn, "UPDATE udemy_trainer_profiles SET is_verified=1 WHERE id=$tid");
        $msg = "Trainer approved successfully.";
    } elseif ($action === 'reject_trainer') {
        $tid = intval($_POST['trainer_id']);
        mysqli_query($conn, "UPDATE udemy_trainer_profiles SET is_verified=2 WHERE id=$tid");
        $msg = "Trainer rejected.";
        $msg_type = 'warning';
    } elseif ($action === 'approve_course') {
        $cid = intval($_POST['course_id']);
        mysqli_query($conn, "UPDATE udemy_courses SET status='approved' WHERE id=$cid");
        $msg = "Course approved.";
    } elseif ($action === 'reject_course') {
        $cid = intval($_POST['course_id']);
        mysqli_query($conn, "UPDATE udemy_courses SET status='rejected' WHERE id=$cid");
        $msg = "Course rejected.";
        $msg_type = 'warning';
    } elseif ($action === 'toggle_student') {
        $sid = intval($_POST['student_id']);
        $cur = $_POST['cur_status'];
        $new = ($cur === 'active') ? 'suspended' : 'active';
        mysqli_query($conn, "UPDATE udemy_users SET status='$new' WHERE id=$sid");
        $msg = "Student status updated to $new.";
    } elseif ($action === 'broadcast') {
        $title  = mysqli_real_escape_string($conn, $_POST['notif_title']);
        $body   = mysqli_real_escape_string($conn, $_POST['notif_body']);
        $target = mysqli_real_escape_string($conn, $_POST['notif_target']);
        mysqli_query($conn, "INSERT INTO udemy_notifications(title,body,target_role,created_at) VALUES('$title','$body','$target',NOW())");
        $msg = "Notification broadcast sent to: $target.";
    } elseif ($action === 'issue_cert') {
        $uid   = intval($_POST['cert_user_id']);
        $cname = mysqli_real_escape_string($conn, $_POST['cert_course']);
        $grade = mysqli_real_escape_string($conn, $_POST['cert_grade']);
        mysqli_query($conn, "INSERT INTO udemy_certificates(user_id,course_name,grade,issued_at) VALUES($uid,'$cname','$grade',NOW())");
        $msg = "Certificate issued.";
    } elseif ($action === 'assign_request') {
        $oid  = intval($_POST['opp_id']);
        $trid = intval($_POST['assign_trainer']);
        mysqli_query($conn, "UPDATE udemy_training_opportunities SET status='assigned', assigned_trainer_id=$trid WHERE id=$oid");
        $msg = "Training request assigned.";
    }
}

// ─── Ensure Support Tables Exist ─────────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS udemy_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    target_role VARCHAR(50) DEFAULT 'all',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS udemy_certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_name VARCHAR(255) NOT NULL,
    grade VARCHAR(20) DEFAULT 'Pass',
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ─── Safely ensure status columns exist in pre-existing tables ────────────────
$res_courses = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_courses` LIKE 'status'");
if ($res_courses && mysqli_num_rows($res_courses) == 0) {
    mysqli_query($conn, "ALTER TABLE `udemy_courses` ADD COLUMN `status` VARCHAR(50) DEFAULT 'pending'");
    // Auto-approve existing seeded courses so they are active
    mysqli_query($conn, "UPDATE `udemy_courses` SET `status` = 'approved'");
}

$res_users = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_users` LIKE 'status'");
if ($res_users && mysqli_num_rows($res_users) == 0) {
    mysqli_query($conn, "ALTER TABLE `udemy_users` ADD COLUMN `status` VARCHAR(20) DEFAULT 'active'");
}

// ─── Ensure udemy_training_opportunities has all required columns ─────────────
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `udemy_training_opportunities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_name` VARCHAR(255) NOT NULL DEFAULT '',
    `title` VARCHAR(255) NOT NULL DEFAULT '',
    `tags` VARCHAR(255) DEFAULT '',
    `mode` VARCHAR(100) DEFAULT 'Online',
    `participants` INT DEFAULT 20,
    `duration` VARCHAR(100) DEFAULT '4 Weeks',
    `budget` INT DEFAULT 0,
    `deadline` DATE DEFAULT NULL,
    `status` VARCHAR(50) DEFAULT 'matching',
    `assigned_trainer_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Add missing columns to existing tables
$opp_cols = ['deadline' => "ADD COLUMN `deadline` DATE DEFAULT NULL",
             'assigned_trainer_id' => "ADD COLUMN `assigned_trainer_id` INT DEFAULT NULL",
             'tags' => "ADD COLUMN `tags` VARCHAR(255) DEFAULT ''",
             'participants' => "ADD COLUMN `participants` INT DEFAULT 20",
             'duration' => "ADD COLUMN `duration` VARCHAR(100) DEFAULT '4 Weeks'",
             'company_name' => "ADD COLUMN `company_name` VARCHAR(255) DEFAULT ''"];
foreach ($opp_cols as $col => $ddl) {
    $chk = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_training_opportunities` LIKE '$col'");
    if ($chk && mysqli_num_rows($chk) == 0) {
        mysqli_query($conn, "ALTER TABLE `udemy_training_opportunities` $ddl");
    }
}

// ─── Automated Actions Engine ──────────────────────────────────────────────────
// This engine runs automatically on page load to eliminate manual admin labor,
// responding automatically to user actions (student, corporate, trainer, faculty).

//trainer verify or pending or reject

if(isset($_POST['action']) && $_POST['action']=="change_trainer_status"){

    $trainer_id = (int)$_POST['trainer_id'];
    $status = (int)$_POST['status'];

    mysqli_query($conn,"
        UPDATE udemy_trainer_profiles
        SET is_verified='$status'
        WHERE id='$trainer_id'
    ");

    header("Location: udemy_admin.php#trainers");
    exit();
}

// 1. Auto-approve pending Trainers & Faculty profiles
$pending_t_q = mysqli_query($conn, "SELECT tp.id, tp.user_id, u.name FROM udemy_trainer_profiles tp JOIN udemy_users u ON u.id=tp.user_id WHERE tp.is_verified=0");
if ($pending_t_q && mysqli_num_rows($pending_t_q) > 0) {
    while ($t = mysqli_fetch_assoc($pending_t_q)) {
        $tp_id = intval($t['id']);
        $u_id = intval($t['user_id']);
        $name = mysqli_real_escape_string($conn, $t['name']);
        
        mysqli_query($conn, "UPDATE udemy_trainer_profiles SET is_verified=1 WHERE id=$tp_id");
        mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
            VALUES ('trainer_auto_approve', 'udemy_trainer_profiles', $tp_id, 'Auto-verified faculty/trainer profile for $name (User ID: $u_id)')");
    }
}

// 2. Auto-approve pending Course submissions
$pending_c_q = mysqli_query($conn, "SELECT c.id, c.title, c.instructor_id, u.name AS instructor_name FROM udemy_courses c JOIN udemy_users u ON u.id=c.instructor_id WHERE c.status='pending'");
if ($pending_c_q && mysqli_num_rows($pending_c_q) > 0) {
    while ($c = mysqli_fetch_assoc($pending_c_q)) {
        $c_id = intval($c['id']);
        $title = mysqli_real_escape_string($conn, $c['title']);
        $ins_name = mysqli_real_escape_string($conn, $c['instructor_name']);
        
        mysqli_query($conn, "UPDATE udemy_courses SET status='approved' WHERE id=$c_id");
        mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
            VALUES ('course_auto_approve', 'udemy_courses', $c_id, 'Auto-approved course \"$title\" submitted by $ins_name')");
    }
}

// 3. Auto-assign Trainer to Corporate Online Classes (if pending/unassigned)
$unassigned_classes_q = mysqli_query($conn, "SELECT oc.id, oc.title, oc.skills_required, oc.user_id FROM udemy_corp_online_classes oc WHERE oc.assigned_trainer_id IS NULL AND oc.class_status='pending'");
if ($unassigned_classes_q && mysqli_num_rows($unassigned_classes_q) > 0) {
    while ($cls = mysqli_fetch_assoc($unassigned_classes_q)) {
        $cls_id = intval($cls['id']);
        $cls_title = mysqli_real_escape_string($conn, $cls['title']);
        $skills = $cls['skills_required'];
        
        // Find best matching verified trainer
        $skills_arr = array_map('trim', explode(',', $skills));
        $like_parts = [];
        foreach ($skills_arr as $sk) {
            if (empty(trim($sk))) continue;
            $sk = mysqli_real_escape_string($conn, trim($sk));
            $like_parts[] = "tp.skills LIKE '%$sk%'";
        }
        
        $trainer_match_q = null;
        if (!empty($like_parts)) {
            $skill_match = implode(' OR ', $like_parts);
            $trainer_match_q = mysqli_query($conn, "SELECT tp.user_id, u.name,
                (SELECT COALESCE(AVG(rating), 5.0) FROM udemy_trainer_feedback WHERE trainer_id=tp.user_id) AS avg_rating,
                (" . implode('+', array_map(fn($sk) => "(tp.skills LIKE '%" . mysqli_real_escape_string($conn, trim($sk)) . "%')", $skills_arr)) . ") AS skill_score
                FROM udemy_trainer_profiles tp
                JOIN udemy_users u ON u.id=tp.user_id
                WHERE tp.is_verified=1 AND ($skill_match)
                ORDER BY skill_score DESC, avg_rating DESC
                LIMIT 1");
        }
            
        if ($trainer_match_q && mysqli_num_rows($trainer_match_q) > 0) {
            $best_trainer = mysqli_fetch_assoc($trainer_match_q);
            $trainer_id = intval($best_trainer['user_id']);
            $trainer_name = mysqli_real_escape_string($conn, $best_trainer['name']);
            
            mysqli_query($conn, "UPDATE udemy_corp_online_classes SET assigned_trainer_id=$trainer_id, trainer_assigned_at=NOW(), class_status='trainer_assigned' WHERE id=$cls_id");
            mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
                VALUES ('class_auto_assign', 'udemy_corp_online_classes', $cls_id, 'Auto-assigned trainer $trainer_name (ID: $trainer_id) to class \"$cls_title\" based on skills match')");
        } else {
            // Fallback: assign any verified trainer if no skill match but user requested online class
            $fallback_q = mysqli_query($conn, "SELECT tp.user_id, u.name FROM udemy_trainer_profiles tp JOIN udemy_users u ON u.id=tp.user_id WHERE tp.is_verified=1 LIMIT 1");
            if ($fallback_q && mysqli_num_rows($fallback_q) > 0) {
                $f_trainer = mysqli_fetch_assoc($fallback_q);
                $trainer_id = intval($f_trainer['user_id']);
                $trainer_name = mysqli_real_escape_string($conn, $f_trainer['name']);
                mysqli_query($conn, "UPDATE udemy_corp_online_classes SET assigned_trainer_id=$trainer_id, trainer_assigned_at=NOW(), class_status='trainer_assigned' WHERE id=$cls_id");
                mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
                    VALUES ('class_auto_assign_fallback', 'udemy_corp_online_classes', $cls_id, 'Auto-assigned fallback trainer $trainer_name (ID: $trainer_id) to class \"$cls_title\"')");
            }
        }
    }
}

// 4. Auto-assign Trainer to Corporate Training Opportunities (from landing page requests)
$unassigned_opps_q = mysqli_query($conn, "SELECT o.id, o.title, o.tags, o.company_name FROM udemy_training_opportunities o WHERE o.assigned_trainer_id IS NULL AND o.status='matching'");
if ($unassigned_opps_q && mysqli_num_rows($unassigned_opps_q) > 0) {
    while ($opp = mysqli_fetch_assoc($unassigned_opps_q)) {
        $opp_id = intval($opp['id']);
        $opp_title = mysqli_real_escape_string($conn, $opp['title']);
        $tags = $opp['tags'];
        $company_name = mysqli_real_escape_string($conn, $opp['company_name']);
        
        // Find best matching verified trainer
        $tags_arr = array_map('trim', explode(',', $tags));
        $like_parts = [];
        foreach ($tags_arr as $tg) {
            if (empty(trim($tg))) continue;
            $tg = mysqli_real_escape_string($conn, trim($tg));
            $like_parts[] = "tp.skills LIKE '%$tg%'";
        }
        
        $trainer_match_q = null;
        if (!empty($like_parts)) {
            $tag_match = implode(' OR ', $like_parts);
            $trainer_match_q = mysqli_query($conn, "SELECT tp.user_id, u.name FROM udemy_trainer_profiles tp JOIN udemy_users u ON u.id=tp.user_id WHERE tp.is_verified=1 AND ($tag_match) LIMIT 1");
        }
        
        if ($trainer_match_q && mysqli_num_rows($trainer_match_q) > 0) {
            $best_trainer = mysqli_fetch_assoc($trainer_match_q);
            $trainer_id = intval($best_trainer['user_id']);
            $trainer_name = mysqli_real_escape_string($conn, $best_trainer['name']);
        } else {
            // Fallback
            $fallback_q = mysqli_query($conn, "SELECT tp.user_id, u.name FROM udemy_trainer_profiles tp JOIN udemy_users u ON u.id=tp.user_id WHERE tp.is_verified=1 LIMIT 1");
            if ($fallback_q && mysqli_num_rows($fallback_q) > 0) {
                $f_trainer = mysqli_fetch_assoc($fallback_q);
                $trainer_id = intval($f_trainer['user_id']);
                $trainer_name = mysqli_real_escape_string($conn, $f_trainer['name']);
            } else {
                $trainer_id = 0;
            }
        }
        
        if ($trainer_id > 0) {
            mysqli_query($conn, "UPDATE udemy_training_opportunities SET assigned_trainer_id=$trainer_id, status='assigned' WHERE id=$opp_id");
            
            // Auto schedule a trainer session
            mysqli_query($conn, "INSERT INTO udemy_training_sessions (opportunity_id, trainer_id, title, session_date, session_time, duration, mode, venue, meeting_link)
                VALUES ($opp_id, $trainer_id, 'Corporate Training: $opp_title', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '10:00:00', '2 Hours', 'Online', 'Zoom Video Call', 'https://zoom.us/j/mock-opp-$opp_id')");
            
            mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
                VALUES ('opp_auto_assign', 'udemy_training_opportunities', $opp_id, 'Auto-assigned trainer $trainer_name (ID: $trainer_id) to training program \"$opp_title\" for $company_name')");
        }
    }
}

// 5. Auto-generate Zoom Details for Paid online classes
$paid_no_zoom_q = mysqli_query($conn, "SELECT oc.id, oc.title, oc.user_id FROM udemy_corp_online_classes oc WHERE oc.payment_status='paid' AND oc.zoom_meeting_id=''");
if ($paid_no_zoom_q && mysqli_num_rows($paid_no_zoom_q) > 0) {
    while ($cls = mysqli_fetch_assoc($paid_no_zoom_q)) {
        $cls_id = intval($cls['id']);
        $cls_title = mysqli_real_escape_string($conn, $cls['title']);
        
        $zoom_id   = rand(100,999) . '-' . rand(1000,9999) . '-' . rand(1000,9999);
        $zoom_pass = strtoupper(substr(md5(rand()), 0, 6));
        $zoom_link = "https://zoom.us/j/" . str_replace('-', '', $zoom_id) . "?pwd=" . $zoom_pass;
        
        mysqli_query($conn, "UPDATE udemy_corp_online_classes SET zoom_meeting_id='$zoom_id', zoom_passcode='$zoom_pass', zoom_link='$zoom_link', class_status='scheduled' WHERE id=$cls_id");
        
        mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
            VALUES ('zoom_auto_generate', 'udemy_corp_online_classes', $cls_id, 'Auto-generated Zoom Meeting ID $zoom_id and passcode for paid class \"$cls_title\"')");
    }
}

// 6. Auto-grade Student Submissions and issue Certificates
$pending_subs_q = mysqli_query($conn, "SELECT s.id, s.assessment_id, s.student_name, s.score, a.title AS assessment_title, a.passing_score 
    FROM udemy_student_submissions s 
    JOIN udemy_assessments a ON s.assessment_id = a.id 
    WHERE s.status='pending' OR s.is_certified=0");
if ($pending_subs_q && mysqli_num_rows($pending_subs_q) > 0) {
    while ($sub = mysqli_fetch_assoc($pending_subs_q)) {
        $sub_id = intval($sub['id']);
        $score = intval($sub['score']);
        $passing = intval($sub['passing_score']);
        $std_name = mysqli_real_escape_string($conn, $sub['student_name']);
        $a_title = mysqli_real_escape_string($conn, $sub['assessment_title']);
        
        if ($score >= $passing) {
            // Find student user id
            $u_q = mysqli_query($conn, "SELECT id FROM udemy_users WHERE name='$std_name' LIMIT 1");
            $u_id = 0;
            if ($u_q && mysqli_num_rows($u_q) > 0) {
                $u_id = intval(mysqli_fetch_assoc($u_q)['id']);
            }
            
            if ($u_id > 0) {
                // Update submission status to approved and certified
                mysqli_query($conn, "UPDATE udemy_student_submissions SET status='approved', is_certified=1 WHERE id=$sub_id");
                
                // Determine grade
                $grade = 'Pass';
                if ($score >= 90) $grade = 'Excellent';
                elseif ($score >= 80) $grade = 'Distinction';
                elseif ($score >= 70) $grade = 'Merit';
                
                // Issue certificate
                mysqli_query($conn, "INSERT INTO udemy_certificates (user_id, course_name, grade, issued_at) VALUES ($u_id, '$a_title', '$grade', NOW())");
                mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
                    VALUES ('certificate_auto_issue', 'udemy_certificates', mysqli_insert_id($conn), 'Auto-issued $grade certificate to student $std_name (User ID: $u_id) for passing assessment \"$a_title\"')");
            } else {
                mysqli_query($conn, "UPDATE udemy_student_submissions SET status='approved', is_certified=1 WHERE id=$sub_id");
                mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
                    VALUES ('submission_graded', 'udemy_student_submissions', $sub_id, 'Graded submission for $std_name - score $score (Passed, but user profile not found for certificate)')");
            }
        } else {
            // Failed
            mysqli_query($conn, "UPDATE udemy_student_submissions SET status='rejected' WHERE id=$sub_id");
            mysqli_query($conn, "INSERT INTO udemy_auto_actions_log (action_type, target_table, target_id, description) 
                VALUES ('submission_graded_failed', 'udemy_student_submissions', $sub_id, 'Graded submission for $std_name - score $score (Failed, passing is $passing)')");
        }
    }
}

// Fetch Auto logs
$auto_logs_q = mysqli_query($conn, "SELECT * FROM udemy_auto_actions_log ORDER BY created_at DESC LIMIT 50");
$all_auto_logs = [];
if ($auto_logs_q) {
    while ($r = mysqli_fetch_assoc($auto_logs_q)) {
        $all_auto_logs[] = $r;
    }
}

// ─── Fetch Data ───────────────────────────────────────────────────────────────
$total_users      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_users"))['c'] ?? 0;
$total_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_users WHERE role='student'"))['c'] ?? 0;
$total_trainers   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_trainer_profiles WHERE is_verified=1"))['c'] ?? 0;
$pending_trainers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_trainer_profiles WHERE is_verified=0"))['c'] ?? 0;
$total_corporates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_training_opportunities"))['c'] ?? 0;
$total_courses    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_courses"))['c'] ?? 0;
$pending_courses  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_courses WHERE status='pending'"))['c'] ?? 0;
$total_sessions   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_training_sessions"))['c'] ?? 0;
$total_certs      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_certificates"))['c'] ?? 0;
$total_notifs     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_notifications"))['c'] ?? 0;

$q = mysqli_query($conn, "SELECT tp.*, u.name, u.email FROM udemy_trainer_profiles tp LEFT JOIN udemy_users u ON u.id=tp.user_id ORDER BY tp.created_at DESC");
$all_trainers = [];
while ($r = mysqli_fetch_assoc($q)) $all_trainers[] = $r;

$q = mysqli_query($conn, "SELECT u.id AS user_id,
    u.name,
    u.email,
    u.created_at,
    u.status,

    t.id AS training_id,
    t.skills_required,
    t.mode,
    t.assigned_trainer_id

FROM udemy_users u

LEFT JOIN udemy_student_training t
ON u.id = t.user_id

WHERE u.role='student'

ORDER BY u.id DESC
");

$all_students = [];

while($r = mysqli_fetch_assoc($q)){
    $all_students[] = $r;
}

$q = mysqli_query($conn, "
SELECT
    c.user_id,
    c.email,
    c.company_name,
    c.industry,
    c.company_size,
    c.contact_person,
    c.phone,
    c.website,
    c.address,

    u.id AS class_id,
    u.title,
    u.duration_hours,
    u.assigned_trainer_id,
    u.amount,
    u.preferred_date,
    u.class_status

FROM udemy_corp_online_classes u
INNER JOIN udemy_corporate_profiles c
ON u.user_id = c.user_id

ORDER BY u.id DESC
");

$all_corp = [];

while($r = mysqli_fetch_assoc($q)){
    $all_corp[] = $r;
}
$q = mysqli_query($conn, "
SELECT
    c.id,
    c.title,
    c.subtitle,
    c.description,
    v.video_file,
    v.section_name,
    v.lesson_title,
    c.level,
    c.price,
    c.rating,
    v.duration,
    v.sort_order,
    c.created_at,
    c.status,
    u.name AS instructor_name,
    cat.name AS category_name

FROM udemy_courses c

LEFT JOIN udemy_course_videos v
    ON c.id = v.course_id

LEFT JOIN udemy_users u
    ON c.instructor_id = u.id

LEFT JOIN udemy_categories cat
    ON c.category_id = cat.id

ORDER BY c.created_at DESC;
");

$all_courses = [];

while($r = mysqli_fetch_assoc($q)){
    $all_courses[] = $r;
}

$q = mysqli_query($conn, "SELECT ts.*, u.name as trainer_name FROM udemy_training_sessions ts LEFT JOIN udemy_users u ON u.id=ts.trainer_id ORDER BY ts.session_date DESC");
$all_sessions = [];
while ($r = mysqli_fetch_assoc($q)) $all_sessions[] = $r;

$q = mysqli_query($conn, "SELECT cert.*, u.name, u.email FROM udemy_certificates cert LEFT JOIN udemy_users u ON u.id=cert.user_id ORDER BY cert.issued_at DESC");
$all_certs = [];
while ($r = mysqli_fetch_assoc($q)) $all_certs[] = $r;

$q = mysqli_query($conn, "SELECT * FROM udemy_notifications ORDER BY created_at DESC LIMIT 50");
$all_notifs = [];
while ($r = mysqli_fetch_assoc($q)) $all_notifs[] = $r;

$q = mysqli_query($conn, "SELECT tp.id, u.name FROM udemy_trainer_profiles tp JOIN udemy_users u ON u.id=tp.user_id WHERE tp.is_verified=1");
$verified_trainers = [];
while ($r = mysqli_fetch_assoc($q)) $verified_trainers[] = $r;

$q = mysqli_query($conn, "SELECT id, name, email FROM udemy_users ORDER BY name");
$all_users = [];
while ($r = mysqli_fetch_assoc($q)) $all_users[] = $r;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Admin Command Center – EduConnect</title>
<meta name="description" content="Central admin dashboard for managing trainers, students, courses, certificates and notifications."/>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0d0f14;--surface:#151820;--card:#1c2030;--border:#252a3a;
  --accent:#6c63ff;--text:#e8eaf0;--muted:#8892a4;--white:#fff;
  --radius:14px;--radius-sm:8px;--shadow:0 4px 24px rgba(0,0,0,.45);
  --grad-purple:linear-gradient(135deg,#6c63ff,#a855f7);
}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}

/* NAVBAR */
.admin-nav{position:fixed;top:0;left:0;right:0;z-index:1000;background:rgba(13,15,20,.95);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;height:64px}
.nav-brand{display:flex;align-items:center;gap:12px;text-decoration:none}
.nav-logo{width:38px;height:38px;border-radius:10px;background:var(--grad-purple);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff}
.nav-brand-text span{font-size:1rem;font-weight:700;color:var(--white);display:block}
.nav-brand-text small{font-size:.65rem;color:var(--accent);font-weight:600;letter-spacing:1px;text-transform:uppercase}
.nav-links{display:flex;gap:6px}
.nav-links a{color:var(--muted);text-decoration:none;font-size:.82rem;padding:7px 14px;border-radius:var(--radius-sm);transition:all .2s;font-weight:500}
.nav-links a:hover,.nav-links a.active{background:rgba(108,99,255,.15);color:var(--accent)}
.nav-right{display:flex;align-items:center;gap:14px}
.admin-chip{background:var(--card);border:1px solid var(--border);padding:6px 14px;border-radius:30px;font-size:.78rem;color:var(--muted);display:flex;align-items:center;gap:8px}
.dot-live{width:8px;height:8px;border-radius:50%;background:#43e97b;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
.btn-logout{background:rgba(255,107,107,.12);border:1px solid rgba(255,107,107,.25);color:#ff6b6b;padding:6px 16px;border-radius:30px;font-size:.8rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .2s}
.btn-logout:hover{background:rgba(255,107,107,.3)}

/* LAYOUT */
.page-wrap{margin-top:64px;display:flex;min-height:calc(100vh - 64px)}

/* SIDEBAR */
.sidebar{width:230px;flex-shrink:0;background:var(--surface);border-right:1px solid var(--border);padding:20px 0;position:sticky;top:64px;height:calc(100vh - 64px);overflow-y:auto}
.sb-label{font-size:.62rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);padding:10px 18px 4px}
.sb-item{display:flex;align-items:center;gap:11px;padding:10px 18px;cursor:pointer;font-size:.84rem;font-weight:500;color:var(--muted);border-left:3px solid transparent;transition:all .2s;text-decoration:none}
.sb-item:hover{color:var(--text);background:rgba(108,99,255,.07);border-left-color:rgba(108,99,255,.35)}
.sb-item.active{color:var(--accent);background:rgba(108,99,255,.12);border-left-color:var(--accent)}
.sb-item i{width:17px;text-align:center}
.sb-badge{margin-left:auto;background:#ff6b6b;color:#fff;font-size:.62rem;padding:2px 7px;border-radius:30px;font-weight:700}

/* MAIN */
.main{flex:1;padding:30px;overflow-x:hidden}

/* FLASH */
.flash{padding:13px 18px;border-radius:var(--radius-sm);margin-bottom:22px;font-size:.87rem;font-weight:500;display:flex;align-items:center;gap:9px;animation:fadeIn .3s ease}
@keyframes fadeIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.flash.success{background:rgba(67,233,123,.1);border:1px solid rgba(67,233,123,.3);color:#43e97b}
.flash.warning{background:rgba(247,151,30,.1);border:1px solid rgba(247,151,30,.3);color:#f7971e}

/* TABS */
.tab-panel{display:none}
.tab-panel.active{display:block}

/* PAGE TITLE */
.ptitle{margin-bottom:26px}
.ptitle h1{font-size:1.5rem;font-weight:800;color:var(--white);margin-bottom:3px}
.ptitle p{font-size:.86rem;color:var(--muted)}

/* STAT CARDS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;margin-bottom:28px}
.scard{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s;cursor:default}
.scard:hover{transform:translateY(-3px);box-shadow:var(--shadow)}
.scard .glow{position:absolute;top:-40px;right:-40px;width:90px;height:90px;border-radius:50%;opacity:.12;filter:blur(28px)}
.scard .sicon{font-size:1.4rem;margin-bottom:8px}
.scard .slabel{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--muted);margin-bottom:6px}
.scard .sval{font-size:2rem;font-weight:800;color:var(--white);line-height:1;margin-bottom:5px}
.scard .ssub{font-size:.73rem;color:var(--muted)}

/* DATA CARDS & TABLES */
.dc{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:22px}
.dc-head{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.dc-head h3{font-size:.98rem;font-weight:700;color:var(--white)}
.dc-head p{font-size:.76rem;color:var(--muted);margin-top:2px}
.tw{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead tr{background:rgba(108,99,255,.06)}
th{padding:11px 14px;text-align:left;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--muted);white-space:nowrap}
td{padding:12px 14px;font-size:.82rem;color:var(--text);border-top:1px solid var(--border);vertical-align:middle}
tr:hover td{background:rgba(108,99,255,.03)}

/* BADGES */
.bx{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:30px;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px}
.bx-g{background:rgba(67,233,123,.14);color:#43e97b}
.bx-r{background:rgba(255,107,107,.14);color:#ff6b6b}
.bx-o{background:rgba(247,151,30,.14);color:#f7971e}
.bx-b{background:rgba(0,198,255,.14);color:#00c6ff}
.bx-p{background:rgba(108,99,255,.14);color:#6c63ff}
.bx-gy{background:rgba(136,146,164,.12);color:var(--muted)}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border:none;border-radius:var(--radius-sm);font-size:.77rem;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;line-height:1.3;font-family:inherit}
.btn-primary{background:var(--grad-purple);color:#fff}
.btn-primary:hover{opacity:.85}
.btn-success{background:rgba(67,233,123,.14);color:#43e97b;border:1px solid rgba(67,233,123,.28)}
.btn-success:hover{background:rgba(67,233,123,.28)}
.btn-danger{background:rgba(255,107,107,.1);color:#ff6b6b;border:1px solid rgba(255,107,107,.22)}
.btn-danger:hover{background:rgba(255,107,107,.22)}
.btn-info{background:rgba(0,198,255,.1);color:#00c6ff;border:1px solid rgba(0,198,255,.22)}
.btn-info:hover{background:rgba(0,198,255,.22)}
.btn-sm{padding:5px 10px;font-size:.71rem}

/* FORMS */
.fgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:14px;margin-top:14px}
.fg{display:flex;flex-direction:column;gap:5px}
.fg label{font-size:.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.4px}
.fg input,.fg select,.fg textarea{background:var(--surface);border:1px solid var(--border);color:var(--text);border-radius:var(--radius-sm);padding:9px 13px;font-size:.84rem;font-family:inherit;transition:border .2s}
.fg input:focus,.fg select:focus,.fg textarea:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(108,99,255,.14)}
.fg textarea{resize:vertical;min-height:90px}
.ffoot{margin-top:18px;display:flex;gap:10px;justify-content:flex-end}

/* BAR */
.bar-row{display:flex;align-items:center;gap:11px;margin-bottom:11px}
.bar-lbl{width:130px;font-size:.78rem;color:var(--muted)}
.bar-track{flex:1;height:7px;background:var(--border);border-radius:30px;overflow:hidden}
.bar-fill{height:100%;border-radius:30px;transition:width 1s ease}
.bar-v{font-size:.76rem;font-weight:700;color:var(--text);width:36px;text-align:right}

/* GRID ANALYTICS */
.ag{display:grid;grid-template-columns:2fr 1fr;gap:20px}
@media(max-width:880px){.ag{grid-template-columns:1fr}}

/* TIMELINE */
.tl-item{display:flex;gap:14px;margin-bottom:16px}
.tl-dot{width:12px;height:12px;border-radius:50%;flex-shrink:0;margin-top:4px}
.tl-head{font-size:.84rem;font-weight:600;color:var(--white);margin-bottom:2px}
.tl-sub{font-size:.74rem;color:var(--muted)}
.tl-sub a{color:var(--accent)}

/* NOTIF */
.ni{display:flex;gap:12px;padding:13px 0;border-bottom:1px solid var(--border)}
.ni:last-child{border-bottom:none}
.ni-ico{width:34px;height:34px;border-radius:50%;background:rgba(108,99,255,.14);display:flex;align-items:center;justify-content:center;font-size:.88rem;color:var(--accent);flex-shrink:0}
.ni-t{font-size:.86rem;font-weight:600;color:var(--white);margin-bottom:2px}
.ni-m{font-size:.73rem;color:var(--muted)}

/* MODE PILLS */
.mp{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:30px;font-size:.7rem;font-weight:600}
.mp-on{background:rgba(67,233,123,.1);color:#43e97b}
.mp-ph{background:rgba(0,198,255,.1);color:#00c6ff}
.mp-od{background:rgba(247,151,30,.1);color:#f7971e}

/*STATUS HEADER */
.status-select{
    width:120px;
    padding:6px 10px;
    border-radius:8px;
    background:#1f2937;
    color:#fff;
    border:1px solid #444;
    cursor:pointer;
}

.status-select:hover{
    border-color:#6366f1;
}

.status-select:focus{
    outline:none;
}

.btn-add-trainer{
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 22px;
    background: linear-gradient(135deg,#4f46e5,#7c3aed);
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(79,70,229,0.25);
    transition: all .35s ease;
    position: relative;
    overflow: hidden;
}

.btn-add-trainer i{
    font-size: 18px;
    transition: transform .35s ease;
}

.btn-add-trainer::before{
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.18);
    transform: skewX(-25deg);
    transition: .5s;
}

.btn-add-trainer:hover::before{
    left: 120%;
}

.btn-add-trainer:hover{
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(79,70,229,0.35);
    background: linear-gradient(135deg,#4338ca,#6d28d9);
}

.btn-add-trainer:hover i{
    transform: rotate(-10deg) scale(1.15);
}

.btn-add-trainer:active{
    transform: scale(.96);
}
/*edit & delete trainer */

.glass{
    width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.15);
    color:white;
    text-decoration:none;
    transition:.3s;
}

.glass:hover{
    transform:scale(1.1);
}

.edit:hover{
    background:#2563eb;
}

.delete:hover{
    background:#dc2626;
}
/*edit delete student*/
.action-icon{
    width:38px;
    height:38px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    transition:.3s;
    color:#fff;
    font-size:15px;
}

.action-icon.edit{
    background:#2563eb;
}

.action-icon.edit:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

.action-icon.delete{
    background:#dc2626;
}

.action-icon.delete:hover{
    background:#b91c1c;
    transform:translateY(-2px);
}

/* SEARCH */
.srch{position:relative}
.srch input{background:var(--surface);border:1px solid var(--border);color:var(--text);padding:7px 12px 7px 34px;border-radius:30px;font-size:.8rem;font-family:inherit;min-width:200px}
.srch input:focus{outline:none;border-color:var(--accent)}
.srch i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.82rem}

@media(max-width:760px){.sidebar{display:none}.main{padding:18px}.stats-grid{grid-template-columns:repeat(2,1fr)}}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="admin-nav">
  <a href="udemy_admin.php" class="nav-brand">
    <div class="nav-logo"><i class="fas fa-shield-halved"></i></div>
    <div class="nav-brand-text"><span>Skill Verse</span><small>Admin Center</small></div>
  </a>
  <div class="nav-links">
    <a href="udemy.php">Platform</a>
    <a href="udemy_admin.php" class="active">Admin Panel</a>
  </div>
  <div class="nav-right">
    <div class="admin-chip"><span class="dot-live"></span><?=htmlspecialchars($admin_name)?> &nbsp;<span class="bx bx-p" style="font-size:.62rem">Admin</span></div>
    <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<div class="page-wrap">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sb-label">Overview</div>
  <a class="sb-item active" onclick="switchTab('analytics')" href="#analytics"><i class="fas fa-chart-pie"></i> Analytics</a>

  <div class="sb-label">People</div>
  <a class="sb-item" onclick="switchTab('trainers')" href="#trainers"><i class="fas fa-chalkboard-teacher"></i> Trainers
    <?php if($pending_trainers>0): ?><span class="sb-badge"><?=$pending_trainers?></span><?php endif; ?>
  </a>
  <a class="sb-item" onclick="switchTab('students')" href="#students"><i class="fas fa-user-graduate"></i> Students</a>
  <a class="sb-item" onclick="switchTab('corporate')" href="#corporate"><i class="fas fa-building"></i> Corporate Clients</a>

  <div class="sb-label">Content</div>
  <a class="sb-item" onclick="switchTab('courses')" href="#courses"><i class="fas fa-book-open"></i> Courses
    <?php if($pending_courses>0): ?><span class="sb-badge"><?=$pending_courses?></span><?php endif; ?>
  </a>
  <a class="sb-item" onclick="switchTab('requests')" href="#requests"><i class="fas fa-hand-paper"></i> Training Requests</a>
  <a class="sb-item" onclick="switchTab('sessions')" href="#sessions"><i class="fas fa-satellite-dish"></i> Live Sessions</a>

  <div class="sb-label">Operations</div>
  <a class="sb-item" onclick="switchTab('reports')" href="#reports"><i class="fas fa-file-lines"></i> Reports</a>
  <a class="sb-item" onclick="switchTab('certificates')" href="#certificates"><i class="fas fa-certificate"></i> Certificates</a>
  <a class="sb-item" onclick="switchTab('notifications')" href="#notifications"><i class="fas fa-bell"></i> Notifications</a>
  <a class="sb-item" onclick="switchTab('automation')" href="#automation"><i class="fas fa-robot"></i> System Automation</a>
</aside>

<!-- MAIN -->
<main class="main">
<?php if($msg): ?>
<div class="flash <?=$msg_type?>"><i class="fas fa-<?=$msg_type==='success'?'check-circle':'exclamation-triangle'?>"></i> <?=htmlspecialchars($msg)?></div>
<?php endif; ?>

<!-- ═══ TAB 1: ANALYTICS ═══ -->
<div class="tab-panel active" id="tab-analytics">
  <div class="ptitle"><h1><i class="fas fa-chart-pie" style="color:var(--accent)"></i> Ecosystem Analytics</h1><p>Real-time platform overview.</p></div>

  <div class="stats-grid">
    <?php
    $cards = [
      ['Total Users','#6c63ff','fas fa-users',$total_users,'All roles'],
      ['Students','#43e97b','fas fa-user-graduate',$total_students,'Active learners'],
      ['Verified Trainers','#00c6ff','fas fa-chalkboard-teacher',$total_trainers,$pending_trainers.' pending'],
      ['Corporate Requests','#f7971e','fas fa-building',$total_corporates,'Opportunities'],
      ['Total Courses','#a855f7','fas fa-book-open',$total_courses,$pending_courses.' pending'],
      ['Sessions','#ff6b6b','fas fa-satellite-dish',$total_sessions,'All sessions'],
      ['Certificates','#43e97b','fas fa-certificate',$total_certs,'Issued'],
      ['Notifications','#00c6ff','fas fa-bell',$total_notifs,'Broadcast'],
    ];
    foreach($cards as [$lbl,$clr,$ico,$val,$sub]): ?>
    <div class="scard">
      <div class="glow" style="background:<?=$clr?>"></div>
      <div class="sicon" style="color:<?=$clr?>"><i class="<?=$ico?>"></i></div>
      <div class="slabel"><?=$lbl?></div>
      <div class="sval counter"><?=$val?></div>
      <div class="ssub"><?=$sub?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="ag">
    <div class="dc">
      <div class="dc-head"><div><h3>Platform Distribution</h3><p>User and content breakdown</p></div></div>
      <div style="padding:22px">
        <?php
        $max = max($total_users, 1);
        $bars = [
          ['Students',$total_students,'#6c63ff'],
          ['Verified Trainers',$total_trainers,'#43e97b'],
          ['Pending Trainers',$pending_trainers,'#f7971e'],
          ['Approved Courses',$total_courses-$pending_courses,'#00c6ff'],
          ['Pending Courses',$pending_courses,'#ff6b6b'],
          ['Certificates',$total_certs,'#a855f7'],
        ];
        foreach($bars as $b):
          $pct = $max > 0 ? round(($b[1]/$max)*100) : 0;
        ?>
        <div class="bar-row">
          <div class="bar-lbl"><?=$b[0]?></div>
          <div class="bar-track"><div class="bar-fill" style="width:<?=$pct?>%;background:<?=$b[2]?>"></div></div>
          <div class="bar-v"><?=$b[1]?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="dc">
      <div class="dc-head"><div><h3>Action Needed</h3><p>Items requiring attention</p></div></div>
      <div style="padding:18px">
        <?php if($pending_trainers>0): ?>
        <div class="tl-item"><div class="tl-dot" style="background:#f7971e"></div><div><div class="tl-head"><?=$pending_trainers?> Trainer(s) awaiting approval</div><div class="tl-sub"><a href="#trainers" onclick="switchTab('trainers')">Review →</a></div></div></div>
        <?php endif; ?>
        <?php if($pending_courses>0): ?>
        <div class="tl-item"><div class="tl-dot" style="background:#ff6b6b"></div><div><div class="tl-head"><?=$pending_courses?> Course(s) pending</div><div class="tl-sub"><a href="#courses" onclick="switchTab('courses')">Review →</a></div></div></div>
        <?php endif; ?>
        <?php
        $unassigned = count(array_filter($all_corp, fn($c)=>$c['status']==='matching'));
        if($unassigned>0): ?>
        <div class="tl-item"><div class="tl-dot" style="background:#00c6ff"></div><div><div class="tl-head"><?=$unassigned?> Unassigned request(s)</div><div class="tl-sub"><a href="#requests" onclick="switchTab('requests')">Assign →</a></div></div></div>
        <?php endif; ?>
        <?php if($pending_trainers===0 && $pending_courses===0 && $unassigned===0): ?>
        <div class="tl-item"><div class="tl-dot" style="background:#43e97b"></div><div><div class="tl-head">All clear! No pending actions.</div><div class="tl-sub">Platform running smoothly.</div></div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- ═══ TAB 2: TRAINERS ═══ -->
<div class="tab-panel" id="tab-trainers">
  <div class="ptitle"><h1><i class="fas fa-chalkboard-teacher" style="color:#43e97b"></i> Manage Trainers & College Staff</h1><p>Review, verify and manage trainer status.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>All Trainer Applications</h3><p><?=count($all_trainers)?> records</p></div>
        <div style="display:flex;gap:12px;align-items:center;">

        <a href="udemy_trainer_register.php" class="btn-add-trainer">
            <i class="fa-solid fa-user-plus"></i> Add Trainer
        </a>

        <div class="srch">
            <i class="fas fa-search"></i>
            <input type="text" id="tsearch"
                   placeholder="Search trainer..."
                   onkeyup="filterTable('tsearch','ttable')">
        </div>

    </div>
        </div>

    <div class="tw">
      <table id="ttable">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>College</th><th>Dept.</th><th>Exp.</th><th>Skills</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($all_trainers)): ?>
          <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:28px">No trainer applications yet.</td></tr>
        <?php else: foreach($all_trainers as $i=>$t):
          $sb = match((int)$t['is_verified']){0=>'<span class="bx bx-o"><i class="fas fa-clock"></i> Pending</span>',1=>'<span class="bx bx-g"><i class="fas fa-check"></i> Verified</span>',2=>'<span class="bx bx-r"><i class="fas fa-times"></i> Rejected</span>',default=>'<span class="bx bx-gy">Unknown</span>'};
        ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($t['name'])?></strong></td>
            <td style="font-size:.78rem"><?=htmlspecialchars($t['email'])?></td>
            <td><?=htmlspecialchars($t['college_name'])?></td>
            <td><?=htmlspecialchars($t['department'])?></td>
            <td><?=$t['experience_years']?> yrs</td>
            <td style="max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="<?=htmlspecialchars($t['skills'])?>"><?=htmlspecialchars(substr($t['skills'],0,40)).(strlen($t['skills'])>40?'â€¦':'')?></td>
          
          
            <td>

     <form method="POST">

    <input type="hidden" name="action" value="change_trainer_status">

    <input type="hidden" name="trainer_id" value="<?=$t['id']?>">

    <select name="status"
            onchange="this.form.submit()"
            class="status-select">

        <option value="0" <?=$t['is_verified']==0?'selected':'';?>>
            Pending
        </option>

        <option value="1" <?=$t['is_verified']==1?'selected':'';?>>
            Verified
        </option>

        <option value="2" <?=$t['is_verified']==2?'selected':'';?>>
            Rejected
        </option>

    </select>

    </form>

</td>
<td>
<div class="action-buttons">
<!-- Edit -->
        <a href="trainer_edit.php?id=<?=$t['id']?>"class="action-icon edit">
            <i class="fas fa-pen"></i>
        </a>

        <!-- Delete -->
        <a href="trainer_delete.php?id=<?=$t['id']?>"
           onclick="return confirm('Delete this student?')"
           class="action-icon delete">
            <i class="fas fa-trash"></i>
        </a>


</div>
</td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 3: STUDENTS ═══ -->
<div class="tab-panel" id="tab-students">
  <div class="ptitle"><h1><i class="fas fa-user-graduate" style="color:#6c63ff"></i> Manage Students</h1><p>View all registered students and manage accounts.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>All Students</h3><p><?=count($all_students)?> learners</p></div>
       <div style="display:flex;gap:12px;align-items:center;">

       <a href="udemy_add_student.php" class="btn-add-trainer">
            <i class="fa-solid fa-user-plus"></i> Add Student
        </a>
      <div class="srch"><i class="fas fa-search"></i><input type="text" id="ssearch" placeholder="Search student..." onkeyup="filterTable('ssearch','stable')"/></div>
    </div>
        </div>
    <div class="tw">
      <table id="stable">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Registered</th><th>Skill Required</th><th>Mode</th><th>Assigned_trainer_id</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($all_students)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:28px">No students yet.</td></tr>
        <?php else: foreach($all_students as $i=>$s):
          $st = $s['status']??'active';
          $sb = $st==='active'?'<span class="bx bx-g"><i class="fas fa-circle" style="font-size:.55rem"></i> Active</span>':'<span class="bx bx-r"><i class="fas fa-ban"></i> Suspended</span>';
        ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($s['name'])?></strong></td>
            <td><?=htmlspecialchars($s['email'])?></td>
            <td><?=date('M d, Y',strtotime($s['created_at']??'now'))?></td>
            <td><?=htmlspecialchars($s['skills_required'])?></td>
            <td><?=htmlspecialchars($s['mode'] ?? '-')?></td>

<td><?=htmlspecialchars($s['assigned_trainer_id'] ?? '-')?></td>

            <td><?=$sb?></td>
           <td>
    <div style="display:flex;align-items:center;gap:8px;">

       <!-- Suspend / Activate -->
        
<form method="POST" style="margin:0;">
    <input type="hidden" name="action" value="toggle_student">
    <input type="hidden" name="student_id" value="<?=$s['training_id']?>">
    <input type="hidden" name="cur_status" value="<?=$st?>">

    <button class="btn btn-sm <?=$st=='active'?'btn-danger':'btn-success'?>">
        <i class="fas fa-<?=$st=='active'?'ban':'check'?>"></i>
        <?=$st=='active'?'Suspend':'Activate'?>
    </button>
</form>

      
<!-- Edit -->
<a href="student_edit.php?id=<?=$s['training_id']?>" class="action-icon edit">
    <i class="fas fa-pen"></i>
</a>

<!-- Delete -->
<a href="student_delete.php?id=<?=$s['training_id']?>"
   onclick="return confirm('Delete this student?')"
   class="action-icon delete">
    <i class="fas fa-trash"></i>
</a>

</div>
</td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 4: CORPORATE ═══ -->
<div class="tab-panel" id="tab-corporate">
  <div class="ptitle"><h1><i class="fas fa-building" style="color:#f7971e"></i> Corporate Clients</h1><p>All incoming corporate training requests.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Training Opportunities</h3><p><?=count($all_corp)?> requests</p></div>
      <div style="display:flex;gap:12px;align-items:center;">
       <a href="add_corporate.php" class="btn-add-trainer">
            <i class="fa-solid fa-user-plus"></i> Add Corporate
        </a>
      <div class="srch"><i class="fas fa-search"></i><input type="text" id="csearch" placeholder="Search company..." onkeyup="filterTable('csearch','ctable')"/></div>
    </div>
        </div>
    <div class="tw">
      <table id="ctable">
        <thead><tr><th>#</th><th>Company</th><th>Email</th><th>Industry</th><th>Company size</th><th>HR name</th><th>Phone</th><th>Address</th><th>Website</th><th>Program</th><th>Duration</th><th>Trainer Id</th><th>Budget</th><th>Deadline</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if(empty($all_corp)): ?>
          <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:28px">No corporate requests yet.</td></tr>
        <?php else: foreach($all_corp as $i=>$c):
          $mc = match($c['mode']??'Online'){'Online'=>'bx-g','Physical'=>'bx-b',default=>'bx-o'};
          $sc = match($c['status']??'matching'){'assigned'=>'bx-g','completed'=>'bx-p',default=>'bx-o'};
        ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['company_name'])?></strong></td>
            <td><?=htmlspecialchars($c['email'])?></td>
            <td><?=htmlspecialchars($c['industry'])?></td>
            <td><?=htmlspecialchars($c['company_size'])?></td>
           <td><?=htmlspecialchars($c['contact_person'])?></td>
            <td><?=htmlspecialchars($c['phone'])?></td>
            <td><?=htmlspecialchars($c['address'])?></td>
            <td><?=htmlspecialchars($c['website'])?></td>
            <td><?=htmlspecialchars($c['title'])?></td>
            <td><?=htmlspecialchars($c['duration_hours'])?></td>
            <td><?=$c['assigned_trainer_id']?></td>
            <td><?=htmlspecialchars($c['amount'])?></td>
            <td><?=date('M d, Y',strtotime($c['preferred_date']))?></td>
            <td><span class="bx <?=$sc?>"><?=ucfirst($c['class_status'])?></span></td>
            <!-- Edit -->
             <td>
<a href="corporate_edit.php?id=<?=$c['user_id']?>" class="action-icon edit">
    <i class="fas fa-pen"></i>
</a>

<!-- Delete -->
<a href="corporate_delete.php?id=<?=$c['user_id']?>"
   onclick="return confirm('Delete this student?')"
   class="action-icon delete">
    <i class="fas fa-trash"></i>
</a>
        </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 5: COURSES ═══ -->
<div class="tab-panel" id="tab-courses">
  <div class="ptitle"><h1><i class="fas fa-book-open" style="color:#a855f7"></i> Course Approvals</h1><p>Review and approve instructor-submitted courses.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>All Courses</h3><p><?=count($all_courses)?> total · <?=$pending_courses?> pending</p></div>
      <div style="display:flex;gap:12px;align-items:center;">
       <a href="add_course.php" class="btn-add-trainer">
            <i class="fa-solid fa-user-plus"></i> Add Course
        </a>
      <div class="srch"><i class="fas fa-search"></i><input type="text" id="crsearch" placeholder="Search course..." onkeyup="filterTable('crsearch','crtable')"/></div>
    </div>
        </div>
    <div class="tw">
      <table id="crtable">
        <thead><tr><th>#</th><th>Title</th><th>Instructor</th><th>Video</th><th>Subtitile</th><th>Description</th><th>Section Name</th><th>Lesson Title</th><th>Level</th><th>Category</th><th>Price</th><th>Rating</th><th>Duration</th><th>Sort Order</th><th>Submitted</th><th>Status</th><th>Actions</th></tr></thead>
       <?php if(empty($all_courses)): ?>

<tr>
<td colspan="17" style="text-align:center;color:var(--muted);padding:28px">
No courses found. Courses appear when instructors submit them.
</td>
</tr>

<?php else: ?>

<?php foreach($all_courses as $i => $c){ ?>

<tr>

<td><?= $i+1 ?></td>

<td><?= htmlspecialchars($c['title']) ?></td>

<td><?= htmlspecialchars($c['instructor_name']) ?></td>

<td>
<video width="120" controls>
<source src="uploads/course/videos/<?= htmlspecialchars($c['video_file']) ?>" type="video/mp4">
Your browser does not support video.
</video>
</td>

<td><?= htmlspecialchars($c['subtitle']) ?></td>

<td><?= htmlspecialchars($c['description']) ?></td>

<td><?= htmlspecialchars($c['section_name']) ?></td>

<td><?= htmlspecialchars($c['lesson_title']) ?></td>

<td><?= htmlspecialchars($c['level']) ?></td>

<td><?= htmlspecialchars($c['category_name']) ?></td>

<td>₹<?= number_format($c['price'],2) ?></td>

<td><?= htmlspecialchars($c['rating']) ?></td>

<td><?= htmlspecialchars($c['duration']) ?></td>

<td><?= htmlspecialchars($c['sort_order']) ?></td>

<td><?= date("d M Y",strtotime($c['created_at'])) ?></td>

<td>
    <div style="display:flex;align-items:center;gap:8px;">

       <!-- Suspend / Activate -->
        
<form method="POST" style="margin:0;">
    <input type="hidden" name="action" value="course_status">
    <input type="hidden" name="course_id" value="<?=$c['id']?>">

    <select name="status" class="status-select" onchange="this.form.submit()">
        <option value="Pending" <?=$c['status']=='Pending'?'selected':''?>>Pending</option>
        <option value="Approved" <?=$c['status']=='Approved'?'selected':''?>>Approved</option>
        <option value="Rejected" <?=$c['status']=='Rejected'?'selected':''?>>Rejected</option>
    </select>
</form>
</td>
   <td>   
<!-- Edit -->
<a href="course_edit.php?id=<?=$c['id']?>" class="action-icon edit">
    <i class="fas fa-pen"></i>
</a>

<!-- Delete -->
<a href="course_delete.php?id=<?=$c['id']?>"
   onclick="return confirm('Delete this student?')"
   class="action-icon delete">
    <i class="fas fa-trash"></i>
</a>

</div>
</td>

</tr>

<?php } ?>

<?php endif; ?>

      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 6: TRAINING REQUESTS ═══ -->
<div class="tab-panel" id="tab-requests">
  <div class="ptitle"><h1><i class="fas fa-hand-paper" style="color:#00c6ff"></i> Training Requests</h1><p>View all requests and assign verified trainers.</p></div>
  <div class="dc">
    <div class="dc-head"><div><h3>All Requests</h3><p><?=count($all_corp)?> total</p></div></div>
    <div class="tw">
      <table><tbody>
        <thead><tr><th>#</th><th>Company</th><th>Program</th><th>Mode</th><th>Deadline</th><th>Status</th><th>Assign Trainer</th></tr></thead>
        <tbody>
        <?php if(empty($all_corp)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:28px">No requests.</td></tr>
        <?php else: foreach($all_corp as $i=>$c): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['company_name'])?></strong></td>
            <td><?=htmlspecialchars($c['title'])?></td>
            <td><?=htmlspecialchars($c['mode'])?></td>
            <td><?=date('M d, Y',strtotime($c['deadline']))?></td>
            <td><?php if($c['status']==='assigned'): ?><span class="bx bx-g">Assigned</span><?php elseif($c['status']==='completed'): ?><span class="bx bx-p">Completed</span><?php else: ?><span class="bx bx-o">Unassigned</span><?php endif; ?></td>
            <td>
              <?php if($c['status']==='matching'): ?>
              <form method="POST" style="display:flex;gap:6px;align-items:center">
                <input type="hidden" name="action" value="assign_request"/>
                <input type="hidden" name="opp_id" value="<?=$c['id']?>"/>
                <select name="assign_trainer" required style="background:var(--surface);border:1px solid var(--border);color:var(--text);padding:5px 9px;border-radius:6px;font-size:.77rem">
                  <option value="">-- Trainer --</option>
                  <?php foreach($verified_trainers as $vt): ?>
                  <option value="<?=$vt['id']?>"><?=htmlspecialchars($vt['name'])?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-primary btn-sm"><i class="fas fa-user-check"></i> Assign</button>
              </form>
              <?php else: echo '<span style="color:var(--muted)">—</span>'; endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 7: SESSIONS ═══ -->
<div class="tab-panel" id="tab-sessions">
  <div class="ptitle"><h1><i class="fas fa-satellite-dish" style="color:#ff6b6b"></i> Live Session Monitor</h1><p>Physical, Online and On-Demand training sessions.</p></div>
  <?php
  $oc=0;$pc=0;$dc=0;
  foreach($all_sessions as $s){
    $m=strtolower($s['session_mode']??'');
    if(str_contains($m,'online'))$oc++;
    elseif(str_contains($m,'physical'))$pc++;
    else $dc++;
  }
  ?>
  <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:22px">
    <div class="scard"><div class="glow" style="background:#43e97b"></div><div class="sicon" style="color:#43e97b"><i class="fas fa-wifi"></i></div><div class="slabel">Online</div><div class="sval"><?=$oc?></div></div>
    <div class="scard"><div class="glow" style="background:#00c6ff"></div><div class="sicon" style="color:#00c6ff"><i class="fas fa-school"></i></div><div class="slabel">Physical</div><div class="sval"><?=$pc?></div></div>
    <div class="scard"><div class="glow" style="background:#f7971e"></div><div class="sicon" style="color:#f7971e"><i class="fas fa-play-circle"></i></div><div class="slabel">On-Demand</div><div class="sval"><?=$dc?></div></div>
  </div>
  <div class="dc">
    <div class="dc-head"><div><h3>All Training Sessions</h3><p><?=count($all_sessions)?> sessions</p></div></div>
    <div class="tw">
      <table>
        <thead><tr><th>#</th><th>Trainer</th><th>Opp. ID</th><th>Date</th><th>Mode</th><th>Duration</th><th>Status</th></tr></thead>
        <tbody>
        <?php if(empty($all_sessions)): ?>
          <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:28px">No sessions logged yet.</td></tr>
        <?php else: foreach($all_sessions as $i=>$s):
          $m=strtolower($s['session_mode']??'online');
          if(str_contains($m,'online'))$pill='<span class="mp mp-on"><i class="fas fa-wifi"></i> Online</span>';
          elseif(str_contains($m,'physical'))$pill='<span class="mp mp-ph"><i class="fas fa-school"></i> Physical</span>';
          else $pill='<span class="mp mp-od"><i class="fas fa-play"></i> On-Demand</span>';
        ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($s['trainer_name']??'—')?></strong></td>
            <td>#<?=$s['opportunity_id']??'—'?></td>
            <td><?=date('M d, Y',strtotime($s['session_date']??'now'))?></td>
            <td><?=$pill?></td>
            <td><?=htmlspecialchars($s['duration']??'—')?></td>
            <td><span class="bx <?=($s['status']??'scheduled')==='completed'?'bx-g':'bx-b'?>"><?=ucfirst($s['status']??'scheduled')?></span></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 8: REPORTS ═══ -->
<div class="tab-panel" id="tab-reports">
  <div class="ptitle"><h1><i class="fas fa-file-lines" style="color:#6c63ff"></i> Reports & Auditing</h1><p>Platform performance and audit reports.</p></div>
  <div class="stats-grid">
    <div class="scard"><div class="glow" style="background:#6c63ff"></div><div class="sicon" style="color:#6c63ff"><i class="fas fa-users"></i></div><div class="slabel">Registrations</div><div class="sval"><?=$total_users?></div><div class="ssub">All time</div></div>
    <div class="scard"><div class="glow" style="background:#43e97b"></div><div class="sicon" style="color:#43e97b"><i class="fas fa-check-double"></i></div><div class="slabel">Completion Rate</div><div class="sval"><?=$total_sessions>0?round(($total_certs/max($total_sessions,1))*100).'%':'—'?></div><div class="ssub">Sessions→Certs</div></div>
    <div class="scard"><div class="glow" style="background:#f7971e"></div><div class="sicon" style="color:#f7971e"><i class="fas fa-hourglass-half"></i></div><div class="slabel">Pending Reviews</div><div class="sval"><?=$pending_trainers+$pending_courses?></div><div class="ssub">Trainer+Course</div></div>
    <div class="scard"><div class="glow" style="background:#a855f7"></div><div class="sicon" style="color:#a855f7"><i class="fas fa-handshake"></i></div><div class="slabel">Active Requests</div><div class="sval"><?=$unassigned??0?></div><div class="ssub">Unassigned</div></div>
  </div>
  <div class="dc">
    <div class="dc-head"><div><h3>Platform Summary Report</h3><p>Auto-generated audit log</p></div><button class="btn btn-info btn-sm" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
    <div style="padding:20px">
      <table>
        <thead><tr><th>Metric</th><th>Value</th><th>Health</th></tr></thead>
        <tbody>
        <?php
        $rows=[['Total Registered Users',$total_users],['Active Students',$total_students],['Verified Trainers',$total_trainers],['Pending Trainer Approvals',$pending_trainers],['Total Courses',$total_courses],['Courses Pending',$pending_courses],['Training Sessions',$total_sessions],['Certificates Issued',$total_certs],['Corporate Requests',$total_corporates],['Broadcast Notifications',$total_notifs]];
        foreach($rows as [$l,$v]):
        ?>
          <tr>
            <td><?=$l?></td>
            <td><strong><?=$v?></strong></td>
            <td><?=$v>0?'<span class="bx bx-g"><i class="fas fa-check"></i> Active</span>':'<span class="bx bx-gy">None</span>'?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 9: CERTIFICATES ═══ -->
<div class="tab-panel" id="tab-certificates">
  <div class="ptitle"><h1><i class="fas fa-certificate" style="color:#43e97b"></i> Certificate Management</h1><p>Issue and manage training completion certificates.</p></div>
  <div class="dc" style="margin-bottom:20px">
    <div class="dc-head"><div><h3>Issue New Certificate</h3><p>Award a certificate to a learner.</p></div></div>
    <div style="padding:22px">
      <form method="POST">
        <input type="hidden" name="action" value="issue_cert"/>
        <div class="fgrid">
          <div class="fg"><label>Learner</label>
            <select name="cert_user_id" required>
              <option value="">-- Select User --</option>
              <?php foreach($all_users as $u): ?>
              <option value="<?=$u['id']?>"><?=htmlspecialchars($u['name'])?> (<?=htmlspecialchars($u['email'])?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="fg"><label>Course / Program</label><input type="text" name="cert_course" required placeholder="e.g., Advanced Python Development"/></div>
          <div class="fg"><label>Grade</label>
            <select name="cert_grade"><option>Pass</option><option>Merit</option><option>Distinction</option><option>Excellent</option></select>
          </div>
        </div>
        <div class="ffoot"><button type="submit" class="btn btn-primary"><i class="fas fa-certificate"></i> Issue Certificate</button></div>
      </form>
    </div>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Issued Certificates</h3><p><?=$total_certs?> total</p></div>
      <div class="srch"><i class="fas fa-search"></i><input type="text" id="certsrch" placeholder="Search..." onkeyup="filterTable('certsrch','certtable')"/></div>
    </div>
    <div class="tw">
      <table id="certtable">
        <thead><tr><th>#</th><th>Recipient</th><th>Email</th><th>Course/Program</th><th>Grade</th><th>Issued On</th></tr></thead>
        <tbody>
        <?php if(empty($all_certs)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:28px">No certificates issued yet.</td></tr>
        <?php else: foreach($all_certs as $i=>$c):
          $gc = match($c['grade']){'Distinction','Excellent'=>'bx-g','Merit'=>'bx-b',default=>'bx-gy'};
        ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['name']??'—')?></strong></td>
            <td><?=htmlspecialchars($c['email']??'—')?></td>
            <td><?=htmlspecialchars($c['course_name'])?></td>
            <td><span class="bx <?=$gc?>"><?=htmlspecialchars($c['grade'])?></span></td>
            <td><?=date('M d, Y H:i',strtotime($c['issued_at']))?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB 10: NOTIFICATIONS ═══ -->
<div class="tab-panel" id="tab-notifications">
  <div class="ptitle"><h1><i class="fas fa-bell" style="color:#f7971e"></i> Broadcast Notifications</h1><p>Send system-wide announcements to any user group.</p></div>
  <div class="dc" style="margin-bottom:20px">
    <div class="dc-head"><div><h3>New Broadcast</h3><p>Send a notification to specific roles or all users.</p></div></div>
    <div style="padding:22px">
      <form method="POST">
        <input type="hidden" name="action" value="broadcast"/>
        <div class="fgrid">
          <div class="fg"><label>Title</label><input type="text" name="notif_title" required placeholder="e.g., Platform Maintenance Sunday"/></div>
          <div class="fg"><label>Target Audience</label>
            <select name="notif_target">
              <option value="all">All Users</option>
              <option value="student">Students Only</option>
              <option value="instructor">Instructors Only</option>
              <option value="admin">Admins Only</option>
            </select>
          </div>
          <div class="fg" style="grid-column:1/-1"><label>Message Body</label><textarea name="notif_body" required placeholder="Write your notification message here..." rows="4"></textarea></div>
        </div>
        <div class="ffoot"><button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Broadcast</button></div>
      </form>
    </div>
  </div>
  <div class="dc">
    <div class="dc-head"><div><h3>Notification History</h3><p>Last 50 broadcasts</p></div></div>
    <div style="padding:18px">
      <?php if(empty($all_notifs)): ?>
        <div style="text-align:center;color:var(--muted);padding:32px"><i class="fas fa-bell-slash" style="font-size:2rem;margin-bottom:10px;display:block"></i>No notifications sent yet.</div>
      <?php else: foreach($all_notifs as $n): ?>
        <div class="ni">
          <div class="ni-ico"><i class="fas fa-bell"></i></div>
          <div style="flex:1">
            <div class="ni-t"><?=htmlspecialchars($n['title'])?></div>
            <div style="color:var(--text);font-size:.81rem;margin:4px 0"><?=htmlspecialchars($n['body'])?></div>
            <div class="ni-m"><span class="bx bx-b" style="font-size:.64rem"><?=htmlspecialchars($n['target_role'])?></span> &nbsp;<?=date('M d, Y H:i',strtotime($n['created_at']))?></div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB 11: SYSTEM AUTOMATION ═══ -->
<div class="tab-panel" id="tab-automation">
  <div class="ptitle">
    <h1><i class="fas fa-robot" style="color:#00c6ff"></i> Automated Actions Engine</h1>
    <p>Zero-maintenance operations: Platform automatically listens to user actions and responds using database triggers and rules.</p>
  </div>
  
  <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 22px">
    <div class="scard">
      <div class="glow" style="background:#00c6ff"></div>
      <div class="sicon" style="color:#00c6ff"><i class="fas fa-magic"></i></div>
      <div class="slabel">Engine Status</div>
      <div class="sval">Active</div>
      <div class="ssub">Fully Autonomous</div>
    </div>
    <div class="scard">
      <div class="glow" style="background:#43e97b"></div>
      <div class="sicon" style="color:#43e97b"><i class="fas fa-history"></i></div>
      <div class="slabel">Total Actions</div>
      <div class="sval counter"><?= count($all_auto_logs) ?></div>
      <div class="ssub">Auto-logged responses</div>
    </div>
    <div class="scard">
      <div class="glow" style="background:#a855f7"></div>
      <div class="sicon" style="color:#a855f7"><i class="fas fa-server"></i></div>
      <div class="slabel">Trigger Type</div>
      <div class="sval">Real-time</div>
      <div class="ssub">Action-driven hooks</div>
    </div>
  </div>

  <div class="dc">
    <div class="dc-head">
      <div><h3>Automation History Log</h3><p>Last 50 automated system actions</p></div>
      <div class="srch"><i class="fas fa-search"></i><input type="text" id="autosrch" placeholder="Filter log..." onkeyup="filterTable('autosrch','autotable')"/></div>
    </div>
    <div class="tw">
      <table id="autotable">
        <thead>
          <tr>
            <th>Time</th>
            <th>Trigger/Action Type</th>
            <th>Target Table</th>
            <th>Record ID</th>
            <th>Automation Description</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($all_auto_logs)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:28px">No automated actions logged yet. Operations are monitored in real-time.</td></tr>
          <?php else: foreach($all_auto_logs as $log): 
            $badge = match($log['action_type']) {
              'trainer_auto_approve' => 'bx-g',
              'course_auto_approve' => 'bx-p',
              'class_auto_assign', 'opp_auto_assign' => 'bx-b',
              'zoom_auto_generate' => 'bx-o',
              'certificate_auto_issue' => 'bx-g',
              default => 'bx-gy'
            };
          ?>
            <tr>
              <td style="white-space:nowrap;font-size:.78rem;color:var(--muted)"><?= date('M d, Y H:i:s', strtotime($log['created_at'])) ?></td>
              <td><span class="bx <?= $badge ?>" style="font-size:.68rem"><?= htmlspecialchars(str_replace('_', ' ', strtoupper($log['action_type']))) ?></span></td>
              <td style="font-family:monospace;font-size:.78rem;color:var(--muted)"><?= htmlspecialchars($log['target_table']) ?></td>
              <td>#<?= $log['target_id'] ?></td>
              <td><strong><?= htmlspecialchars($log['description']) ?></strong></td>
              <td><span class="bx bx-g"><i class="fas fa-circle-check"></i> Executed</span></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</main>
</div>

<script>
function switchTab(name) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.sb-item').forEach(i => i.classList.remove('active'));
  const panel = document.getElementById('tab-' + name);
  if (panel) panel.classList.add('active');
  document.querySelectorAll('.sb-item').forEach(item => {
    if (item.getAttribute('href') === '#' + name) item.classList.add('active');
  });
  history.replaceState(null, '', '#' + name);
}

// Auto-switch from URL hash
(function() {
  const hash = window.location.hash.replace('#', '');
  const valid = ['analytics','trainers','students','corporate','courses','requests','sessions','reports','certificates','notifications','automation'];
  if (hash && valid.includes(hash)) switchTab(hash);
})();

// Table search filter
function filterTable(inputId, tableId) {
  const q = document.getElementById(inputId).value.toLowerCase();
  document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

// Animate counter numbers
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.sval.counter').forEach(el => {
    const end = parseInt(el.textContent);
    if (isNaN(end) || end === 0) return;
    let start = 0;
    const step = Math.ceil(end / 40);
    const timer = setInterval(() => {
      start = Math.min(start + step, end);
      el.textContent = start;
      if (start >= end) clearInterval(timer);
    }, 20);
  });
  // Animate bars
  setTimeout(() => {
    document.querySelectorAll('.bar-fill').forEach(b => {
      const w = b.style.width; b.style.width = '0';
      setTimeout(() => b.style.width = w, 80);
    });
  }, 150);
});
</script>
</body>
</html>
