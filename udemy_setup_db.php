<?php
require_once "db.php";

$error = '';
$success_msgs = [];

// Helper function to execute query
function runQuery($conn, $sql, $msg) {
    global $success_msgs, $error;
    if (mysqli_query($conn, $sql)) {
        $success_msgs[] = $msg;
        return true;
    } else {
        $error = "Error executing query: " . mysqli_error($conn);
        return false;
    }
}

// 1. Create udemy_users table
$sql_users = "CREATE TABLE IF NOT EXISTS `udemy_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('student', 'instructor', 'admin', 'corporate') DEFAULT 'student',
    `status` VARCHAR(20) DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 2. Create udemy_categories table
$sql_categories = "CREATE TABLE IF NOT EXISTS `udemy_categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `icon` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 3. Create udemy_courses table
$sql_courses = "CREATE TABLE IF NOT EXISTS `udemy_courses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `subtitle` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `rating` DECIMAL(3,2) DEFAULT 4.50,
    `reviews_count` INT DEFAULT 0,
    `image` VARCHAR(255) NOT NULL,
    `level` ENUM('Beginner', 'Intermediate', 'Expert', 'All Levels') DEFAULT 'All Levels',
    `instructor_name` VARCHAR(100) NOT NULL,
    `instructor_id` INT NOT NULL DEFAULT 1,
    `category_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 4. Create udemy_sections table
$sql_sections = "CREATE TABLE IF NOT EXISTS `udemy_sections` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `course_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 5. Create udemy_lectures table
$sql_lectures = "CREATE TABLE IF NOT EXISTS `udemy_lectures` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `section_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `video_url` VARCHAR(255) NOT NULL,
    `duration` VARCHAR(50) NOT NULL DEFAULT '10:00',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 6. Create udemy_enrollments table
$sql_enrollments = "CREATE TABLE IF NOT EXISTS `udemy_enrollments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `enrolled_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `user_course` (`user_id`, `course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 7. Create udemy_trainer_profiles table
$sql_trainer_profiles = "CREATE TABLE IF NOT EXISTS `udemy_trainer_profiles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `college_name` VARCHAR(255) NOT NULL,
    `department` VARCHAR(100) NOT NULL,
    `designation` VARCHAR(100) NOT NULL,
    `experience_years` INT NOT NULL,
    `skills` TEXT NOT NULL,
    `certifications` TEXT NOT NULL,
    `bio` TEXT,
    `available_days` VARCHAR(255) DEFAULT 'Monday, Tuesday, Wednesday, Thursday, Friday',
    `available_timings` VARCHAR(255) DEFAULT '9:00 AM - 5:00 PM',
    `is_verified` TINYINT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 8. Create udemy_training_opportunities table
$sql_training_opps = "CREATE TABLE IF NOT EXISTS `udemy_training_opportunities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `company_name` VARCHAR(255) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `duration` VARCHAR(100) NOT NULL,
    `mode` VARCHAR(50) NOT NULL,
    `trainees` INT NOT NULL,
    `budget` VARCHAR(100) NOT NULL,
    `deadline` DATE NOT NULL,
    `tags` VARCHAR(255) NOT NULL,
    `urgent` TINYINT DEFAULT 0,
    `status` VARCHAR(50) DEFAULT 'matching',
    `assigned_trainer_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 9. Create udemy_trainer_applications table
$sql_trainer_apps = "CREATE TABLE IF NOT EXISTS `udemy_trainer_applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `opportunity_id` INT NOT NULL,
    `trainer_id` INT NOT NULL,
    `proposed_fee` VARCHAR(100) NOT NULL,
    `proposal_text` TEXT NOT NULL,
    `status` VARCHAR(50) DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 10. Create udemy_training_sessions table
