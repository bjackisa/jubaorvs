<?php
require_once __DIR__ . '/../../includes/data.php';
$userData = getStudentData($_SESSION['user_id']); // Assuming student_id is stored in session['user_id']
$results = getStudentResults($_SESSION['user_id']); // Assuming student_id is stored in session['user_id']
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar" id="sidebar">
            <div class="p-3">
                <h5 class="text-primary">Student Portal</h5>
                <hr>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="/stu/dashboard">
                            <i data-lucide="gauge" class="me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/profile">
                            <i data-lucide="user" class="me-2"></i>
                            Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/degree-audit">
                            <i data-lucide="clipboard-check" class="me-2"></i>
                            Degree Audit
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/transcript">
                            <i data-lucide="file-text" class="me-2"></i>
                            Transcript
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/results">
                            <i data-lucide="trending-up" class="me-2"></i>
                            Results
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/calendar">
                            <i data-lucide="calendar" class="me-2"></i>
                            Calendar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <div class="p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2>Welcome, <?= htmlspecialchars($userData['name'] ?? 'Student') ?>!</h2>
                        <p class="text-muted mb-0"><?= htmlspecialchars($userData['program']) ?></p>
                    </div>
                    <button class="btn btn-outline-primary d-md-none" onclick="toggleSidebar()">
                        <i data-lucide="menu"></i>
                    </button>
                </div>
                
                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card dashboard-card bg-primary text-white">
                            <div class="card-body text-center py-3">
                                <h3 class="mb-2"><?= htmlspecialchars($userData['gpa']) ?></h3>
                                <p class="mb-0">Current GPA</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card dashboard-card bg-success text-white py-3">
                            <div class="card-body text-center py-3">
                                <h3 class="mb-2"><?= htmlspecialchars($userData['classification']) ?></h3>
                                <p class="mb-0">Academic Year</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card dashboard-card bg-info text-white py-3">
                            <div class="card-body text-center py-3">
                                <h3 class="mb-2"><?= htmlspecialchars($userData['semester']) ?></h3>
                                <p class="mb-0">Current Semester</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card dashboard-card bg-warning text-white py-3">
                            <div class="card-body text-center">
                                <h3 class="mb-2"><?= htmlspecialchars($userData['status']) ?></h3>
                                <p class="mb-0">Status</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Results -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i data-lucide="trending-up" class="me-2"></i>
                            Recent Results
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($results)): ?>
                            <?php ksort($results); // Sort by academic year ?>
                            <?php foreach ($results as $year => $semesters): ?>
                                <?php ksort($semesters); // Sort by semester number ?>
                                <?php foreach ($semesters as $semesterNum => $semesterData): ?>
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0"><?= $year ?> - <?= htmlspecialchars($semesterData['semester']) ?></h6>
                                            <a href="/stu/results/<?= $year ?>/<?= $semesterNum ?>" class="btn btn-sm btn-outline-primary">
                                                View Details
                                            </a>
                                        </div>
                                        <div class="row">
                                            <?php foreach (array_slice($semesterData['courses'], 0, 3) as $code => $course): ?>
                                                <div class="col-md-4 mb-2">
                                                    <div class="card border-0 bg-light">
                                                        <div class="card-body p-2">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <small class="text-muted"><?= htmlspecialchars($code) ?></small>
                                                                    <br>
                                                                    <small><?= htmlspecialchars($course['name']) ?></small>
                                                                </div>
                                                                <span class="grade-badge grade-<?= $course['grade'][0] ?>">
                                                                    <?= htmlspecialchars($course['grade']) ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted">Semester GPA: <strong><?= $semesterData['gpa'] ?></strong></small>
                                        </div>
                                    </div>
                                    <hr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-4">No results available at this time.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card dashboard-card">
                            <div class="card-body text-center">
                                <i class="fas fa-certificate fa-2x text-primary mb-3"></i>
                                <h5>Request Transcript</h5>
                                <p class="text-muted">Download or request official transcripts</p>
                                <a href="/stu/transcript" class="btn btn-primary">Go to Transcript</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card dashboard-card">
                            <div class="card-body text-center">
                                <i class="fas fa-clipboard-check fa-2x text-success mb-3"></i>
                                <h5>Degree Audit</h5>
                                <p class="text-muted">Check your progress towards graduation</p>
                                <a href="/stu/degree-audit" class="btn btn-success">View Audit</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
