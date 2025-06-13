<?php
session_start();
require_once 'includes/db.php';
require_once 'vendor/autoload.php';
require_once 'includes/session.php';
require_once 'includes/data.php';
require_once 'includes/captcha.php';

use Klein\Klein;

$klein = new Klein();

// Home route
$klein->get('/', function($request, $response) {
    renderView('home');
});

// Student routes
$klein->get('/stu/login', function($request, $response) {
    renderView('student/login');
});

$klein->post('/stu/login', function($request, $response) {
    $regNumber = $request->post('reg_number');
    if ($regNumber) {
        $_SESSION['otp_sent'] = true;
        $_SESSION['reg_number'] = $regNumber;
        $response->json(['success' => true, 'message' => 'OTP sent to your university email']);
    } else {
        $response->json(['success' => false, 'message' => 'Please enter your registration number']);
    }
});

$klein->post('/stu/verify-otp', function($request, $response) {
    $otp = $request->post('otp');
    if ($otp === '123456') { // Mock OTP verification
        $_SESSION['student_logged_in'] = true;
        $_SESSION['user_type'] = 'student';
        $_SESSION['user_data'] = getStudentData($_SESSION['reg_number']);
        $response->json(['success' => true, 'redirect' => '/stu/dashboard']);
    } else {
        $response->json(['success' => false, 'message' => 'Invalid OTP']);
    }
});

$klein->get('/stu/dashboard', function($request, $response) {
    checkStudentAuth();
    renderView('student/dashboard');
});

$klein->get('/stu/profile', function($request, $response) {
    checkStudentAuth();
    renderView('student/profile');
});

$klein->get('/stu/degree-audit', function($request, $response) {
    checkStudentAuth();
    renderView('student/degree-audit');
});

$klein->get('/stu/transcript', function($request, $response) {
    checkStudentAuth();
    renderView('student/transcript');
});

$klein->get('/stu/results', function($request, $response) {
    checkStudentAuth();
    renderView('student/results');
});

$klein->get('/stu/results/[:year]/[:semester]', function($request, $response) {
    checkStudentAuth();
    $year = $request->param('year');
    $semester = $request->param('semester');
    renderView('student/results-detail', ['year' => $year, 'semester' => $semester]);
});

$klein->get('/stu/calendar', function($request, $response) {
    checkStudentAuth();
    renderView('student/calendar');
});

// Staff routes
$klein->get('/sta/login', function($request, $response) {
    renderView('staff/login');
});

$klein->post('/sta/login', function($request, $response) {
    $staffId = $request->post('staff_id');
    if ($staffId) {
        $_SESSION['staff_otp_sent'] = true;
        $_SESSION['staff_id'] = $staffId;
        $response->json(['success' => true, 'message' => 'OTP sent to your university email']);
    } else {
        $response->json(['success' => false, 'message' => 'Please enter your staff ID']);
    }
});

$klein->post('/sta/verify-otp', function($request, $response) {
    $otp = $request->post('otp');
    if ($otp === '654321') { // Mock OTP verification
        $_SESSION['staff_logged_in'] = true;
        $_SESSION['user_type'] = 'staff';
        $_SESSION['user_data'] = getStaffData($_SESSION['staff_id']);
        $response->json(['success' => true, 'redirect' => '/sta/dashboard']);
    } else {
        $response->json(['success' => false, 'message' => 'Invalid OTP']);
    }
});

$klein->get('/sta/dashboard', function($request, $response) {
    checkStaffAuth();
    renderView('staff/dashboard');
});

// Transcript verification
$klein->get('/verify/[:id]', function($request, $response) {
    $id = $request->param('id');
    renderView('verify/transcript', ['transcript_id' => $id]);
});

$klein->post('/verify-transcript', function($request, $response) {
    $transcriptId = $request->post('transcript_id');
    $captcha = $request->post('captcha');
    $expectedCaptcha = $_SESSION['captcha_answer'];
    
    if ($captcha == $expectedCaptcha) {
        if (verifyTranscriptId($transcriptId)) {
            $response->json(['success' => true, 'redirect' => '/verify/' . $transcriptId]);
        } else {
            $response->json(['success' => false, 'message' => 'Invalid transcript ID']);
        }
    } else {
        $response->json(['success' => false, 'message' => 'Invalid captcha']);
    }
});

// Generate captcha
$klein->get('/captcha', function($request, $response) {
    generateCaptcha();
});

// Logout
$klein->get('/logout', function($request, $response) {
    session_destroy();
    $response->redirect('/');
});

// API endpoints for announcements
$klein->get('/api/announcements', function($request, $response) {
 global $conn; // Assume $conn is your database connection
    $announcements = getAnnouncements($conn);
 $response->json($announcements);
});


$klein->post('/api/dispute-result', function($request, $response) {
    checkStudentAuth();
    $courseCode = $request->post('course_code');
    $semester = $request->post('semester');
    $year = $request->post('year');
    $reason = $request->post('reason');
    
    // Mock dispute submission
    $response->json(['success' => true, 'message' => 'Dispute submitted successfully. Reference ID: DSP-' . rand(1000, 9999)]);
});

$klein->dispatch();

function renderView($view, $data = []) {
    extract($data);
    include 'views/layout.php';
}
?>