$sql_training_sess = "CREATE TABLE IF NOT EXISTS `udemy_training_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `opportunity_id` INT NOT NULL,
    `trainer_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `session_date` DATE NOT NULL,
    `session_time` TIME NOT NULL,
    `duration` VARCHAR(50) NOT NULL,
    `mode` VARCHAR(50) NOT NULL,
    `venue` VARCHAR(255) NOT NULL,
    `meeting_link` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 11. Create udemy_attendance table
$sql_attendance = "CREATE TABLE IF NOT EXISTS `udemy_attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` INT NOT NULL,
    `student_name` VARCHAR(255) NOT NULL,
    `student_code` VARCHAR(50) NOT NULL,
    `is_present` TINYINT DEFAULT 1,
    `marked_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 12. Create udemy_assessments table
$sql_assessments = "CREATE TABLE IF NOT EXISTS `udemy_assessments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `opportunity_id` INT NOT NULL,
    `trainer_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `type` VARCHAR(100) NOT NULL,
    `duration_mins` INT NOT NULL,
    `passing_score` INT NOT NULL,
    `questions_json` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 13. Create udemy_student_submissions table
$sql_submissions = "CREATE TABLE IF NOT EXISTS `udemy_student_submissions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `assessment_id` INT NOT NULL,
    `student_name` VARCHAR(255) NOT NULL,
    `score` INT NOT NULL,
    `status` VARCHAR(50) DEFAULT 'pending',
    `is_certified` TINYINT DEFAULT 0,
    `feedback` TEXT,
    `submitted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 14. Create udemy_trainer_feedback table
$sql_feedback = "CREATE TABLE IF NOT EXISTS `udemy_trainer_feedback` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `opportunity_id` INT NOT NULL,
    `trainer_id` INT NOT NULL,
    `rating` DECIMAL(3,2) NOT NULL,
    `comment` TEXT NOT NULL,
    `source` VARCHAR(50) DEFAULT 'corporate',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 15. Create udemy_corporate_profiles table
$sql_corp_profiles = "CREATE TABLE IF NOT EXISTS `udemy_corporate_profiles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    `company_name` VARCHAR(255) NOT NULL,
    `industry` VARCHAR(100) DEFAULT '',
    `company_size` VARCHAR(50) DEFAULT '',
    `contact_person` VARCHAR(100) DEFAULT '',
    `phone` VARCHAR(20) DEFAULT '',
    `gst_number` VARCHAR(50) DEFAULT '',
    `address` TEXT,
    `website` VARCHAR(255) DEFAULT '',
    `logo_url` VARCHAR(255) DEFAULT '',
    `is_profile_complete` TINYINT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 16. Create udemy_payments table
$sql_payments = "CREATE TABLE IF NOT EXISTS `udemy_payments` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 17. Create udemy_corp_video_access table
$sql_corp_video = "CREATE TABLE IF NOT EXISTS `udemy_corp_video_access` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `course_id` INT NOT NULL,
    `payment_id` INT DEFAULT NULL,
    `granted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `expires_at` DATE DEFAULT NULL,
    UNIQUE KEY `user_course` (`user_id`, `course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 18. Create udemy_corp_online_classes table
$sql_corp_classes = "CREATE TABLE IF NOT EXISTS `udemy_corp_online_classes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `skills_required` VARCHAR(255) DEFAULT '',
    `participants` INT DEFAULT 10,
    `preferred_date` DATE DEFAULT NULL,
    `preferred_time` TIME DEFAULT NULL,
    `duration_hours` INT DEFAULT 2,
    `assigned_trainer_id` INT DEFAULT NULL,
    `trainer_assigned_at` DATETIME DEFAULT NULL,
    `payment_id` INT DEFAULT NULL,
    `payment_status` ENUM('unpaid','paid') DEFAULT 'unpaid',
    `amount` DECIMAL(10,2) DEFAULT 0,
    `zoom_meeting_id` VARCHAR(50) DEFAULT '',
    `zoom_passcode` VARCHAR(20) DEFAULT '',
    `zoom_link` VARCHAR(255) DEFAULT '',
    `class_status` ENUM('pending','trainer_assigned','payment_pending','scheduled','in_progress','completed','cancelled') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 19. Create udemy_auto_actions_log table
