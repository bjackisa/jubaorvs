<?php
// Assuming student is logged in and session data is available
session_start();

// Include necessary data functions
require_once '../../includes/data.php';

// Get student user data from session or database based on session user ID
// This part depends on how you manage user sessions after login
$studentId = $_SESSION['user_id'] ?? null; // Assuming 'user_id' is stored in session after login
$studentData = null;
if ($studentId) {
 $studentData = getStudentDataById($studentId); // Assuming you have a function to get student by ID
}
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <div class="p-3">
                <h5 class="text-primary">Student Portal</h5>
                <hr>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/profile">
                            <i class="fas fa-user me-2"></i>
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/degree-audit">
                            <i class="fas fa-clipboard-check me-2"></i>
                            Degree Audit
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/transcript">
                            <i class="fas fa-certificate me-2"></i>
                            Transcript
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/stu/results">
                            <i class="fas fa-chart-line me-2"></i>
                            Results
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/calendar">
                            <i class="fas fa-calendar me-2"></i>
                            Calendar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Academic Results</h2>
                    <div>
                        <button class="btn btn-outline-primary">
                            <i class="fas fa-download me-2"></i>
                            Export Results
                        </button>
                    </div>
                </div>
                
                <!-- GPA Summary -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <?php
 $cumulativeGpa = $studentData['cumulative_gpa'] ?? 'N/A';
 ?>
                        <div class="card bg-primary text-white text-center">
                            <div class="card-body">
                                <h3><?= htmlspecialchars($cumulativeGpa) ?></h3>
                                <p class="mb-0">Cumulative GPA</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <?php
 // To get current semester GPA, you would need to determine the current semester
 // and fetch/calculate the GPA for that specific semester from getStudentResults
 // For now, using a placeholder or calculating from fetched results
 $currentSemesterGpa = 'N/A'; // Placeholder
 ?>
                        <div class="card bg-success text-white text-center">
                            <div class="card-body">
                                <h3><?= htmlspecialchars($currentSemesterGpa) ?></h3>
                                <p class="mb-0">Current Semester GPA</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white text-center">
                            <h3><?= htmlspecialchars($studentData['total_credits_earned'] ?? 'N/A') ?></h3>
                            <p class="mb-0">Credits Completed</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white text-center">
                            <div class="card-body">
                                <h3>90</h3>
                                <p class="mb-0">Credits Completed</p>
                            </div>
                        </div>
                    </div>

                </div>
                
                <!-- Results by Academic Year -->
                <?php
 // Fetch results for the student
 $studentResults = [];
 if ($studentData) {
 $studentResults = getStudentResults($studentData['reg_number']);
 }
 ?>
                <?php foreach ($studentResults as $year => $semesters): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Academic Year <?= htmlspecialchars($year) ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($semesters as $semesterNum => $semesterData): ?>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0"><?= htmlspecialchars($semesterData['semester']) ?></h6>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-primary me-2">GPA: <?= $semesterData['gpa'] ?></span>
                                            <a href="/stu/results/<?= $year ?>/<?= $semesterNum ?>" class="btn btn-sm btn-outline-primary">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <div class="table-responsive results-table">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Course Code</th>
                                                    <th>Course Name</th>
                                                    <th>Grade</th>
                                                    <th>Points</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($semesterData['courses'] as $code => $course): ?>
                                                    <tr data-course-code="<?= htmlspecialchars($code) ?>" data-academic-year="<?= htmlspecialchars($year) ?>" data-semester-number="<?= htmlspecialchars($semesterNum) ?>">
                                                        <td><strong><?= htmlspecialchars($code) ?></strong></td>
                                                        <td><?= htmlspecialchars($course['name']) ?></td>
                                                        <td>
                                                            <span class="grade-badge grade-<?= $course['grade'][0] ?>">
                                                                <?= htmlspecialchars($course['grade']) ?>
                                                            </span>
                                                        </td>
                                                        <td><?= htmlspecialchars($course['points']) ?></td>
                                                        <td>
                                                            <?php
                                                            $currentDate = time();
                                                            $resultDate = strtotime('-1 week'); // Simulating result was posted 1 week ago
                                                            $disputeDeadline = $resultDate + (14 * 24 * 60 * 60); // 2 weeks after result
                                                            $canDispute = $currentDate <= $disputeDeadline;
                                                            ?>
                                                            <?php if ($canDispute): ?>
                                                                <span class="badge bg-success">Final</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-secondary">Closed</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($canDispute): ?>
                                                                <button class="btn btn-sm btn-warning dispute-btn" 
                                                                        data-course="<?= htmlspecialchars($code) ?>"
                                                                        data-semester="<?= $semesterNum ?>"
                                                                        data-year="<?= $year ?>">
                                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                                    Dispute
                                                                </button>
                                                            <?php else: ?>
                                                                <span class="text-muted">N/A</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php if ($semesterNum < count($semesters)): ?>
                                    <hr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <!-- Dispute Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Result Dispute Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="dispute-available">
                                    <h6>
                                        <i class="fas fa-clock me-2"></i>
                                        Dispute Deadline
                                    </h6>
                                    <p class="mb-2">You have <strong>2 weeks</strong> from the result publication date to submit a dispute.</p>
                                    <small>Results older than 2 weeks cannot be disputed.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6>
                                        <i class="fas fa-question-circle me-2"></i>
                                        How to Dispute
                                    </h6>
                                    <p class="mb-2">Click the "Dispute" button next to eligible results and provide a detailed reason.</p>
                                    <small>All disputes are reviewed by the Academic Board.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
