

<?php
// ─── Configure PHP for Large File/Video Uploads ──────────────────────────────
@ini_set('upload_max_filesize', '4096M');
@ini_set('post_max_size', '4096M');
@ini_set('max_execution_time', '3600');
@ini_set('max_input_time', '3600');
@ini_set('memory_limit', '1024M');

session_start();
require_once "db.php";

// Ensure Upload Folders Exist
if (!is_dir("uploads/course/videos/")) {
    mkdir("uploads/course/videos/", 0777, true);
}
if (!is_dir("uploads/course/")) {
    mkdir("uploads/course/", 0777, true);
}

// ─── Auth Gate ────────────────────────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: udemy_auth.php?tab=login&redirect=udemy_admin.php");
    exit();
}

$admin_name = $_SESSION['user_name'] ?? 'Administrator';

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

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS udemy_employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(50) NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) DEFAULT '',
    mobile VARCHAR(50) DEFAULT '',
    gender VARCHAR(20) DEFAULT '',
    dob DATE DEFAULT NULL,
    department VARCHAR(100) DEFAULT '',
    designation VARCHAR(100) DEFAULT '',
    employee_type VARCHAR(100) DEFAULT '',
    qualification VARCHAR(255) DEFAULT '',
    experience INT DEFAULT 0,
    joining_date DATE DEFAULT NULL,
    salary DECIMAL(10,2) DEFAULT 0.00,
    address TEXT,
    status VARCHAR(20) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS udemy_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ─── Handle POST Actions ──────────────────────────────────────────────────────