$sql_auto_log = "CREATE TABLE IF NOT EXISTS `udemy_auto_actions_log` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `action_type` VARCHAR(100) NOT NULL,
    `target_table` VARCHAR(100) DEFAULT '',
    `target_id` INT DEFAULT NULL,
    `description` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// Run DDL queries
$tables_created = false;
if (
    runQuery($conn, $sql_users, "Table 'udemy_users' created or verified.") &&
    runQuery($conn, $sql_categories, "Table 'udemy_categories' created or verified.") &&
    runQuery($conn, $sql_courses, "Table 'udemy_courses' created or verified.") &&
    runQuery($conn, $sql_sections, "Table 'udemy_sections' created or verified.") &&
    runQuery($conn, $sql_lectures, "Table 'udemy_lectures' created or verified.") &&
    runQuery($conn, $sql_enrollments, "Table 'udemy_enrollments' created or verified.") &&
    runQuery($conn, $sql_trainer_profiles, "Table 'udemy_trainer_profiles' created or verified.") &&
    runQuery($conn, $sql_training_opps, "Table 'udemy_training_opportunities' created or verified.") &&
    runQuery($conn, $sql_trainer_apps, "Table 'udemy_trainer_applications' created or verified.") &&
    runQuery($conn, $sql_training_sess, "Table 'udemy_training_sessions' created or verified.") &&
    runQuery($conn, $sql_attendance, "Table 'udemy_attendance' created or verified.") &&
    runQuery($conn, $sql_assessments, "Table 'udemy_assessments' created or verified.") &&
    runQuery($conn, $sql_submissions, "Table 'udemy_student_submissions' created or verified.") &&
    runQuery($conn, $sql_feedback, "Table 'udemy_trainer_feedback' created or verified.") &&
    runQuery($conn, $sql_corp_profiles, "Table 'udemy_corporate_profiles' created or verified.") &&
    runQuery($conn, $sql_payments, "Table 'udemy_payments' created or verified.") &&
    runQuery($conn, $sql_corp_video, "Table 'udemy_corp_video_access' created or verified.") &&
    runQuery($conn, $sql_corp_classes, "Table 'udemy_corp_online_classes' created or verified.") &&
    runQuery($conn, $sql_auto_log, "Table 'udemy_auto_actions_log' created or verified.")
) {
    $tables_created = true;
}

