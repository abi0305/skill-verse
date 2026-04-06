<?php
include "db.php";
session_start();

if(!isset($_SESSION['staff'])){
    header("Location: login_atten.php");
    exit();
}

if(isset($_POST['attendance'])){

    $dept    = $_POST['department'];
    $year    = $_POST['year'];
    $subject = $_POST['subject'];
    $date    = $_POST['date'];

    foreach($_POST['attendance'] as $student_id => $periods){

        foreach($periods as $period => $status){

            // CHECK if already exists
            $check = "SELECT id FROM attendance 
                      WHERE student_id='$student_id'
                      AND attendance_date='$date'
                      AND period='$period'
                      AND subject='$subject'
                      AND department='$dept'
                      AND year='$year'
                      LIMIT 1";

            $checkResult = $conn->query($check);

            if($checkResult->num_rows == 0){

                // INSERT attendance
                $insert = "INSERT INTO attendance 
                (student_id, department, year, subject, attendance_date, period, status)
                VALUES 
                ('$student_id', '$dept', '$year', '$subject', '$date', '$period', '$status')";

                $conn->query($insert);
            }
        }
    }

    echo "<script>alert('Attendance Saved Successfully!'); window.location.href='mark_attendance.php';</script>";
    exit();
}
?>