$msg = '';
$msg_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // TRAINER ACTIONS
    if ($action === 'approve_trainer') {
        $tid = intval($_POST['trainer_id']);
        mysqli_query($conn, "UPDATE udemy_trainer_profiles SET is_verified=1 WHERE id=$tid");
        $msg = "Trainer approved successfully.";
    } elseif ($action === 'reject_trainer') {
        $tid = intval($_POST['trainer_id']);
        mysqli_query($conn, "UPDATE udemy_trainer_profiles SET is_verified=2 WHERE id=$tid");
        $msg = "Trainer rejected.";
        $msg_type = 'warning';
    } elseif ($action === 'add_trainer') {
        $name       = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $email      = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $pass_raw   = $_POST['password'] ?? '123456';
        $password   = password_hash($pass_raw, PASSWORD_DEFAULT);
        $college    = mysqli_real_escape_string($conn, $_POST['college_name'] ?? '');
        $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
        $experience = intval($_POST['experience_years'] ?? 0);
        $skills     = mysqli_real_escape_string($conn, $_POST['skills'] ?? '');

        $chk_u = mysqli_query($conn, "SELECT id FROM udemy_users WHERE email='$email'");
        if ($chk_u && mysqli_num_rows($chk_u) > 0) {
            $u_row = mysqli_fetch_assoc($chk_u);
            $u_id  = $u_row['id'];
        } else {
            mysqli_query($conn, "INSERT INTO udemy_users (name, email, password, role, status) VALUES ('$name', '$email', '$password', 'instructor', 'active')");
            $u_id = mysqli_insert_id($conn);
        }

        if ($u_id > 0) {
            mysqli_query($conn, "INSERT INTO udemy_trainer_profiles (user_id, college_name, department, experience_years, skills, is_verified) VALUES ($u_id, '$college', '$department', $experience, '$skills', 1)");
            $msg = "New trainer added successfully!";
        } else {
            $msg = "Error creating user account for trainer.";
            $msg_type = 'warning';
        }
    } elseif ($action === 'update_trainer') {
        $tid        = intval($_POST['trainer_id']);
        $u_id       = intval($_POST['user_id']);
        $name       = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $email      = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $college    = mysqli_real_escape_string($conn, $_POST['college_name'] ?? '');
        $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
        $experience = intval($_POST['experience_years'] ?? 0);
        $skills     = mysqli_real_escape_string($conn, $_POST['skills'] ?? '');

        mysqli_query($conn, "UPDATE udemy_users SET name='$name', email='$email' WHERE id='$u_id'");
        mysqli_query($conn, "UPDATE udemy_trainer_profiles SET college_name='$college', department='$department', experience_years='$experience', skills='$skills' WHERE id='$tid'");
        $msg = "Trainer details updated successfully!";
    } elseif ($action === 'delete_trainer') {
        $tid = intval($_POST['trainer_id']);
        mysqli_query($conn, "DELETE FROM udemy_trainer_profiles WHERE id=$tid");
        $msg = "Trainer deleted successfully.";
        $msg_type = 'warning';
    
    // STUDENT ACTIONS
    } elseif ($action === 'add_student') {
        $name           = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $email          = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $pass_raw       = $_POST['password'] ?? '123456';
        $password       = password_hash($pass_raw, PASSWORD_DEFAULT);
        $status         = mysqli_real_escape_string($conn, $_POST['status'] ?? 'active');
        $email_verified = intval($_POST['email_verified'] ?? 1);

        $sql = "INSERT INTO udemy_users (name, email, password, role, status, email_verified) VALUES ('$name', '$email', '$password', 'student', '$status', '$email_verified')";
        if (mysqli_query($conn, $sql)) {
            $u_id = mysqli_insert_id($conn);
            mysqli_query($conn, "INSERT INTO udemy_student_training (user_id) VALUES ('$u_id')");
            $msg = "New student added successfully!";
        } else {
            $msg = "Error adding student: " . mysqli_error($conn);
            $msg_type = 'warning';
        }
    } elseif ($action === 'update_student') {
        $u_id                = intval($_POST['user_id']);
        $t_id                = intval($_POST['training_id']);
        $name                = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $email               = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $skills_required     = mysqli_real_escape_string($conn, $_POST['skills_required'] ?? '');
        $mode                = mysqli_real_escape_string($conn, $_POST['mode'] ?? 'Online');
        $assigned_trainer_id = !empty($_POST['assigned_trainer_id']) ? intval($_POST['assigned_trainer_id']) : "NULL";

        mysqli_query($conn, "UPDATE udemy_users SET name='$name', email='$email' WHERE id='$u_id'");
        mysqli_query($conn, "UPDATE udemy_student_training SET skills_required='$skills_required', mode='$mode', assigned_trainer_id=$assigned_trainer_id WHERE id='$t_id'");
        $msg = "Student details updated successfully!";
    } elseif ($action === 'delete_student') {
        $t_id = intval($_POST['training_id']);
        $res  = mysqli_query($conn, "SELECT user_id FROM udemy_student_training WHERE id=$t_id");
        if ($res && mysqli_num_rows($res) > 0) {
            $u_id = intval(mysqli_fetch_assoc($res)['user_id']);
            mysqli_query($conn, "DELETE FROM udemy_student_training WHERE id=$t_id");
            if ($u_id > 0) {
                mysqli_query($conn, "DELETE FROM udemy_users WHERE id=$u_id");
            }
        } else {
            mysqli_query($conn, "DELETE FROM udemy_student_training WHERE id=$t_id");
        }
        $msg = "Student deleted successfully.";
        $msg_type = 'warning';
    
    // CORPORATE ACTIONS
    } elseif ($action === 'add_corporate') {
        $name           = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $company_name   = mysqli_real_escape_string($conn, $_POST['company_name'] ?? '');
        $email          = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $pass_raw       = $_POST['password'] ?? '123456';
        $password       = password_hash($pass_raw, PASSWORD_DEFAULT);
        $status         = mysqli_real_escape_string($conn, $_POST['status'] ?? 'active');
        $email_verified = intval($_POST['email_verified'] ?? 1);
        $industry       = mysqli_real_escape_string($conn, $_POST['industry'] ?? '');
        $company_size   = mysqli_real_escape_string($conn, $_POST['company_size'] ?? '');
        $contact_person = mysqli_real_escape_string($conn, $_POST['contact_person'] ?? '');
        $phone          = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
        $gst_number     = mysqli_real_escape_string($conn, $_POST['gst_number'] ?? '');
        $address        = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
        $website        = mysqli_real_escape_string($conn, $_POST['website'] ?? '');

        $sql1 = "INSERT INTO udemy_users (name, email, password, role, status, email_verified) VALUES ('$name', '$email', '$password', 'corporate', '$status', '$email_verified')";
        if (mysqli_query($conn, $sql1)) {
            $u_id = mysqli_insert_id($conn);
            $sql2 = "INSERT INTO udemy_corporate_profiles (user_id, company_name, email, industry, company_size, contact_person, phone, gst_number, address, website, is_profile_complete) 
                     VALUES ($u_id, '$company_name', '$email', '$industry', '$company_size', '$contact_person', '$phone', '$gst_number', '$address', '$website', 1)";
            mysqli_query($conn, $sql2);
            $msg = "Corporate account created successfully!";
        } else {
            $msg = "Error adding corporate account: " . mysqli_error($conn);
            $msg_type = 'warning';
        }
    } elseif ($action === 'update_corporate') {
        $u_id                = intval($_POST['user_id']);
        $company_name        = mysqli_real_escape_string($conn, $_POST['company_name'] ?? '');
        $email               = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $industry            = mysqli_real_escape_string($conn, $_POST['industry'] ?? '');
        $company_size        = mysqli_real_escape_string($conn, $_POST['company_size'] ?? '');
        $contact_person      = mysqli_real_escape_string($conn, $_POST['contact_person'] ?? '');
        $phone               = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
        $address             = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
        $website             = mysqli_real_escape_string($conn, $_POST['website'] ?? '');
        $title               = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $duration_hours      = intval($_POST['duration_hours'] ?? 0);
        $assigned_trainer_id = !empty($_POST['assigned_trainer_id']) ? intval($_POST['assigned_trainer_id']) : "NULL";
        $amount              = floatval($_POST['amount'] ?? 0);
        $preferred_date      = !empty($_POST['preferred_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['preferred_date']) . "'" : "NULL";
        $class_status        = mysqli_real_escape_string($conn, $_POST['class_status'] ?? 'Pending');

        mysqli_query($conn, "UPDATE udemy_corporate_profiles SET company_name='$company_name', email='$email', industry='$industry', company_size='$company_size', contact_person='$contact_person', phone='$phone', address='$address', website='$website' WHERE user_id='$u_id'");

        $chk_c = mysqli_query($conn, "SELECT id FROM udemy_corp_online_classes WHERE user_id='$u_id'");
        if ($chk_c && mysqli_num_rows($chk_c) > 0) {
            mysqli_query($conn, "UPDATE udemy_corp_online_classes SET title='$title', duration_hours='$duration_hours', assigned_trainer_id=$assigned_trainer_id, amount='$amount', preferred_date=$preferred_date, class_status='$class_status' WHERE user_id='$u_id'");
        } else {
            mysqli_query($conn, "INSERT INTO udemy_corp_online_classes (user_id, title, duration_hours, assigned_trainer_id, amount, preferred_date, class_status) VALUES ($u_id, '$title', '$duration_hours', $assigned_trainer_id, '$amount', $preferred_date, '$class_status')");
        }
        $msg = "Corporate details updated successfully!";
    } elseif ($action === 'delete_corporate') {
        $u_id = intval($_POST['corporate_id']);
        mysqli_query($conn, "DELETE FROM udemy_corporate_profiles WHERE user_id=$u_id");
        mysqli_query($conn, "DELETE FROM udemy_corp_online_classes WHERE user_id=$u_id");
        mysqli_query($conn, "DELETE FROM udemy_users WHERE id=$u_id");
        $msg = "Corporate client deleted successfully.";
        $msg_type = 'warning';

    // EMPLOYEE ACTIONS
    } elseif ($action === 'save_employee') {
        $employee_code = "EMP" . rand(1000, 9999);
        $name          = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $email         = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $mobile        = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');
        $gender        = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
        $dob           = !empty($_POST['dob']) ? "'" . mysqli_real_escape_string($conn, $_POST['dob']) . "'" : "NULL";
        $department    = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
        $designation   = mysqli_real_escape_string($conn, $_POST['designation'] ?? '');
        $employee_type = mysqli_real_escape_string($conn, $_POST['employee_type'] ?? '');
        $qualification = mysqli_real_escape_string($conn, $_POST['qualification'] ?? '');
        $experience    = intval($_POST['experience'] ?? 0);
        $joining_date  = !empty($_POST['joining_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['joining_date']) . "'" : "NULL";
        $salary        = floatval($_POST['salary'] ?? 0);
        $address       = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
        $status        = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Active');

        $ins_sql = "INSERT INTO udemy_employees 
        (employee_code, name, email, mobile, gender, dob, department, designation, employee_type, qualification, experience, joining_date, salary, address, status)
        VALUES 
        ('$employee_code', '$name', '$email', '$mobile', '$gender', $dob, '$department', '$designation', '$employee_type', '$qualification', $experience, $joining_date, $salary, '$address', '$status')";

        if (mysqli_query($conn, $ins_sql)) {
            $msg = "Employee ($employee_code) saved successfully!";
        } else {
            $msg = "Error adding employee: " . mysqli_error($conn);
            $msg_type = 'warning';
        }
    } elseif ($action === 'update_employee') {
        $emp_id        = intval($_POST['employee_id']);
        $name          = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
        $email         = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
        $mobile        = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');
        $gender        = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
        $dob           = !empty($_POST['dob']) ? "'" . mysqli_real_escape_string($conn, $_POST['dob']) . "'" : "NULL";
        $department    = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
        $designation   = mysqli_real_escape_string($conn, $_POST['designation'] ?? '');
        $employee_type = mysqli_real_escape_string($conn, $_POST['employee_type'] ?? '');
        $qualification = mysqli_real_escape_string($conn, $_POST['qualification'] ?? '');
        $experience    = intval($_POST['experience'] ?? 0);
        $joining_date  = !empty($_POST['joining_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['joining_date']) . "'" : "NULL";
        $salary        = floatval($_POST['salary'] ?? 0);
        $address       = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
        $status        = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Active');

        $upd_sql = "UPDATE udemy_employees SET 
            name='$name', email='$email', mobile='$mobile', gender='$gender', dob=$dob,
            department='$department', designation='$designation', employee_type='$employee_type',
            qualification='$qualification', experience=$experience, joining_date=$joining_date,
            salary=$salary, address='$address', status='$status'
            WHERE id=$emp_id";

        if (mysqli_query($conn, $upd_sql)) {
            $msg = "Employee updated successfully!";
        } else {
            $msg = "Error updating employee: " . mysqli_error($conn);
            $msg_type = 'warning';
        }
    } elseif ($action === 'delete_employee') {
        $emp_id = intval($_POST['employee_id']);
        mysqli_query($conn, "DELETE FROM udemy_employees WHERE id=$emp_id");
        $msg = "Employee deleted successfully.";
        $msg_type = 'warning';

    // COURSE ACTIONS
    } elseif ($action === 'save_course') {
        $title          = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $subtitle       = mysqli_real_escape_string($conn, $_POST['subtitle'] ?? '');
        $description    = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
        $price          = floatval($_POST['price'] ?? 0);
        $level          = mysqli_real_escape_string($conn, $_POST['level'] ?? 'Beginner');
        $category_id    = intval($_POST['category_id'] ?? 0);
        $status         = mysqli_real_escape_string($conn, $_POST['status'] ?? 'pending');
        $instructor_id  = intval($_SESSION['user_id']);
        $instructor_name= mysqli_real_escape_string($conn, $admin_name);

        $image = "";
        if (!empty($_FILES['image']['name'])) {
            $image = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/course/" . $image);
        }

        $sql = "INSERT INTO udemy_courses (title, subtitle, description, price, image, level, instructor_name, instructor_id, category_id, status)
                VALUES ('$title', '$subtitle', '$description', '$price', '$image', '$level', '$instructor_name', '$instructor_id', '$category_id', '$status')";
        if (mysqli_query($conn, $sql)) {
            $new_cid = mysqli_insert_id($conn);
            $msg = "Course created successfully! You can now add videos for this course.";
        } else {
            $msg = "Error creating course: " . mysqli_error($conn);
            $msg_type = 'warning';
        }

    } elseif ($action === 'save_course_video') {
        $course_id    = intval($_POST['course_id']);
        $section_name = mysqli_real_escape_string($conn, $_POST['section_name'] ?? '');
        $lesson_title = mysqli_real_escape_string($conn, $_POST['lesson_title'] ?? '');
        $duration     = mysqli_real_escape_string($conn, $_POST['duration'] ?? '');
        $sort_order   = intval($_POST['sort_order'] ?? 1);

        $video_file = "";
        if (!empty($_FILES['video_file']['name'])) {
            $video_file = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['video_file']['name']);
            move_uploaded_file($_FILES['video_file']['tmp_name'], "uploads/course/videos/" . $video_file);
        }

        $sql = "INSERT INTO udemy_course_videos (course_id, section_name, lesson_title, video_file, duration, sort_order)
                VALUES ($course_id, '$section_name', '$lesson_title', '$video_file', '$duration', $sort_order)";
        if (mysqli_query($conn, $sql)) {
            $msg = "Course video lesson uploaded successfully!";
        } else {
            $msg = "Error uploading video: " . mysqli_error($conn);
            $msg_type = 'warning';
        }

    } elseif ($action === 'update_course') {
        $cid             = intval($_POST['id']);
        $title           = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $subtitle        = mysqli_real_escape_string($conn, $_POST['subtitle'] ?? '');
        $description     = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
        $level           = mysqli_real_escape_string($conn, $_POST['level'] ?? 'Beginner');
        $category_id     = intval($_POST['category_id'] ?? 0);
        $price           = floatval($_POST['price'] ?? 0);
        $rating          = floatval($_POST['rating'] ?? 0);
        $status          = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Pending');
        $duration        = mysqli_real_escape_string($conn, $_POST['duration'] ?? '');
        $sort_order      = intval($_POST['sort_order'] ?? 1);
        $section_name    = mysqli_real_escape_string($conn, $_POST['section_name'] ?? '');
        $lesson_title    = mysqli_real_escape_string($conn, $_POST['lesson_title'] ?? '');

        $old_v = mysqli_fetch_assoc(mysqli_query($conn, "SELECT video_file FROM udemy_course_videos WHERE course_id=$cid LIMIT 1"));
        $video_file = $old_v['video_file'] ?? '';

        if (!empty($_FILES['video']['name'])) {
            $video_file = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "", $_FILES['video']['name']);
            move_uploaded_file($_FILES['video']['tmp_name'], "uploads/course/videos/" . $video_file);
        }

        mysqli_query($conn, "UPDATE udemy_courses SET title='$title', subtitle='$subtitle', description='$description', level='$level', category_id='$category_id', price='$price', rating='$rating', status='$status' WHERE id=$cid");

        $chk_v = mysqli_query($conn, "SELECT id FROM udemy_course_videos WHERE course_id=$cid");
        if ($chk_v && mysqli_num_rows($chk_v) > 0) {
            mysqli_query($conn, "UPDATE udemy_course_videos SET duration='$duration', sort_order=$sort_order, section_name='$section_name', lesson_title='$lesson_title', video_file='$video_file' WHERE course_id=$cid");
        } else {
            mysqli_query($conn, "INSERT INTO udemy_course_videos (course_id, section_name, lesson_title, video_file, duration, sort_order) VALUES ($cid, '$section_name', '$lesson_title', '$video_file', '$duration', $sort_order)");
        }
        $msg = "Course updated successfully!";

    } elseif ($action === 'delete_course') {
        $cid = intval($_POST['course_id']);
        mysqli_query($conn, "DELETE FROM udemy_courses WHERE id=$cid");
        mysqli_query($conn, "DELETE FROM udemy_course_videos WHERE course_id=$cid");
        $msg = "Course deleted successfully.";
        $msg_type = 'warning';

    // TRAINING REQUEST ACTIONS
    } elseif ($action === 'update_training_request') {
        $class_id            = intval($_POST['class_id']);
        $title               = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $assigned_trainer_id = !empty($_POST['assigned_trainer_id']) ? intval($_POST['assigned_trainer_id']) : "NULL";
        $preferred_date      = !empty($_POST['preferred_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['preferred_date']) . "'" : "NULL";
        $preferred_time      = !empty($_POST['preferred_time']) ? "'" . mysqli_real_escape_string($conn, $_POST['preferred_time']) . "'" : "NULL";
        $participants        = intval($_POST['participants'] ?? 0);
        $duration_hours      = intval($_POST['duration_hours'] ?? 0);
        $amount              = floatval($_POST['amount'] ?? 0);
        $class_status        = mysqli_real_escape_string($conn, $_POST['class_status'] ?? 'pending');

        $sql = "UPDATE udemy_corp_online_classes SET 
            title='$title', assigned_trainer_id=$assigned_trainer_id, preferred_date=$preferred_date, 
            preferred_time=$preferred_time, participants='$participants', duration_hours='$duration_hours', 
            amount='$amount', class_status='$class_status' 
            WHERE id='$class_id'";
        if (mysqli_query($conn, $sql)) {
            $msg = "Training request updated successfully!";
        } else {
            $msg = "Error updating training request: " . mysqli_error($conn);
            $msg_type = 'warning';
        }
    } elseif ($action === 'delete_training_request') {
        $class_id = intval($_POST['class_id']);
        mysqli_query($conn, "DELETE FROM udemy_corp_online_classes WHERE id=$class_id");
        $msg = "Training request deleted successfully.";
        $msg_type = 'warning';

    // LIVE SESSION ACTIONS
    } elseif ($action === 'update_session') {
        $session_id          = intval($_POST['session_id']);
        $title               = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $skills_required     = mysqli_real_escape_string($conn, $_POST['skills_required'] ?? '');
        $mode                = mysqli_real_escape_string($conn, $_POST['mode'] ?? 'Online');
        $preferred_date      = !empty($_POST['preferred_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['preferred_date']) . "'" : "NULL";
        $preferred_time      = !empty($_POST['preferred_time']) ? "'" . mysqli_real_escape_string($conn, $_POST['preferred_time']) . "'" : "NULL";
        $duration_hours      = intval($_POST['duration_hours'] ?? 0);
        $assigned_trainer_id = !empty($_POST['assigned_trainer_id']) ? intval($_POST['assigned_trainer_id']) : "NULL";
        $amount              = floatval($_POST['amount'] ?? 0);
        $class_status        = mysqli_real_escape_string($conn, $_POST['class_status'] ?? 'pending');

        $sql = "UPDATE udemy_student_training SET 
            title='$title', skills_required='$skills_required', mode='$mode', 
            preferred_date=$preferred_date, preferred_time=$preferred_time, duration_hours='$duration_hours', 
            assigned_trainer_id=$assigned_trainer_id, amount='$amount', class_status='$class_status' 
            WHERE id=$session_id";
        if (mysqli_query($conn, $sql)) {
            $msg = "Live session updated successfully!";
        } else {
            $msg = "Error updating session: " . mysqli_error($conn);
            $msg_type = 'warning';
        }
    } elseif ($action === 'delete_session') {
        $session_id = intval($_POST['session_id']);
        mysqli_query($conn, "DELETE FROM udemy_student_training WHERE id=$session_id");
        $msg = "Live session deleted successfully.";
        $msg_type = 'warning';

    // OTHER MODULE ACTIONS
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

// ─── Safely ensure status columns exist in pre-existing tables ────────────────
$res_courses = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_courses` LIKE 'status'");
if ($res_courses && mysqli_num_rows($res_courses) == 0) {
    mysqli_query($conn, "ALTER TABLE `udemy_courses` ADD COLUMN `status` VARCHAR(50) DEFAULT 'pending'");
    mysqli_query($conn, "UPDATE `udemy_courses` SET `status` = 'approved'");
}

$res_users = mysqli_query($conn, "SHOW COLUMNS FROM `udemy_users` LIKE 'status'");
if ($res_users && mysqli_num_rows($res_users) == 0) {
    mysqli_query($conn, "ALTER TABLE `udemy_users` ADD COLUMN `status` VARCHAR(20) DEFAULT 'active'");
}

// ─── Automated Actions Engine ──────────────────────────────────────────────────
if(isset($_POST['action']) && $_POST['action']=="change_trainer_status"){
    $trainer_id = (int)$_POST['trainer_id'];
    $status = (int)$_POST['status'];
    mysqli_query($conn,"UPDATE udemy_trainer_profiles SET is_verified='$status' WHERE id='$trainer_id'");
    header("Location: udemy_admin.php#trainers");
    exit();
}

// Auto-approve pending Trainers & Faculty profiles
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

// Fetch Auto logs
$auto_logs_q = mysqli_query($conn, "SELECT * FROM udemy_auto_actions_log ORDER BY created_at DESC LIMIT 50");
$all_auto_logs = [];
if ($auto_logs_q) {
    while ($r = mysqli_fetch_assoc($auto_logs_q)) {
        $all_auto_logs[] = $r;
    }
}

// Fetch Edit Trainer Data if requested
$edit_trainer_data = null;
if (isset($_GET['edit_trainer_id'])) {
    $et_id = intval($_GET['edit_trainer_id']);
    $et_q = mysqli_query($conn, "SELECT tp.id AS training_id, tp.user_id, u.name, u.email, tp.college_name, tp.department, tp.experience_years, tp.skills 
                                 FROM udemy_trainer_profiles tp 
                                 INNER JOIN udemy_users u ON u.id = tp.user_id 
                                 WHERE tp.id = $et_id");
    if ($et_q && mysqli_num_rows($et_q) > 0) {
        $edit_trainer_data = mysqli_fetch_assoc($et_q);
    }
}

// Fetch Edit Student Data if requested
$edit_student_data = null;
if (isset($_GET['edit_student_id'])) {
    $es_id = intval($_GET['edit_student_id']);
    $es_q = mysqli_query($conn, "SELECT u.id AS user_id, u.name, u.email, t.id AS training_id, t.skills_required, t.mode, t.assigned_trainer_id 
                                 FROM udemy_student_training t 
                                 INNER JOIN udemy_users u ON u.id = t.user_id 
                                 WHERE t.id = $es_id");
    if ($es_q && mysqli_num_rows($es_q) > 0) {
        $edit_student_data = mysqli_fetch_assoc($es_q);
    }
}

// Fetch Edit Corporate Data if requested
$edit_corporate_data = null;
if (isset($_GET['edit_corporate_id'])) {
    $ec_id = intval($_GET['edit_corporate_id']);
    $ec_q = mysqli_query($conn, "SELECT c.user_id, c.email, c.company_name, c.industry, c.company_size, c.contact_person, c.phone, c.website, c.address, u.title, u.duration_hours, u.assigned_trainer_id, u.amount, u.preferred_date, u.class_status 
                                 FROM udemy_corporate_profiles c 
                                 LEFT JOIN udemy_corp_online_classes u ON u.user_id = c.user_id 
                                 WHERE c.user_id = $ec_id");
    if ($ec_q && mysqli_num_rows($ec_q) > 0) {
        $edit_corporate_data = mysqli_fetch_assoc($ec_q);
    }
}

// Fetch Edit Employee Data if requested
$edit_employee_data = null;
if (isset($_GET['edit_employee_id'])) {
    $ee_id = intval($_GET['edit_employee_id']);
    $ee_q = mysqli_query($conn, "SELECT * FROM udemy_employees WHERE id = $ee_id");
    if ($ee_q && mysqli_num_rows($ee_q) > 0) {
        $edit_employee_data = mysqli_fetch_assoc($ee_q);
    }
}

// Fetch Edit Course Data if requested
$edit_course_data = null;
if (isset($_GET['edit_course_id'])) {
    $ec_id = intval($_GET['edit_course_id']);
    $ec_q = mysqli_query($conn, "SELECT c.id, c.title, c.level, c.category_id, c.price, c.rating, v.duration, v.sort_order, c.created_at, c.status, v.section_name, v.lesson_title, v.video_file, c.subtitle, c.description, cat.name AS category_name, u.name AS instructor_name 
                                 FROM udemy_courses c 
                                 LEFT JOIN udemy_course_videos v ON c.id = v.course_id 
                                 LEFT JOIN udemy_categories cat ON c.category_id = cat.id 
                                 LEFT JOIN udemy_users u ON c.instructor_id = u.id 
                                 WHERE c.id = $ec_id");
    if ($ec_q && mysqli_num_rows($ec_q) > 0) {
        $edit_course_data = mysqli_fetch_assoc($ec_q);
    }
}

// Fetch Edit Training Request Data if requested
$edit_training_data = null;
if (isset($_GET['edit_training_id'])) {
    $et_id = intval($_GET['edit_training_id']);
    $et_q = mysqli_query($conn, "SELECT u.id, u.user_id, c.company_name, u.title, u.assigned_trainer_id, u.preferred_date, u.preferred_time, u.participants, u.duration_hours, u.amount, u.class_status 
                                 FROM udemy_corp_online_classes u 
                                 LEFT JOIN udemy_corporate_profiles c ON u.user_id = c.user_id 
                                 WHERE u.id = $et_id");
    if ($et_q && mysqli_num_rows($et_q) > 0) {
        $edit_training_data = mysqli_fetch_assoc($et_q);
    }
}

// Fetch Edit Live Session Data if requested
$edit_session_data = null;
if (isset($_GET['edit_session_id'])) {
    $es_id = intval($_GET['edit_session_id']);
    $es_q = mysqli_query($conn, "SELECT st.*, s.name AS student_name, s.email 
                                 FROM udemy_student_training st 
                                 LEFT JOIN udemy_users s ON s.id = st.user_id 
                                 WHERE st.id = $es_id");
    if ($es_q && mysqli_num_rows($es_q) > 0) {
        $edit_session_data = mysqli_fetch_assoc($es_q);
    }
}

// ─── Fetch Data ───────────────────────────────────────────────────────────────
$total_users      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_users"))['c'] ?? 0;
$total_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_users WHERE role='student'"))['c'] ?? 0;
$total_trainers   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_trainer_profiles WHERE is_verified=1"))['c'] ?? 0;
$pending_trainers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_trainer_profiles WHERE is_verified=0"))['c'] ?? 0;
$total_corporates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_corporate_profiles"))['c'] ?? 0;
$total_courses    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_courses"))['c'] ?? 0;
$pending_courses  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_courses WHERE status='pending'"))['c'] ?? 0;
$total_sessions   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_training_sessions"))['c'] ?? 0;
$total_certs      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_certificates"))['c'] ?? 0;
$total_notifs     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_notifications"))['c'] ?? 0;
$total_employees  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM udemy_employees"))['c'] ?? 0;

$q = mysqli_query($conn, "SELECT tp.*, u.name, u.email FROM udemy_trainer_profiles tp LEFT JOIN udemy_users u ON u.id=tp.user_id ORDER BY tp.created_at DESC");
$all_trainers = [];
while ($r = mysqli_fetch_assoc($q)) $all_trainers[] = $r;

$q = mysqli_query($conn, "SELECT u.id AS user_id, u.name, u.email, u.created_at, u.status, t.id AS training_id, t.skills_required, t.mode, t.assigned_trainer_id FROM udemy_users u LEFT JOIN udemy_student_training t ON u.id = t.user_id WHERE u.role='student' ORDER BY u.id DESC");
$all_students = [];
while($r = mysqli_fetch_assoc($q)){ $all_students[] = $r; }

$q = mysqli_query($conn, "SELECT c.user_id, c.email, c.company_name, c.industry, c.company_size, c.contact_person, c.phone, c.website, c.address, u.id AS class_id, u.title, u.duration_hours, u.assigned_trainer_id, u.amount, u.preferred_date, u.class_status FROM udemy_corporate_profiles c LEFT JOIN udemy_corp_online_classes u ON u.user_id = c.user_id ORDER BY c.user_id DESC");
$all_corp = [];
while($r = mysqli_fetch_assoc($q)){ $all_corp[] = $r; }

$q = mysqli_query($conn, "SELECT c.id, c.title, c.subtitle, c.description, v.video_file, v.section_name, v.lesson_title, c.level, c.price, c.rating, v.duration, v.sort_order, c.created_at, c.status, u.name AS instructor_name, cat.name AS category_name FROM udemy_courses c LEFT JOIN udemy_course_videos v ON c.id = v.course_id LEFT JOIN udemy_users u ON c.instructor_id = u.id LEFT JOIN udemy_categories cat ON c.category_id = cat.id ORDER BY c.created_at DESC");
$all_courses = [];
while($r = mysqli_fetch_assoc($q)){ $all_courses[] = $r; }

$q = mysqli_query($conn, "SELECT * FROM udemy_categories ORDER BY name");
$all_categories = [];
while($r = mysqli_fetch_assoc($q)){ $all_categories[] = $r; }

$q = mysqli_query($conn, "SELECT ts.*, u.name as company_name FROM udemy_corp_online_classes ts LEFT JOIN udemy_users u ON u.id=ts.user_id ORDER BY ts.preferred_date DESC");
$all_corp_online = [];
while ($r = mysqli_fetch_assoc($q)) $all_corp_online[] = $r;

$q = mysqli_query($conn, "SELECT st.*, s.name AS student_name, s.email, t.name AS trainer_name FROM udemy_student_training st LEFT JOIN udemy_users s ON s.id = st.user_id LEFT JOIN udemy_users t ON t.id = st.assigned_trainer_id ORDER BY st.preferred_date DESC");
$all_sessions = [];
while ($r = mysqli_fetch_assoc($q)) { $all_sessions[] = $r; }

$q = mysqli_query($conn, "SELECT cert.*, u.name, u.email FROM udemy_certificates cert LEFT JOIN udemy_users u ON u.id=cert.user_id ORDER BY cert.issued_at DESC");
$all_certs = [];
while ($r = mysqli_fetch_assoc($q)) $all_certs[] = $r;

$q = mysqli_query($conn, "SELECT * FROM udemy_notifications ORDER BY created_at DESC LIMIT 50");
$all_notifs = [];
while ($r = mysqli_fetch_assoc($q)) $all_notifs[] = $r;

$q = mysqli_query($conn, "SELECT * FROM udemy_employees ORDER BY id DESC");
$all_employees = [];
while ($r = mysqli_fetch_assoc($q)) $all_employees[] = $r;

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
.sb-submenu{display:none;margin-left:18px;}
.sb-submenu .sb-item{padding:8px 15px;font-size:13px;}
.rotate{transform:rotate(180deg);transition:.3s;}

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

/* STATUS SELECT */
.status-select{width:120px;padding:6px 10px;border-radius:8px;background:#1f2937;color:#fff;border:1px solid #444;cursor:pointer;}
.status-select:hover{border-color:#6366f1;}
.status-select:focus{outline:none;}

.btn-add-trainer{display:inline-flex;align-items:center;gap:10px;padding:10px 20px;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;text-decoration:none;font-size:14px;font-weight:600;border-radius:10px;transition:all .3s ease;cursor:pointer;border:none;}
.btn-add-trainer:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(79,70,229,0.3);color:#fff;}

.action-icon{width:36px;height:36px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;transition:.3s;color:#fff;font-size:14px;border:none;cursor:pointer;}
.action-icon.edit{background:#2563eb;}
.action-icon.edit:hover{background:#1d4ed8;transform:translateY(-2px);}
.action-icon.video{background:#7c3aed;}
.action-icon.video:hover{background:#6d28d9;transform:translateY(-2px);}
.action-icon.delete{background:#dc2626;}
.action-icon.delete:hover{background:#b91c1c;transform:translateY(-2px);}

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

  <!-- EMPLOYEE DROPDOWN -->
  <!-- <a class="sb-item" href="#" onclick="toggleEmployeeMenu(event)">
      <span><i class="fa fa-users"></i> Employee</span>
      <i class="fa fa-chevron-down" id="employeeArrow"></i>
  </a> -->
  <!-- <div id="employeeMenu" class="sb-submenu"> -->
      <!-- <a class="sb-item sub-item" onclick="switchTab('emp_add')" href="#emp_add">
          <i class="fa fa-user-plus"></i> Add Employee
      </a> -->
      <a class="sb-item" onclick="switchTab('emp_list')" href="#emp_list">
          <i class="fa fa-users"></i> Employee
      </a>
  <!-- </div> -->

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
      ['Employees','#00c6ff','fas fa-users-gear',$total_employees,'Staff members'],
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
</div>

<!-- ═══ TAB 2: TRAINERS ═══ -->
<div class="tab-panel" id="tab-trainers">
  <div class="ptitle"><h1><i class="fas fa-chalkboard-teacher" style="color:#43e97b"></i> Manage Trainers & College Staff</h1><p>Review, verify and manage trainer status.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>All Trainer Applications</h3><p><?=count($all_trainers)?> records</p></div>
      <div style="display:flex;gap:12px;align-items:center;">
        <button onclick="switchTab('trainer_add')" class="btn-add-trainer"><i class="fa-solid fa-user-plus"></i> Add Trainer</button>
        <div class="srch"><i class="fas fa-search"></i><input type="text" id="tsearch" placeholder="Search trainer..." onkeyup="filterTable('tsearch','ttable')"></div>
      </div>
    </div>
    <div class="tw">
      <table id="ttable">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>College</th><th>Dept.</th><th>Exp.</th><th>Skills</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($all_trainers)): ?>
          <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:28px">No trainer applications yet.</td></tr>
        <?php else: foreach($all_trainers as $i=>$t): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($t['name'])?></strong></td>
            <td style="font-size:.78rem"><?=htmlspecialchars($t['email'])?></td>
            <td><?=htmlspecialchars($t['college_name'])?></td>
            <td><?=htmlspecialchars($t['department'])?></td>
            <td><?=$t['experience_years']?> yrs</td>
            <td style="max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="<?=htmlspecialchars($t['skills'])?>"><?=htmlspecialchars(substr($t['skills'],0,40)).(strlen($t['skills'])>40?'…':'')?></td>
            <td>
              <form method="POST">
                <input type="hidden" name="action" value="change_trainer_status">
                <input type="hidden" name="trainer_id" value="<?=$t['id']?>">
                <select name="status" onchange="this.form.submit()" class="status-select">
                  <option value="0" <?=$t['is_verified']==0?'selected':'';?>>Pending</option>
                  <option value="1" <?=$t['is_verified']==1?'selected':'';?>>Verified</option>
                  <option value="2" <?=$t['is_verified']==2?'selected':'';?>>Rejected</option>
                </select>
              </form>
            </td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="udemy_admin.php?edit_trainer_id=<?=$t['id']?>#trainer_edit" onclick="switchTab('trainer_edit')" class="action-icon edit" title="Edit Trainer"><i class="fas fa-pen"></i></a>
                <form method="POST" action="udemy_admin.php#trainers" style="display:inline;" onsubmit="return confirm('Delete this trainer profile?');">
                  <input type="hidden" name="action" value="delete_trainer">
                  <input type="hidden" name="trainer_id" value="<?=$t['id']?>">
                  <button type="submit" class="action-icon delete" title="Delete Trainer"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB: ADD TRAINER ═══ -->
<div class="tab-panel" id="tab-trainer_add">
  <div class="ptitle">
    <h1><i class="fa-solid fa-user-plus" style="color:#43e97b"></i> Add New Trainer</h1>
    <p>Register a new faculty or expert trainer profile.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Trainer Registration Form</h3><p>Enter trainer account & profile details</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('trainers')"><i class="fa fa-list"></i> View Trainer List</button>
    </div>
    <div style="padding:22px">
      <form method="POST" action="udemy_admin.php#trainers">
        <input type="hidden" name="action" value="add_trainer">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" required placeholder="Dr. Jane Smith"></div>
          <div class="fg"><label>Email Address *</label><input type="email" name="email" required placeholder="jane@college.edu"></div>
          <div class="fg"><label>Password</label><input type="password" name="password" placeholder="Defaults to 123456 if empty"></div>
          <div class="fg"><label>College / Institution Name</label><input type="text" name="college_name" placeholder="Stanford University"></div>
          <div class="fg"><label>Department</label><input type="text" name="department" placeholder="Computer Science"></div>
          <div class="fg"><label>Experience (Years)</label><input type="number" name="experience_years" placeholder="5"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Skills (comma separated)</label><textarea name="skills" placeholder="Python, Machine Learning, Data Science"></textarea></div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Trainer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT TRAINER ═══ -->
<div class="tab-panel" id="tab-trainer_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#2563eb"></i> Edit Trainer Profile</h1>
    <p>Update trainer details and faculty credentials.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Update Trainer Information</h3><p>Modify trainer details below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('trainers')"><i class="fa fa-list"></i> Back to Trainers</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_trainer_data): ?>
      <form method="POST" action="udemy_admin.php#trainers">
        <input type="hidden" name="action" value="update_trainer">
        <input type="hidden" name="trainer_id" value="<?=$edit_trainer_data['training_id']?>">
        <input type="hidden" name="user_id" value="<?=$edit_trainer_data['user_id']?>">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" value="<?=htmlspecialchars($edit_trainer_data['name'])?>" required></div>
          <div class="fg"><label>Email Address *</label><input type="email" name="email" value="<?=htmlspecialchars($edit_trainer_data['email'])?>" required></div>
          <div class="fg"><label>College Name</label><input type="text" name="college_name" value="<?=htmlspecialchars($edit_trainer_data['college_name'])?>"></div>
          <div class="fg"><label>Department</label><input type="text" name="department" value="<?=htmlspecialchars($edit_trainer_data['department'])?>"></div>
          <div class="fg"><label>Experience (Years)</label><input type="number" name="experience_years" value="<?=$edit_trainer_data['experience_years']?>"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Skills</label><textarea name="skills"><?=htmlspecialchars($edit_trainer_data['skills'])?></textarea></div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Trainer</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No trainer selected for editing. Please click "Edit" on a trainer in the <a href="#trainers" onclick="switchTab('trainers')" style="color:var(--accent);text-decoration:underline;">Trainers List</a>.</p>
      <?php endif; ?>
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
        <button onclick="switchTab('student_add')" class="btn-add-trainer"><i class="fa-solid fa-user-plus"></i> Add Student</button>
        <div class="srch"><i class="fas fa-search"></i><input type="text" id="ssearch" placeholder="Search student..." onkeyup="filterTable('ssearch','stable')"/></div>
      </div>
    </div>
    <div class="tw">
      <table id="stable">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Registered</th><th>Skill Required</th><th>Mode</th><th>Assigned Trainer</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($all_students)): ?>
          <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:28px">No students yet.</td></tr>
        <?php else: foreach($all_students as $i=>$s):
          $st = $s['status']??'active';
          $sb = $st==='active'?'<span class="bx bx-g"><i class="fas fa-circle" style="font-size:.55rem"></i> Active</span>':'<span class="bx bx-r"><i class="fas fa-ban"></i> Suspended</span>';
        ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($s['name'])?></strong></td>
            <td><?=htmlspecialchars($s['email'])?></td>
            <td><?=date('M d, Y',strtotime($s['created_at']??'now'))?></td>
            <td><?=htmlspecialchars($s['skills_required'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['mode'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['assigned_trainer_id'] ?? '-')?></td>
            <td><?=$sb?></td>
            <td>
              <div style="display:flex;align-items:center;gap:6px;">
                <form method="POST" style="margin:0;">
                  <input type="hidden" name="action" value="toggle_student">
                  <input type="hidden" name="student_id" value="<?=$s['user_id']?>">
                  <input type="hidden" name="cur_status" value="<?=$st?>">
                  <button class="btn btn-sm <?=$st=='active'?'btn-danger':'btn-success'?>">
                    <i class="fas fa-<?=$st=='active'?'ban':'check'?>"></i>
                    <?=$st=='active'?'Suspend':'Activate'?>
                  </button>
                </form>
                <?php if (!empty($s['training_id'])): ?>
                  <a href="udemy_admin.php?edit_student_id=<?=$s['training_id']?>#student_edit" onclick="switchTab('student_edit')" class="action-icon edit" title="Edit Student"><i class="fas fa-pen"></i></a>
                  <form method="POST" action="udemy_admin.php#students" style="display:inline;" onsubmit="return confirm('Delete student profile?');">
                    <input type="hidden" name="action" value="delete_student">
                    <input type="hidden" name="training_id" value="<?=$s['training_id']?>">
                    <button type="submit" class="action-icon delete" title="Delete Student"><i class="fas fa-trash"></i></button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB: ADD STUDENT ═══ -->
<div class="tab-panel" id="tab-student_add">
  <div class="ptitle">
    <h1><i class="fa-solid fa-user-plus" style="color:#6c63ff"></i> Add New Student</h1>
    <p>Create a student account for the training portal.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Student Account Details</h3><p>Enter profile information below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('students')"><i class="fa fa-list"></i> View Student List</button>
    </div>
    <div style="padding:22px">
      <form method="POST" action="udemy_admin.php#students">
        <input type="hidden" name="action" value="add_student">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" required placeholder="Enter student name"></div>
          <div class="fg"><label>Email Address *</label><input type="email" name="email" required placeholder="Enter student email"></div>
          <div class="fg"><label>Password *</label><input type="password" name="password" required placeholder="Enter password"></div>
          <div class="fg"><label>Role</label><input type="text" value="Student" readonly></div>
          <div class="fg"><label>Status</label>
            <select name="status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="fg"><label>Email Verified</label>
            <select name="email_verified">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Add Student</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT STUDENT ═══ -->
<div class="tab-panel" id="tab-student_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#2563eb"></i> Edit Student Profile</h1>
    <p>Update student training details and account profile.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Update Student Information</h3><p>Modify student records below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('students')"><i class="fa fa-list"></i> Back to Students</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_student_data): ?>
      <form method="POST" action="udemy_admin.php#students">
        <input type="hidden" name="action" value="update_student">
        <input type="hidden" name="user_id" value="<?=$edit_student_data['user_id']?>">
        <input type="hidden" name="training_id" value="<?=$edit_student_data['training_id']?>">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" value="<?=htmlspecialchars($edit_student_data['name'])?>" required></div>
          <div class="fg"><label>Email Address *</label><input type="email" name="email" value="<?=htmlspecialchars($edit_student_data['email'])?>" required></div>
          <div class="fg"><label>Skill Required</label><input type="text" name="skills_required" value="<?=htmlspecialchars($edit_student_data['skills_required'])?>"></div>
          <div class="fg"><label>Mode</label>
            <select name="mode">
              <option value="Online" <?=$edit_student_data['mode']=='Online'?'selected':''?>>Online</option>
              <option value="Offline" <?=$edit_student_data['mode']=='Offline'?'selected':''?>>Offline</option>
              <option value="Hybrid" <?=$edit_student_data['mode']=='Hybrid'?'selected':''?>>Hybrid</option>
            </select>
          </div>
          <div class="fg"><label>Assigned Trainer ID</label><input type="number" name="assigned_trainer_id" value="<?=$edit_student_data['assigned_trainer_id']?>"></div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Student</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No student selected for editing. Please click "Edit" on a student in the <a href="#students" onclick="switchTab('students')" style="color:var(--accent);text-decoration:underline;">Students List</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB 4: CORPORATE ═══ -->
<div class="tab-panel" id="tab-corporate">
  <div class="ptitle"><h1><i class="fas fa-building" style="color:#f7971e"></i> Corporate Clients</h1><p>All incoming corporate training requests and profiles.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Training Opportunities</h3><p><?=count($all_corp)?> requests</p></div>
      <div style="display:flex;gap:12px;align-items:center;">
        <button onclick="switchTab('corporate_add')" class="btn-add-trainer"><i class="fa-solid fa-user-plus"></i> Add Corporate</button>
        <div class="srch"><i class="fas fa-search"></i><input type="text" id="csearch" placeholder="Search company..." onkeyup="filterTable('csearch','ctable')"/></div>
      </div>
    </div>
    <div class="tw">
      <table id="ctable">
        <thead><tr><th>#</th><th>Company</th><th>Email</th><th>Industry</th><th>Size</th><th>HR Name</th><th>Phone</th><th>Website</th><th>Program</th><th>Duration</th><th>Trainer ID</th><th>Budget</th><th>Deadline</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if(empty($all_corp)): ?>
          <tr><td colspan="15" style="text-align:center;color:var(--muted);padding:28px">No corporate requests yet.</td></tr>
        <?php else: foreach($all_corp as $i=>$c): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['company_name'])?></strong></td>
            <td><?=htmlspecialchars($c['email'])?></td>
            <td><?=htmlspecialchars($c['industry'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['company_size'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['contact_person'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['phone'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['website'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['title'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['duration_hours'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['assigned_trainer_id'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['amount'] ?? '-')?></td>
            <td><?=!empty($c['preferred_date']) ? date('M d, Y',strtotime($c['preferred_date'])) : '-'?></td>
            <td><span class="bx bx-g"><?=ucfirst($c['class_status'] ?? 'Active')?></span></td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="udemy_admin.php?edit_corporate_id=<?=$c['user_id']?>#corporate_edit" onclick="switchTab('corporate_edit')" class="action-icon edit" title="Edit Corporate"><i class="fas fa-pen"></i></a>
                <form method="POST" action="udemy_admin.php#corporate" style="display:inline;" onsubmit="return confirm('Delete client profile?');">
                  <input type="hidden" name="action" value="delete_corporate">
                  <input type="hidden" name="corporate_id" value="<?=$c['user_id']?>">
                  <button type="submit" class="action-icon delete" title="Delete Corporate"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB: ADD CORPORATE ═══ -->
<div class="tab-panel" id="tab-corporate_add">
  <div class="ptitle">
    <h1><i class="fa-solid fa-user-plus" style="color:#f7971e"></i> Add Corporate Account</h1>
    <p>Create a new corporate client account & company profile.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Corporate Account Details</h3><p>Fill in company details below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('corporate')"><i class="fa fa-list"></i> View Corporate List</button>
    </div>
    <div style="padding:22px">
      <form method="POST" action="udemy_admin.php#corporate">
        <input type="hidden" name="action" value="add_corporate">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" required placeholder="Enter contact name"></div>
          <div class="fg"><label>Company Name *</label><input type="text" name="company_name" required placeholder="ABC Pvt Ltd"></div>
          <div class="fg"><label>Official Email *</label><input type="email" name="email" required placeholder="company@gmail.com"></div>
          <div class="fg"><label>Password *</label><input type="password" name="password" required placeholder="Password"></div>
          <div class="fg"><label>Industry</label>
            <select name="industry">
              <option value="">Select Industry</option>
              <option>IT & Software</option>
              <option>Finance</option>
              <option>Healthcare</option>
              <option>Education</option>
              <option>Manufacturing</option>
              <option>Retail</option>
            </select>
          </div>
          <div class="fg"><label>Company Size</label>
            <select name="company_size">
              <option>1-50 Employees</option>
              <option>51-200 Employees</option>
              <option>201-500 Employees</option>
              <option>501-1000 Employees</option>
              <option>1000+ Employees</option>
            </select>
          </div>
          <div class="fg"><label>Contact Person</label><input type="text" name="contact_person" placeholder="HR Manager / Contact Person"></div>
          <div class="fg"><label>Phone Number</label><input type="text" name="phone" placeholder="+123456789"></div>
          <div class="fg"><label>GST Number</label><input type="text" name="gst_number" placeholder="GST IN"></div>
          <div class="fg"><label>Website</label><input type="url" name="website" placeholder="https://example.com"></div>
          <div class="fg"><label>Status</label>
            <select name="status">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="fg"><label>Email Verified</label>
            <select name="email_verified">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
          </div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Company Address</label><textarea name="address" placeholder="Enter Company Address"></textarea></div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-building"></i> Save Corporate Account</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT CORPORATE ═══ -->
<div class="tab-panel" id="tab-corporate_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#2563eb"></i> Edit Corporate Client</h1>
    <p>Update company profile and corporate training class details.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Update Corporate Information</h3><p>Modify company details below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('corporate')"><i class="fa fa-list"></i> Back to Corporate List</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_corporate_data): ?>
      <form method="POST" action="udemy_admin.php#corporate">
        <input type="hidden" name="action" value="update_corporate">
        <input type="hidden" name="user_id" value="<?=$edit_corporate_data['user_id']?>">
        <div class="fgrid">
          <div class="fg"><label>Company Name *</label><input type="text" name="company_name" value="<?=htmlspecialchars($edit_corporate_data['company_name'])?>" required></div>
          <div class="fg"><label>Official Email *</label><input type="email" name="email" value="<?=htmlspecialchars($edit_corporate_data['email'])?>" required></div>
          <div class="fg"><label>Industry</label><input type="text" name="industry" value="<?=htmlspecialchars($edit_corporate_data['industry'])?>"></div>
          <div class="fg"><label>Company Size</label><input type="text" name="company_size" value="<?=htmlspecialchars($edit_corporate_data['company_size'])?>"></div>
          <div class="fg"><label>Contact Person</label><input type="text" name="contact_person" value="<?=htmlspecialchars($edit_corporate_data['contact_person'])?>"></div>
          <div class="fg"><label>Phone Number</label><input type="text" name="phone" value="<?=htmlspecialchars($edit_corporate_data['phone'])?>"></div>
          <div class="fg"><label>Website</label><input type="text" name="website" value="<?=htmlspecialchars($edit_corporate_data['website'])?>"></div>
          <div class="fg"><label>Course Title</label><input type="text" name="title" value="<?=htmlspecialchars($edit_corporate_data['title'] ?? '')?>"></div>
          <div class="fg"><label>Duration (Hours)</label><input type="number" name="duration_hours" value="<?=$edit_corporate_data['duration_hours'] ?? 0?>"></div>
          <div class="fg"><label>Assigned Trainer ID</label><input type="number" name="assigned_trainer_id" value="<?=$edit_corporate_data['assigned_trainer_id'] ?? ''?>"></div>
          <div class="fg"><label>Amount</label><input type="number" step="0.01" name="amount" value="<?=$edit_corporate_data['amount'] ?? 0?>"></div>
          <div class="fg"><label>Preferred Date</label><input type="date" name="preferred_date" value="<?=$edit_corporate_data['preferred_date'] ?? ''?>"></div>
          <div class="fg"><label>Class Status</label>
            <select name="class_status">
              <option value="Pending" <?=($edit_corporate_data['class_status']??'')=="Pending"?"selected":""?>>Pending</option>
              <option value="Approved" <?=($edit_corporate_data['class_status']??'')=="Approved"?"selected":""?>>Approved</option>
              <option value="Completed" <?=($edit_corporate_data['class_status']??'')=="Completed"?"selected":""?>>Completed</option>
              <option value="Rejected" <?=($edit_corporate_data['class_status']??'')=="Rejected"?"selected":""?>>Rejected</option>
            </select>
          </div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Address</label><textarea name="address"><?=htmlspecialchars($edit_corporate_data['address'])?></textarea></div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Corporate Profile</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No corporate client selected for editing. Please click "Edit" on a client in the <a href="#corporate" onclick="switchTab('corporate')" style="color:var(--accent);text-decoration:underline;">Corporate List</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB: ADD EMPLOYEE ═══ -->
<div class="tab-panel" id="tab-emp_add">
  <div class="ptitle">
    <h1><i class="fa-solid fa-user-plus" style="color:#a855f7"></i> Add New Employee</h1>
    <p>Create a teaching or non-teaching employee profile.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Employee Form</h3><p>Fill in all details below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('emp_list')"><i class="fa fa-list"></i> View Employee List</button>
    </div>
    <div style="padding:22px">
      <form method="POST" action="udemy_admin.php#emp_list">
        <input type="hidden" name="action" value="save_employee">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" required placeholder="John Doe"></div>
          <div class="fg"><label>Email Address</label><input type="email" name="email" placeholder="john@example.com"></div>
          <div class="fg"><label>Mobile Number</label><input type="text" name="mobile" placeholder="+123456789"></div>
          <div class="fg"><label>Gender</label>
            <select name="gender">
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="fg"><label>Date of Birth</label><input type="date" name="dob"></div>
          <div class="fg"><label>Department</label><input type="text" name="department" placeholder="Computer Science"></div>
          <div class="fg"><label>Designation</label><input type="text" name="designation" placeholder="Assistant Professor"></div>
          <div class="fg"><label>Employee Type</label>
            <select name="employee_type">
              <option value="Teaching">Teaching</option>
              <option value="Non-Teaching">Non-Teaching</option>
              <option value="Administration">Administration</option>
              <option value="HR">HR</option>
              <option value="Accounts">Accounts</option>
              <option value="Library">Library</option>
              <option value="Lab Assistant">Lab Assistant</option>
              <option value="Security">Security</option>
              <option value="Office Staff">Office Staff</option>
            </select>
          </div>
          <div class="fg"><label>Qualification</label><input type="text" name="qualification" placeholder="Ph.D / M.Tech"></div>
          <div class="fg"><label>Experience (Years)</label><input type="number" name="experience" placeholder="5"></div>
          <div class="fg"><label>Joining Date</label><input type="date" name="joining_date"></div>
          <div class="fg"><label>Salary (Monthly)</label><input type="number" step="0.01" name="salary" placeholder="50000"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Address</label><textarea name="address" placeholder="Full residential address"></textarea></div>
          <div class="fg"><label>Status</label>
            <select name="status">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Employee</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT EMPLOYEE ═══ -->
<div class="tab-panel" id="tab-emp_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#2563eb"></i> Edit Employee Profile</h1>
    <p>Update staff, teaching, or non-teaching employee details.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Update Employee Information</h3><p>Modify staff details below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('emp_list')"><i class="fa fa-list"></i> Back to Employee List</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_employee_data): ?>
      <form method="POST" action="udemy_admin.php#emp_list">
        <input type="hidden" name="action" value="update_employee">
        <input type="hidden" name="employee_id" value="<?=$edit_employee_data['id']?>">
        <div class="fgrid">
          <div class="fg"><label>Full Name *</label><input type="text" name="name" value="<?=htmlspecialchars($edit_employee_data['name'])?>" required></div>
          <div class="fg"><label>Email Address</label><input type="email" name="email" value="<?=htmlspecialchars($edit_employee_data['email'])?>"></div>
          <div class="fg"><label>Mobile Number</label><input type="text" name="mobile" value="<?=htmlspecialchars($edit_employee_data['mobile'])?>"></div>
          <div class="fg"><label>Gender</label>
            <select name="gender">
              <option value="Male" <?=$edit_employee_data['gender']=="Male"?"selected":""?>>Male</option>
              <option value="Female" <?=$edit_employee_data['gender']=="Female"?"selected":""?>>Female</option>
              <option value="Other" <?=$edit_employee_data['gender']=="Other"?"selected":""?>>Other</option>
            </select>
          </div>
          <div class="fg"><label>Date of Birth</label><input type="date" name="dob" value="<?=$edit_employee_data['dob']?>"></div>
          <div class="fg"><label>Department</label><input type="text" name="department" value="<?=htmlspecialchars($edit_employee_data['department'])?>"></div>
          <div class="fg"><label>Designation</label><input type="text" name="designation" value="<?=htmlspecialchars($edit_employee_data['designation'])?>"></div>
          <div class="fg"><label>Employee Type</label>
            <select name="employee_type">
              <?php
              $types = ["Teaching","Non-Teaching","Administration","HR","Accounts","Library","Lab Assistant","Security","Office Staff"];
              foreach($types as $type){
                  $sel = ($edit_employee_data['employee_type']==$type) ? "selected" : "";
                  echo "<option value='$type' $sel>$type</option>";
              }
              ?>
            </select>
          </div>
          <div class="fg"><label>Qualification</label><input type="text" name="qualification" value="<?=htmlspecialchars($edit_employee_data['qualification'])?>"></div>
          <div class="fg"><label>Experience (Years)</label><input type="number" name="experience" value="<?=$edit_employee_data['experience']?>"></div>
          <div class="fg"><label>Joining Date</label><input type="date" name="joining_date" value="<?=$edit_employee_data['joining_date']?>"></div>
          <div class="fg"><label>Salary (Monthly)</label><input type="number" step="0.01" name="salary" value="<?=$edit_employee_data['salary']?>"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Address</label><textarea name="address"><?=htmlspecialchars($edit_employee_data['address'])?></textarea></div>
          <div class="fg"><label>Status</label>
            <select name="status">
              <option value="Active" <?=$edit_employee_data['status']=="Active"?"selected":""?>>Active</option>
              <option value="Inactive" <?=$edit_employee_data['status']=="Inactive"?"selected":""?>>Inactive</option>
            </select>
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Employee</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No employee selected for editing. Please click "Edit" on an employee in the <a href="#emp_list" onclick="switchTab('emp_list')" style="color:var(--accent);text-decoration:underline;">Employee List</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB: EMPLOYEE LIST ═══ -->
<div class="tab-panel" id="tab-emp_list">
  <div class="ptitle">
    <h1><i class="fa-solid fa-users" style="color:#00c6ff"></i> Employee Management</h1>
    <p>Manage all registered staff, teaching, and non-teaching personnel.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>All Employees</h3><p><?=count($all_employees)?> staff records</p></div>
      <div style="display:flex;gap:12px;align-items:center;">
        <button onclick="switchTab('emp_add')" class="btn-add-trainer"><i class="fa-solid fa-user-plus"></i> Add Employee</button>
        <div class="srch"><i class="fas fa-search"></i><input type="text" id="empsearch" placeholder="Search employee..." onkeyup="filterTable('empsearch','emptable')"/></div>
      </div>
    </div>
    <div class="tw">
      <table id="emptable">
        <thead>
          <tr>
            <th>#</th>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Type</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php if(empty($all_employees)): ?>
          <tr><td colspan="10" style="text-align:center;color:var(--muted);padding:28px">No employees found.</td></tr>
        <?php else: foreach($all_employees as $i=>$r): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($r['employee_code'])?></strong></td>
            <td><?=htmlspecialchars($r['name'])?></td>
            <td><?=htmlspecialchars($r['department'])?></td>
            <td><?=htmlspecialchars($r['designation'])?></td>
            <td><span class="bx bx-p"><?=htmlspecialchars($r['employee_type'])?></span></td>
            <td><?=htmlspecialchars($r['email'])?></td>
            <td><?=htmlspecialchars($r['mobile'])?></td>
            <td>
              <?php if(($r['status']??'Active') === 'Active'): ?>
                <span class="bx bx-g">Active</span>
              <?php else: ?>
                <span class="bx bx-r">Inactive</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="udemy_admin.php?edit_employee_id=<?=$r['id']?>#emp_edit" onclick="switchTab('emp_edit')" class="action-icon edit" title="Edit Employee"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" action="udemy_admin.php#emp_list" style="display:inline;" onsubmit="return confirm('Delete this employee?');">
                  <input type="hidden" name="action" value="delete_employee">
                  <input type="hidden" name="employee_id" value="<?=$r['id']?>">
                  <button type="submit" class="action-icon delete" title="Delete Employee"><i class="fa-solid fa-trash"></i></button>
                </form>
              </div>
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
  <div class="ptitle"><h1><i class="fas fa-book-open" style="color:#a855f7"></i> Course Approvals & Management</h1><p>Review, create, and edit instructor-submitted courses.</p></div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>All Courses</h3><p><?=count($all_courses)?> total · <?=$pending_courses?> pending</p></div>
      <div style="display:flex;gap:12px;align-items:center;">
        <button onclick="switchTab('course_add')" class="btn-add-trainer"><i class="fa-solid fa-plus"></i> Create Course</button>
        <button onclick="switchTab('course_video_add')" class="btn-add-trainer" style="background:linear-gradient(135deg,#7c3aed,#9333ea)"><i class="fa-solid fa-video"></i> Add Video</button>
        <div class="srch"><i class="fas fa-search"></i><input type="text" id="crsearch" placeholder="Search course..." onkeyup="filterTable('crsearch','crtable')"/></div>
      </div>
    </div>
    <div class="tw">
      <table id="crtable">
        <thead><tr><th>#</th><th>Title</th><th>Instructor</th><th>Video</th><th>Subtitle</th><th>Description</th><th>Section</th><th>Lesson</th><th>Level</th><th>Category</th><th>Price</th><th>Rating</th><th>Duration</th><th>Sort</th><th>Submitted</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if(empty($all_courses)): ?>
          <tr><td colspan="17" style="text-align:center;color:var(--muted);padding:28px">No courses found.</td></tr>
        <?php else: foreach($all_courses as $i => $c): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['title'])?></strong></td>
            <td><?=htmlspecialchars($c['instructor_name'] ?? '-')?></td>
            <td>
              <?php if(!empty($c['video_file'])): ?>
                <video width="120" controls style="border-radius:6px;">
                  <source src="uploads/course/videos/<?=htmlspecialchars($c['video_file'])?>" type="video/mp4">
                </video>
              <?php else: ?>
                <span style="color:var(--muted)">No Video</span>
              <?php endif; ?>
            </td>
            <td><?=htmlspecialchars($c['subtitle'] ?? '-')?></td>
            <td style="max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="<?=htmlspecialchars($c['description']??'')?>"><?=htmlspecialchars(substr($c['description']??'',0,30)).(strlen($c['description']??'')>30?'…':'')?></td>
            <td><?=htmlspecialchars($c['section_name'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['lesson_title'] ?? '-')?></td>
            <td><span class="bx bx-p"><?=htmlspecialchars($c['level'] ?? 'Beginner')?></span></td>
            <td><?=htmlspecialchars($c['category_name'] ?? '-')?></td>
            <td>₹<?=number_format($c['price'],2)?></td>
            <td><?=htmlspecialchars($c['rating'] ?? '0.0')?></td>
            <td><?=htmlspecialchars($c['duration'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['sort_order'] ?? '1')?></td>
            <td><?=date("d M Y",strtotime($c['created_at']))?></td>
            <td>
              <form method="POST" style="margin:0;">
                <input type="hidden" name="action" value="course_status">
                <input type="hidden" name="course_id" value="<?=$c['id']?>">
                <select name="status" class="status-select" onchange="this.form.submit()">
                  <option value="pending" <?=strtolower($c['status'])=='pending'?'selected':''?>>Pending</option>
                  <option value="approved" <?=strtolower($c['status'])=='approved'?'selected':''?>>Approved</option>
                  <option value="rejected" <?=strtolower($c['status'])=='rejected'?'selected':''?>>Rejected</option>
                </select>
              </form>
            </td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="udemy_admin.php?edit_course_id=<?=$c['id']?>#course_edit" onclick="switchTab('course_edit')" class="action-icon edit" title="Edit Course"><i class="fas fa-pen"></i></a>
                <a href="udemy_admin.php?add_video_course_id=<?=$c['id']?>#course_video_add" onclick="switchTab('course_video_add')" class="action-icon video" title="Add Video Lesson"><i class="fas fa-video"></i></a>
                <form method="POST" action="udemy_admin.php#courses" style="display:inline;" onsubmit="return confirm('Delete course?');">
                  <input type="hidden" name="action" value="delete_course">
                  <input type="hidden" name="course_id" value="<?=$c['id']?>">
                  <button type="submit" class="action-icon delete" title="Delete Course"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB: ADD COURSE ═══ -->
<div class="tab-panel" id="tab-course_add">
  <div class="ptitle">
    <h1><i class="fa-solid fa-book" style="color:#a855f7"></i> Create New Course</h1>
    <p>Fill in details to register a new platform course.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Course Details</h3><p>Enter information below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('courses')"><i class="fa fa-list"></i> View Course List</button>
    </div>
    <div style="padding:22px">
      <form method="POST" action="udemy_admin.php#courses" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save_course">
        <div class="fgrid">
          <div class="fg"><label>Course Title *</label><input type="text" name="title" required placeholder="e.g. Master Python Programming"></div>
          <div class="fg"><label>Subtitle *</label><input type="text" name="subtitle" required placeholder="Short summary"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Description</label><textarea name="description" placeholder="Full course description..."></textarea></div>
          <div class="fg"><label>Category</label>
            <select name="category_id">
              <?php foreach($all_categories as $cat): ?>
                <option value="<?=$cat['id']?>"><?=htmlspecialchars($cat['name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="fg"><label>Course Level</label>
            <select name="level">
              <option value="Beginner">Beginner</option>
              <option value="Intermediate">Intermediate</option>
              <option value="Expert">Expert</option>
              <option value="All Levels">All Levels</option>
            </select>
          </div>
          <div class="fg"><label>Price (₹) *</label><input type="number" step="0.01" name="price" required placeholder="999.00"></div>
          <div class="fg"><label>Thumbnail Image *</label><input type="file" name="image" accept="image/*" required></div>
          <div class="fg"><label>Status</label>
            <select name="status">
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Create Course</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ═══ TAB: ADD COURSE VIDEO ═══ -->
<div class="tab-panel" id="tab-course_video_add">
  <div class="ptitle">
    <h1><i class="fa-solid fa-circle-play" style="color:#7c3aed"></i> Add Course Video Lesson</h1>
    <p>Upload video lessons for any course. Unlimited file sizes supported.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Video Lesson Upload Form</h3><p>Upload video content below</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('courses')"><i class="fa fa-list"></i> View Course List</button>
    </div>
    <div style="padding:22px">
      <form method="POST" action="udemy_admin.php#courses" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save_course_video">
        <div class="fgrid">
          <div class="fg"><label>Select Course *</label>
            <select name="course_id" id="video_course_id_select" required>
              <?php foreach($all_courses as $c): ?>
                <option value="<?=$c['id']?>"><?=htmlspecialchars($c['title'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="fg"><label>Section Name *</label><input type="text" name="section_name" required placeholder="e.g. Module 1: Introduction"></div>
          <div class="fg"><label>Lesson Title *</label><input type="text" name="lesson_title" required placeholder="e.g. Lesson 1 - Getting Started"></div>
          <div class="fg"><label>Duration</label><input type="text" name="duration" placeholder="00:15:30"></div>
          <div class="fg"><label>Lesson Order</label><input type="number" name="sort_order" value="1"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Upload Video (Any Size Supported) *</label><input type="file" name="video_file" accept="video/*" required></div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#7c3aed,#9333ea)"><i class="fa fa-upload"></i> Upload Lesson Video</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT COURSE ═══ -->
<div class="tab-panel" id="tab-course_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#2563eb"></i> Edit Course</h1>
    <p>Modify course content, metadata and attached videos.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Course Information</h3><p>Update course details</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('courses')"><i class="fa fa-list"></i> Back to Course List</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_course_data): ?>
      <form method="POST" action="udemy_admin.php#courses" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update_course">
        <input type="hidden" name="id" value="<?=$edit_course_data['id']?>">
        <div class="fgrid">
          <div class="fg"><label>Course Title</label><input type="text" name="title" value="<?=htmlspecialchars($edit_course_data['title'])?>" required></div>
          <div class="fg"><label>Instructor</label><input type="text" value="<?=htmlspecialchars($edit_course_data['instructor_name'] ?? 'Admin')?>" readonly></div>
          <div class="fg"><label>Subtitle</label><input type="text" name="subtitle" value="<?=htmlspecialchars($edit_course_data['subtitle'] ?? '')?>"></div>
          <div class="fg" style="grid-column: 1 / -1;"><label>Description</label><textarea name="description"><?=htmlspecialchars($edit_course_data['description'] ?? '')?></textarea></div>
          <div class="fg"><label>Section Name</label><input type="text" name="section_name" value="<?=htmlspecialchars($edit_course_data['section_name'] ?? '')?>"></div>
          <div class="fg"><label>Lesson Title</label><input type="text" name="lesson_title" value="<?=htmlspecialchars($edit_course_data['lesson_title'] ?? '')?>"></div>
          <div class="fg"><label>Level</label>
            <select name="level">
              <option value="Beginner" <?=$edit_course_data['level']=="Beginner"?"selected":""?>>Beginner</option>
              <option value="Intermediate" <?=$edit_course_data['level']=="Intermediate"?"selected":""?>>Intermediate</option>
              <option value="Advanced" <?=$edit_course_data['level']=="Advanced"?"selected":""?>>Advanced</option>
            </select>
          </div>
          <div class="fg"><label>Category</label>
            <select name="category_id" required>
              <option value="">-- Select Category --</option>
              <?php foreach($all_categories as $cat): ?>
                <option value="<?=$cat['id']?>" <?=$edit_course_data['category_id']==$cat['id']?'selected':''?>><?=htmlspecialchars($cat['name'])?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="fg"><label>Price (₹)</label><input type="number" step="0.01" name="price" value="<?=$edit_course_data['price']?>"></div>
          <div class="fg"><label>Rating</label><input type="text" name="rating" value="<?=$edit_course_data['rating']?>"></div>
          <div class="fg"><label>Duration</label><input type="text" name="duration" value="<?=$edit_course_data['duration']?>"></div>
          <div class="fg"><label>Sort Order</label><input type="number" name="sort_order" value="<?=$edit_course_data['sort_order']?>"></div>
          <div class="fg"><label>Submitted Date</label><input type="text" value="<?=$edit_course_data['created_at']?>" readonly></div>
          <div class="fg"><label>Status</label>
            <select name="status">
              <option value="Pending" <?=$edit_course_data['status']=="Pending"?"selected":""?>>Pending</option>
              <option value="Approved" <?=$edit_course_data['status']=="Approved"?"selected":""?>>Approved</option>
              <option value="Rejected" <?=$edit_course_data['status']=="Rejected"?"selected":""?>>Rejected</option>
            </select>
          </div>
          <div class="fg" style="grid-column: 1 / -1;">
            <label>Course Video File</label>
            <?php if(!empty($edit_course_data['video_file'])): ?>
              <video width="320" controls style="margin:10px 0;border-radius:8px;display:block;">
                <source src="uploads/course/videos/<?=htmlspecialchars($edit_course_data['video_file'])?>" type="video/mp4">
              </video>
            <?php endif; ?>
            <input type="file" name="video" accept="video/*">
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Course</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No course selected for editing. Please click "Edit" on a course in the <a href="#courses" onclick="switchTab('courses')" style="color:var(--accent);text-decoration:underline;">Course List</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB 6: TRAINING REQUESTS ═══ -->
<div class="tab-panel" id="tab-requests">
  <div class="ptitle"><h1><i class="fas fa-hand-paper" style="color:#00c6ff"></i> Training Requests</h1><p>View all requests and assign verified trainers.</p></div>
  <div class="dc">
    <div class="dc-head"><div><h3>All Requests</h3><p><?=count($all_corp_online)?> total</p></div></div>
    <div class="tw">
      <table>
        <thead><tr><th>#</th><th>Company</th><th>Program</th><th>Assign Trainer ID</th><th>Session Date</th><th>Session Time</th><th>Participants</th><th>Duration</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if(empty($all_corp_online)): ?>
          <tr><td colspan="11" style="text-align:center;color:var(--muted);padding:28px">No requests.</td></tr>
        <?php else: foreach($all_corp_online as $i=>$c): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['company_name'])?></strong></td>
            <td><?=htmlspecialchars($c['title'])?></td>
            <td><?=htmlspecialchars($c['assigned_trainer_id'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['preferred_date'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['preferred_time'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['participants'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['duration_hours'] ?? '-')?></td>
            <td><?=htmlspecialchars($c['amount'] ?? '-')?></td>
            <td><span class="bx bx-g"><?=htmlspecialchars($c['class_status'] ?? 'Pending')?></span></td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="udemy_admin.php?edit_training_id=<?=$c['id']?>#training_edit" onclick="switchTab('training_edit')" class="action-icon edit" title="Edit Training Request"><i class="fas fa-pen"></i></a>
                <form method="POST" action="udemy_admin.php#requests" style="display:inline;" onsubmit="return confirm('Delete training request?');">
                  <input type="hidden" name="action" value="delete_training_request">
                  <input type="hidden" name="class_id" value="<?=$c['id']?>">
                  <button type="submit" class="action-icon delete" title="Delete Training Request"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT TRAINING REQUEST ═══ -->
<div class="tab-panel" id="tab-training_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#00c6ff"></i> Edit Training Request</h1>
    <p>Update corporate training request parameters and status.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Training Request Details</h3><p>Modify request parameters</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('requests')"><i class="fa fa-list"></i> Back to Requests</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_training_data): ?>
      <form method="POST" action="udemy_admin.php#requests">
        <input type="hidden" name="action" value="update_training_request">
        <input type="hidden" name="class_id" value="<?=$edit_training_data['id']?>">
        <div class="fgrid">
          <div class="fg"><label>Company Name</label><input type="text" value="<?=htmlspecialchars($edit_training_data['company_name'])?>" readonly></div>
          <div class="fg"><label>Program Title</label><input type="text" name="title" value="<?=htmlspecialchars($edit_training_data['title'])?>" required></div>
          <div class="fg"><label>Assigned Trainer ID</label><input type="number" name="assigned_trainer_id" value="<?=$edit_training_data['assigned_trainer_id']?>"></div>
          <div class="fg"><label>Preferred Date</label><input type="date" name="preferred_date" value="<?=$edit_training_data['preferred_date']?>"></div>
          <div class="fg"><label>Preferred Time</label><input type="time" name="preferred_time" value="<?=$edit_training_data['preferred_time']?>"></div>
          <div class="fg"><label>Participants</label><input type="number" name="participants" value="<?=$edit_training_data['participants']?>"></div>
          <div class="fg"><label>Duration (Hours)</label><input type="number" name="duration_hours" value="<?=$edit_training_data['duration_hours']?>"></div>
          <div class="fg"><label>Amount (₹)</label><input type="number" step="0.01" name="amount" value="<?=$edit_training_data['amount']?>"></div>
          <div class="fg"><label>Status</label>
            <select name="class_status">
              <option value="pending" <?=$edit_training_data['class_status']=="pending"?"selected":""?>>Pending</option>
              <option value="trainer_assigned" <?=$edit_training_data['class_status']=="trainer_assigned"?"selected":""?>>Trainer Assigned</option>
              <option value="payment_pending" <?=$edit_training_data['class_status']=="payment_pending"?"selected":""?>>Payment Pending</option>
              <option value="scheduled" <?=$edit_training_data['class_status']=="scheduled"?"selected":""?>>Scheduled</option>
              <option value="in_progress" <?=$edit_training_data['class_status']=="in_progress"?"selected":""?>>In Progress</option>
              <option value="completed" <?=$edit_training_data['class_status']=="completed"?"selected":""?>>Completed</option>
              <option value="cancelled" <?=$edit_training_data['class_status']=="cancelled"?"selected":""?>>Cancelled</option>
            </select>
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Request</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No training request selected for editing. Please click "Edit" on a request in the <a href="#requests" onclick="switchTab('requests')" style="color:var(--accent);text-decoration:underline;">Training Requests List</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB 7: SESSIONS ═══ -->
<div class="tab-panel" id="tab-sessions">
  <div class="ptitle"><h1><i class="fas fa-satellite-dish" style="color:#ff6b6b"></i> Live Session Monitor</h1><p>Physical, Online and On-Demand training sessions.</p></div>
  <div class="dc">
    <div class="dc-head"><div><h3>All Training Sessions</h3><p><?=count($all_sessions)?> sessions</p></div></div>
    <div class="tw">
      <table>
        <thead><tr><th>#</th><th>Student</th><th>Program</th><th>Skill Required</th><th>Mode</th><th>Session Date</th><th>Session Time</th><th>Duration</th><th>Trainer ID</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if(empty($all_sessions)): ?>
          <tr><td colspan="12" style="text-align:center;color:var(--muted);padding:28px">No sessions logged yet.</td></tr>
        <?php else: foreach($all_sessions as $i=>$s): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><?=htmlspecialchars($s['student_name'] ?? 'Student')?></td>
            <td><?=htmlspecialchars($s['title'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['skills_required'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['mode'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['preferred_date'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['preferred_time'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['duration_hours'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['assigned_trainer_id'] ?? '-')?></td>
            <td><?=htmlspecialchars($s['amount'] ?? '-')?></td>
            <td><span class="bx bx-g"><?=htmlspecialchars($s['class_status'] ?? 'Active')?></span></td>
            <td>
              <div style="display:flex;gap:5px;">
                <a href="udemy_admin.php?edit_session_id=<?=$s['id']?>#session_edit" onclick="switchTab('session_edit')" class="action-icon edit" title="Edit Live Session"><i class="fas fa-pen"></i></a>
                <form method="POST" action="udemy_admin.php#sessions" style="display:inline;" onsubmit="return confirm('Delete live session?');">
                  <input type="hidden" name="action" value="delete_session">
                  <input type="hidden" name="session_id" value="<?=$s['id']?>">
                  <button type="submit" class="action-icon delete" title="Delete Live Session"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ═══ TAB: EDIT SESSION ═══ -->
<div class="tab-panel" id="tab-session_edit">
  <div class="ptitle">
    <h1><i class="fas fa-pen" style="color:#ff6b6b"></i> Edit Live Session</h1>
    <p>Modify session details, timing, and trainer assignment.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Session Details</h3><p>Update live session details</p></div>
      <button class="btn btn-info btn-sm" onclick="switchTab('sessions')"><i class="fa fa-list"></i> Back to Sessions</button>
    </div>
    <div style="padding:22px">
      <?php if($edit_session_data): ?>
      <form method="POST" action="udemy_admin.php#sessions">
        <input type="hidden" name="action" value="update_session">
        <input type="hidden" name="session_id" value="<?=$edit_session_data['id']?>">
        <div class="fgrid">
          <div class="fg"><label>Student Name</label><input type="text" value="<?=htmlspecialchars($edit_session_data['student_name'] ?? '')?>" readonly></div>
          <div class="fg"><label>Program Title</label><input type="text" name="title" value="<?=htmlspecialchars($edit_session_data['title'] ?? '')?>"></div>
          <div class="fg"><label>Skill Required</label><input type="text" name="skills_required" value="<?=htmlspecialchars($edit_session_data['skills_required'] ?? '')?>"></div>
          <div class="fg"><label>Mode</label>
            <select name="mode">
              <option value="Online" <?=($edit_session_data['mode']??'')=="Online"?"selected":""?>>Online</option>
              <option value="Offline" <?=($edit_session_data['mode']??'')=="Offline"?"selected":""?>>Offline</option>
              <option value="Hybrid" <?=($edit_session_data['mode']??'')=="Hybrid"?"selected":""?>>Hybrid</option>
            </select>
          </div>
          <div class="fg"><label>Session Date</label><input type="date" name="preferred_date" value="<?=$edit_session_data['preferred_date'] ?? ''?>"></div>
          <div class="fg"><label>Session Time</label><input type="time" name="preferred_time" value="<?=$edit_session_data['preferred_time'] ?? ''?>"></div>
          <div class="fg"><label>Duration (Hours)</label><input type="number" name="duration_hours" value="<?=$edit_session_data['duration_hours'] ?? 0?>"></div>
          <div class="fg"><label>Assigned Trainer ID</label><input type="number" name="assigned_trainer_id" value="<?=$edit_session_data['assigned_trainer_id'] ?? ''?>"></div>
          <div class="fg"><label>Amount (₹)</label><input type="number" step="0.01" name="amount" value="<?=$edit_session_data['amount'] ?? 0?>"></div>
          <div class="fg"><label>Status</label>
            <select name="class_status">
              <option value="pending" <?=($edit_session_data['class_status']??'')=="pending"?"selected":""?>>Pending</option>
              <option value="scheduled" <?=($edit_session_data['class_status']??'')=="scheduled"?"selected":""?>>Scheduled</option>
              <option value="in_progress" <?=($edit_session_data['class_status']??'')=="in_progress"?"selected":""?>>In Progress</option>
              <option value="completed" <?=($edit_session_data['class_status']??'')=="completed"?"selected":""?>>Completed</option>
              <option value="cancelled" <?=($edit_session_data['class_status']??'')=="cancelled"?"selected":""?>>Cancelled</option>
            </select>
          </div>
        </div>
        <div class="ffoot">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update Session</button>
        </div>
      </form>
      <?php else: ?>
        <p style="color:var(--muted)">No session selected for editing. Please click "Edit" on a session in the <a href="#sessions" onclick="switchTab('sessions')" style="color:var(--accent);text-decoration:underline;">Live Sessions Monitor</a>.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TAB 8: REPORTS ═══ -->
<div class="tab-panel" id="tab-reports">
  <div class="ptitle"><h1><i class="fas fa-file-lines" style="color:#6c63ff"></i> Reports & Auditing</h1><p>Platform performance and audit reports.</p></div>
  <div class="dc">
    <div class="dc-head"><div><h3>Platform Summary Report</h3><p>Auto-generated audit log</p></div><button class="btn btn-info btn-sm" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
    <div style="padding:20px">
      <table>
        <thead><tr><th>Metric</th><th>Value</th><th>Health</th></tr></thead>
        <tbody>
        <?php
        $rows=[['Total Registered Users',$total_users],['Active Students',$total_students],['Verified Trainers',$total_trainers],['Pending Trainer Approvals',$pending_trainers],['Total Courses',$total_courses],['Courses Pending',$pending_courses],['Training Sessions',$total_sessions],['Certificates Issued',$total_certs],['Corporate Requests',$total_corporates],['Total Employees',$total_employees],['Broadcast Notifications',$total_notifs]];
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
        <?php else: foreach($all_certs as $i=>$c): ?>
          <tr>
            <td><?=$i+1?></td>
            <td><strong><?=htmlspecialchars($c['name']??'—')?></strong></td>
            <td><?=htmlspecialchars($c['email']??'—')?></td>
            <td><?=htmlspecialchars($c['course_name'])?></td>
            <td><span class="bx bx-g"><?=htmlspecialchars($c['grade'])?></span></td>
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
</div>

<!-- ═══ TAB 11: SYSTEM AUTOMATION ═══ -->
<div class="tab-panel" id="tab-automation">
  <div class="ptitle">
    <h1><i class="fas fa-robot" style="color:#00c6ff"></i> Automated Actions Engine</h1>
    <p>Zero-maintenance operations: Platform automatically responds to system triggers.</p>
  </div>
  <div class="dc">
    <div class="dc-head">
      <div><h3>Automation Log</h3><p>Recent activity</p></div>
    </div>
    <div class="tw">
      <table>
        <thead><tr><th>Time</th><th>Trigger</th><th>Target Table</th><th>Record ID</th><th>Description</th></tr></thead>
        <tbody>
        <?php if(empty($all_auto_logs)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:28px">No actions logged yet.</td></tr>
        <?php else: foreach($all_auto_logs as $log): ?>
          <tr>
            <td><?=date('M d, Y H:i:s', strtotime($log['created_at']))?></td>
            <td><span class="bx bx-b"><?=htmlspecialchars($log['action_type'])?></span></td>
            <td><?=htmlspecialchars($log['target_table'])?></td>
            <td>#<?=$log['target_id']?></td>
            <td><strong><?=htmlspecialchars($log['description'])?></strong></td>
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
  
  if (name === 'emp_add' || name === 'emp_list' || name === 'emp_edit') {
      document.getElementById("employeeMenu").style.display = "block";
      document.getElementById("employeeArrow").classList.add("rotate");
  }
  
  history.replaceState(null, '', '#' + name);
}

// Auto-switch from URL hash or query params
(function() {
  const hash = window.location.hash.replace('#', '');
  const urlParams = new URLSearchParams(window.location.search);
  
  if (urlParams.has('edit_trainer_id')) {
    switchTab('trainer_edit');
    return;
  }
  if (urlParams.has('edit_student_id')) {
    switchTab('student_edit');
    return;
  }
  if (urlParams.has('edit_corporate_id')) {
    switchTab('corporate_edit');
    return;
  }
  if (urlParams.has('edit_employee_id')) {
    switchTab('emp_edit');
    return;
  }
  if (urlParams.has('edit_course_id')) {
    switchTab('course_edit');
    return;
  }
  if (urlParams.has('add_video_course_id')) {
    const cid = urlParams.get('add_video_course_id');
    const select = document.getElementById('video_course_id_select');
    if (select) select.value = cid;
    switchTab('course_video_add');
    return;
  }
  if (urlParams.has('edit_training_id')) {
    switchTab('training_edit');
    return;
  }
  if (urlParams.has('edit_session_id')) {
    switchTab('session_edit');
    return;
  }
  
  const valid = ['analytics','trainers','students','corporate','courses','requests','sessions','reports','certificates','notifications','automation','emp_add','emp_list','emp_edit','trainer_add','trainer_edit','student_add','student_edit','corporate_add','corporate_edit','course_add','course_edit','course_video_add','training_edit','session_edit'];
  if (hash && valid.includes(hash)) switchTab(hash);
})();

// Table search filter
function filterTable(inputId, tableId) {
  const q = document.getElementById(inputId).value.toLowerCase();
  document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

function toggleEmployeeMenu(e){
    e.preventDefault();
    let menu = document.getElementById("employeeMenu");
    let arrow = document.getElementById("employeeArrow");
    if(menu.style.display == "block"){
        menu.style.display = "none";
        arrow.classList.remove("rotate");
    } else {
        menu.style.display = "block";
        arrow.classList.add("rotate");
    }
}
</script>
</body>
</html>