// Seed mock data if tables created successfully
if ($tables_created && !$error) {
    // 1. Seed Categories if empty
    $check_cat = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_categories`");
    $cat_count = mysqli_fetch_assoc($check_cat)['count'];
    if ($cat_count == 0) {
        $insert_cats = "INSERT INTO `udemy_categories` (`name`, `slug`, `icon`) VALUES
        ('Web Development', 'development', 'code'),
        ('Business & Management', 'business', 'briefcase'),
        ('IT & Cyber Security', 'it-software', 'terminal'),
        ('Design & UI/UX', 'design', 'layout'),
        ('Marketing & SEO', 'marketing', 'trending-up'),
        ('Personal Development', 'personal-development', 'smile');";
        runQuery($conn, $insert_cats, "Default categories successfully seeded.");
    }

    // Seed default users if empty (password is 'admin123')
    $check_user = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_users` WHERE `email` = 'admin@udemy.com'");
    $user_count = mysqli_fetch_assoc($check_user)['count'];
    if ($user_count == 0) {
        $hashed_pwd = password_hash('admin123', PASSWORD_BCRYPT);
        $insert_users = "INSERT INTO `udemy_users` (`name`, `email`, `password`, `role`) VALUES
        ('Admin Chief', 'admin@udemy.com', '$hashed_pwd', 'admin'),
        ('Dr. Sarah Jenkins', 'instructor@udemy.com', '$hashed_pwd', 'instructor'),
        ('John Doe', 'student@udemy.com', '$hashed_pwd', 'student'),
        ('TechCorp HR', 'corporate@udemy.com', '$hashed_pwd', 'corporate');";
        runQuery($conn, $insert_users, "Sample admin, instructor and student accounts created.");
    }

    // Seed Courses if empty
    $check_courses = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_courses`");
    $course_count = mysqli_fetch_assoc($check_courses)['count'];
    if ($course_count == 0) {
        // Fetch Category IDs
        $cats = [];
        $res = mysqli_query($conn, "SELECT id, slug FROM `udemy_categories`");
        while ($row = mysqli_fetch_assoc($res)) {
            $cats[$row['slug']] = $row['id'];
        }

        // Insert Courses
        $c1_title = "The Ultimate 2026 Full-Stack Web Development Bootcamp";
        $c1_sub = "Learn HTML, CSS, JavaScript, Node.js, React, SQL, and build modern cloud applications from scratch!";
        $c1_desc = "Welcome to the most complete Web Development course on the internet. With over 60 hours of training, this course is designed for absolute beginners and junior developers looking to level up. You will learn modern frontend frameworks, build APIs, deploy serverless functions, and work on professional grade projects.";
        
        $c2_title = "Cyber Security Masterclass: Learn Hacking & Defense";
        $c2_sub = "Go from zero to hero in ethical hacking, penetration testing, network security, and secure coding practices.";
        $c2_desc = "Master the core principles of information security. You will learn how to identify vulnerabilities, configure firewalls, conduct security audits, write secure code, and understand threat mitigation. Hands-on labs are included for active learning.";

        $c3_title = "Modern UI/UX Design Fundamentals with Figma";
        $c3_sub = "Learn user research, wireframing, prototyping, typography, and create jaw-dropping app and web designs.";
        $c3_desc = "Design is not just what it looks like, design is how it works. This course takes you through the entire user experience lifecycle. You will master Figma, build interactive mockups, conduct user testing, and compile a professional design portfolio.";

        $dev_id = isset($cats['development']) ? $cats['development'] : 1;
        $it_id = isset($cats['it-software']) ? $cats['it-software'] : 3;
        $design_id = isset($cats['design']) ? $cats['design'] : 4;

        // Insert queries
        $q1 = "INSERT INTO `udemy_courses` (`title`, `subtitle`, `description`, `price`, `rating`, `reviews_count`, `image`, `level`, `instructor_name`, `instructor_id`, `category_id`) VALUES
        ('" . mysqli_real_escape_string($conn, $c1_title) . "', '" . mysqli_real_escape_string($conn, $c1_sub) . "', '" . mysqli_real_escape_string($conn, $c1_desc) . "', 499.00, 4.8, 12450, 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop&q=80', 'All Levels', 'Dr. Sarah Jenkins', 1, $dev_id),
        ('" . mysqli_real_escape_string($conn, $c2_title) . "', '" . mysqli_real_escape_string($conn, $c2_sub) . "', '" . mysqli_real_escape_string($conn, $c2_desc) . "', 699.00, 4.7, 5420, 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&auto=format&fit=crop&q=80', 'Intermediate', 'Alex Rivers (SecOps)', 1, $it_id),
        ('" . mysqli_real_escape_string($conn, $c3_title) . "', '" . mysqli_real_escape_string($conn, $c3_sub) . "', '" . mysqli_real_escape_string($conn, $c3_desc) . "', 299.00, 4.9, 8100, 'https://images.unsplash.com/photo-1561070791-26c113006238?w=600&auto=format&fit=crop&q=80', 'Beginner', 'Emma Stone (Designer)', 1, $design_id);";

        if (mysqli_query($conn, $q1)) {
            $success_msgs[] = "Sample courses seeded.";
            
            // Get inserted course IDs
            $course_ids = [];
            $res_c = mysqli_query($conn, "SELECT id FROM `udemy_courses` ORDER BY id ASC");
            while ($row_c = mysqli_fetch_assoc($res_c)) {
                $course_ids[] = $row_c['id'];
            }

            // Seed sections and lectures for course 1 (Full Stack)
            if (count($course_ids) >= 1) {
                $course1 = $course_ids[0];
                mysqli_query($conn, "INSERT INTO `udemy_sections` (`id`, `course_id`, `title`, `sort_order`) VALUES
                (1, $course1, 'Section 1: Course Overview & Introduction', 1),
                (2, $course1, 'Section 2: Mastering Modern Frontend (HTML5 & CSS3)', 2),
                (3, $course1, 'Section 3: JavaScript Programming Essentials', 3);");

                mysqli_query($conn, "INSERT INTO `udemy_lectures` (`section_id`, `title`, `video_url`, `duration`, `sort_order`) VALUES
                (1, '1. Welcome to the Bootcamp!', 'https://www.youtube.com/embed/zjsYhbXv5n8', '05:30', 1),
                (1, '2. Setting Up Your Developer Sandbox', 'https://www.youtube.com/embed/zjsYhbXv5n8', '12:15', 2),
                (2, '3. Semantic Markup & Accessible Design', 'https://www.youtube.com/embed/zjsYhbXv5n8', '18:45', 1),
                (2, '4. CSS Flexbox & CSS Grid Explained', 'https://www.youtube.com/embed/zjsYhbXv5n8', '22:10', 2),
                (3, '5. Variables, Arrays, and Dynamic Functions', 'https://www.youtube.com/embed/zjsYhbXv5n8', '15:20', 1),
                (3, '6. Working with JSON and Fetch APIs', 'https://www.youtube.com/embed/zjsYhbXv5n8', '24:05', 2);");
            }

            // Seed sections and lectures for course 2 (Cyber Security)
            if (count($course_ids) >= 2) {
                $course2 = $course_ids[1];
                mysqli_query($conn, "INSERT INTO `udemy_sections` (`id`, `course_id`, `title`, `sort_order`) VALUES
                (4, $course2, 'Section 1: Security Landscape & Basics', 1),
                (5, $course2, 'Section 2: Network Penetration Testing', 2);");

                mysqli_query($conn, "INSERT INTO `udemy_lectures` (`section_id`, `title`, `video_url`, `duration`, `sort_order`) VALUES
                (4, '1. Introduction to Ethical Hacking', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '08:45', 1),
                (4, '2. Understanding Threat Vectors', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '14:20', 2),
                (5, '3. Port Scanning & Banner Grabbing', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '19:10', 1),
                (5, '4. Exploit Databases & Metasploit basics', 'https://www.youtube.com/embed/3Kq1MIfTWCE', '27:35', 2);");
            }

            // Seed sections and lectures for course 3 (UI/UX Design)
            if (count($course_ids) >= 3) {
                $course3 = $course_ids[2];
                mysqli_query($conn, "INSERT INTO `udemy_sections` (`id`, `course_id`, `title`, `sort_order`) VALUES
                (6, $course3, 'Section 1: Design Principles & Figma Layouts', 1),
                (7, $course3, 'Section 2: Design Systems & Interactive Prototyping', 2);");

                mysqli_query($conn, "INSERT INTO `udemy_lectures` (`section_id`, `title`, `video_url`, `duration`, `sort_order`) VALUES
                (6, '1. Course Syllabus & Figma Workspace Setup', 'https://www.youtube.com/embed/c8nKz59Gf3g', '07:15', 1),
                (6, '2. Typography, Colors, and Spacing Grids', 'https://www.youtube.com/embed/c8nKz59Gf3g', '16:40', 2),
                (7, '3. Creating Reusable Component Sets', 'https://www.youtube.com/embed/c8nKz59Gf3g', '21:50', 1),
                (7, '4. Smart Animate & Micro-interactions', 'https://www.youtube.com/embed/c8nKz59Gf3g', '29:10', 2);");
            }

            $success_msgs[] = "Detailed sections and video lectures loaded for all courses.";
        } else {
            $error = "Error inserting courses: " . mysqli_error($conn);
        }
    }

    // 4. Seed Corporate Opportunities if empty
    $check_opps = mysqli_query($conn, "SELECT COUNT(*) as count FROM `udemy_training_opportunities`");
    $opps_count = mysqli_fetch_assoc($check_opps)['count'];
    if ($opps_count == 0) {
        $insert_opps = "INSERT INTO `udemy_training_opportunities` (`company_name`, `title`, `duration`, `mode`, `trainees`, `budget`, `deadline`, `tags`, `urgent`) VALUES
        ('Infosys Ltd.', 'Full-Stack Development Bootcamp', '5 Days', 'Physical', 25, '₹80,000', '2026-06-30', 'React,Node.js,MongoDB', 1),
        ('TCS Technologies', 'AI & Machine Learning Workshop', '3 Days', 'Live Online', 40, '₹60,000', '2026-07-05', 'Python,TensorFlow,ML', 0),
        ('Wipro', 'Cloud Computing Fundamentals', '2 Days', 'On-Demand', 60, '₹45,000', '2026-07-10', 'AWS,Azure,DevOps', 0),
        ('HCL Group', 'Cybersecurity Awareness Training', '1 Day', 'Physical', 50, '₹35,000', '2026-06-28', 'Security,CompTIA,CEH', 1),
        ('Accenture', 'Leadership & Communication Skills', '4 Days', 'Live Online', 30, '₹55,000', '2026-07-15', 'Soft Skills,Leadership', 0),
        ('Cognizant', 'Agile & Scrum Masterclass', '2 Days', 'Physical', 20, '₹40,000', '2026-07-08', 'Agile,Scrum,PMP', 0);";
        
        runQuery($conn, $insert_opps, "Mock training opportunities successfully seeded.");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Udemy Setup Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full bg-slate-800/60 backdrop-blur-xl border border-slate-700/80 rounded-2xl p-8 shadow-2xl relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-violet-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-500/10 rounded-full blur-3xl"></div>

        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-gradient-to-tr from-violet-600 to-fuchsia-600 rounded-xl flex items-center justify-center font-bold text-lg shadow-lg shadow-violet-500/20">
                U
            </div>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Udemy Platform Setup</h1>
                <p class="text-slate-400 text-sm">Database Tables & Seed Data Installer</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-200 p-4 rounded-xl text-sm mb-6 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <h4 class="font-semibold mb-1">Configuration Failed</h4>
                    <p><?php echo $error; ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-200 p-4 rounded-xl text-sm mb-6 flex items-start gap-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <h4 class="font-semibold mb-1">Connection Successful</h4>
                    <p>Connected to database <strong><?php echo htmlspecialchars($database); ?></strong> successfully.</p>
                </div>
            </div>
        <?php endif; ?>

        <h3 class="text-slate-300 font-semibold mb-3 text-sm uppercase tracking-wider">Installation Logs</h3>
        <div class="bg-slate-900/50 border border-slate-700/50 rounded-xl p-4 font-mono text-xs max-h-60 overflow-y-auto mb-6 text-slate-400 space-y-2">
            <?php foreach ($success_msgs as $msg): ?>
                <div class="flex items-center gap-2">
                    <span class="text-emerald-500">✓</span>
                    <span><?php echo htmlspecialchars($msg); ?></span>
                </div>
            <?php endforeach; ?>
            <?php if (!$error): ?>
                <div class="text-emerald-400 font-semibold mt-2">► Setup completed! The Udemy platform is ready to launch.</div>
            <?php endif; ?>
        </div>

        <div class="space-y-4">
            <h4 class="text-slate-300 font-medium text-sm">Demo Accounts Configured:</h4>
            <div class="grid grid-cols-2 gap-3 text-xs bg-slate-900/30 p-3 rounded-lg border border-slate-700/30">
                <div>
                    <span class="text-slate-400 block font-semibold">STUDENT ACCOUNT</span>
                    <span class="text-violet-300">student@udemy.com</span>
                    <span class="text-slate-500 block">Password: admin123</span>
                </div>
                <div>
                    <span class="text-slate-400 block font-semibold">INSTRUCTOR ACCOUNT</span>
                    <span class="text-cyan-300">instructor@udemy.com</span>
                    <span class="text-slate-500 block">Password: admin123</span>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-3">
            <a href="udemy.php" class="w-full text-center bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 text-white font-medium py-3 rounded-xl shadow-lg transition-all duration-200 hover:-translate-y-0.5 shadow-violet-500/10">
                Go to Udemy Homepage
            </a>
        </div>
    </div>
</body>
</html>
