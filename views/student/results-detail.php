<?php 
$userData = getUserData();
$year = $year ?? 'AY2024';
$semester = $semester ?? '1';
$detailedResults = getDetailedResults($userData['reg_number'], $year, $semester);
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
                    <div>
                        <h2>Detailed Results</h2>
                        <p class="text-muted mb-0"><?= htmlspecialchars($year) ?> - Semester <?= htmlspecialchars($semester) ?></p>
                    </div>
                    <div>
                        <a href="/stu/results" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-2"></i>
                            Back to Results
                        </a>
                        <button class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>
                            Download
                        </button>
                    </div>
                </div>
                
                <!-- Course Details -->
                <?php foreach ($detailedResults as $courseCode => $course): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0"><?= htmlspecialchars($courseCode) ?> - <?= htmlspecialchars($course['name']) ?></h5>
                                    <small class="text-muted">Credit Hours: <?= $course['credit_hours'] ?></small>
                                </div>
                                <div class="text-end">
                                    <span class="grade-badge grade-<?= $course['grade'][0] ?> fs-5">
                                        <?= htmlspecialchars($course['grade']) ?>
                                    </span>
                                    <br>
                                    <small class="text-muted">Final Score: <?= number_format($course['total'], 2) ?>%</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3">Assessment Breakdown</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Assessment Type</th>
                                            <th>Score</th>
                                            <th>Weight (%)</th>
                                            <th>Contribution</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($course['assessments'] as $assessment => $details): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($assessment) ?></td>
                                                <td>
                                                    <span class="fw-bold"><?= $details['score'] ?>%</span>
                                                </td>
                                                <td><?= $details['weight'] ?>%</td>
                                                <td><?= number_format($details['contribution'], 2) ?></td>
                                                <td>
                                                    <?php if ($details['score'] >= 70): ?>
                                                        <span class="badge bg-success">Excellent</span>
                                                    <?php elseif ($details['score'] >= 60): ?>
                                                        <span class="badge bg-primary">Good</span>
                                                    <?php elseif ($details['score'] >= 50): ?>
                                                        <span class="badge bg-warning">Pass</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Fail</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th>Total</th>
                                            <th>-</th>
                                            <th>100%</th>
                                            <th><?= number_format($course['total'], 2) ?></th>
                                            <th>
                                                <span class="grade-badge grade-<?= $course['grade'][0] ?>">
                                                    <?= htmlspecialchars($course['grade']) ?>
                                                </span>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <!-- Progress Visualization -->
                            <div class="mt-4">
                                <h6>Assessment Performance</h6>
                                <div class="row">
                                    <?php foreach ($course['assessments'] as $assessment => $details): ?>
                                        <div class="col-md-3 mb-3">
                                            <div class="text-center">
                                                <div class="progress-circle mb-2" style="position: relative; width: 80px; height: 80px; margin: 0 auto;">
                                                    <svg width="80" height="80" style="transform: rotate(-90deg);">
                                                        <circle cx="40" cy="40" r="35" stroke="#e9ecef" stroke-width="6" fill="none"></circle>
                                                        <circle cx="40" cy="40" r="35" stroke="<?= $details['score'] >= 70 ? '#28a745' : ($details['score'] >= 60 ? '#007bff' : ($details['score'] >= 50 ? '#ffc107' : '#dc3545')) ?>" 
                                                                stroke-width="6" fill="none" 
                                                                stroke-dasharray="<?= 2 * 3.14159 * 35 ?>" 
                                                                stroke-dashoffset="<?= 2 * 3.14159 * 35 * (1 - $details['score'] / 100) ?>">
                                                        </circle>
                                                    </svg>
                                                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                                        <small class="fw-bold"><?= $details['score'] ?>%</small>
                                                    </div>
                                                </div>
                                                <small class="text-muted"><?= htmlspecialchars($assessment) ?></small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- Grade Information -->
                            <div class="mt-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6>Grade Information</h6>
                                                <p class="mb-1"><strong>Letter Grade:</strong> <?= htmlspecialchars($course['grade']) ?></p>
                                                <p class="mb-1"><strong>Grade Points:</strong> <?= $course['points'] ?></p>
                                                <p class="mb-0"><strong>Credit Hours:</strong> <?= $course['credit_hours'] ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6>Instructor Comments</h6>
                                                <p class="mb-0">
                                                    <?php if ($course['total'] >= 80): ?>
                                                        "Excellent performance throughout the semester. Keep up the good work!"
                                                    <?php elseif ($course['total'] >= 70): ?>
                                                        "Good understanding of course concepts. Consider improving weak areas."
                                                    <?php elseif ($course['total'] >= 60): ?>
                                                        "Satisfactory performance. Focus on strengthening fundamental concepts."
                                                    <?php else: ?>
                                                        "Needs improvement. Consider seeking additional help and reviewing course materials."
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <!-- Semester Summary -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            Semester Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h3 class="text-primary">3.74</h3>
                                    <p class="mb-0">Semester GPA</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h3 class="text-success">15</h3>
                                    <p class="mb-0">Credits Earned</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h3 class="text-info">5</h3>
                                    <p class="mb-0">Courses Completed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
