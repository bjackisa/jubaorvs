<?php
function checkStudentAuth() {
    if (!isset($_SESSION['student_logged_in']) || !$_SESSION['student_logged_in']) {
        header('Location: /stu/login');
        exit;
    }
}

function checkStaffAuth() {
    if (!isset($_SESSION['staff_logged_in']) || !$_SESSION['staff_logged_in']) {
        header('Location: /sta/login');
        exit;
    }
}

function isLoggedIn() {
    return (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in']) || 
           (isset($_SESSION['staff_logged_in']) && $_SESSION['staff_logged_in']);
}

function getUserType() {
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}

function getUserData() {
    return isset($_SESSION['user_data']) ? $_SESSION['user_data'] : null;
}
?>
