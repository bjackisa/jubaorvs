<?php
require_once __DIR__ . '/../../includes/data.php'; // Ensure data.php is included
$transcriptId = $transcript_id ?? '';
$transcriptData = null;
$isValid = false;

if ($transcriptId) {
    // Verify the transcript ID format and get data
    $isValid = verifyTranscriptId($transcriptId);
    if ($isValid) {
        $transcriptData = getTranscriptData($transcriptId);
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="verification-header">
                <h2>
                    <i class="fas fa-certificate me-2"></i>
                    Transcript Verification
                </h2>
                <p class="text-muted">Verify the authenticity of Juba University transcripts</p>
            </div>
            
            <?php if (!$transcriptId): ?>
                <!-- Verification Form -->
                <div class="verification-result">
                    <div class="text-center mb-4">
                        <i class="fas fa-search fa-3x text-primary mb-3"></i>
                        <h4>Enter Transcript ID to Verify</h4>
                        <p class="text-muted">Please enter the transcript ID found on the official document</p>
                    </div>
                    
                    <form id="transcriptVerificationForm">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="transcript_id" class="form-label">Transcript ID</label>
                                    <input type="text" class="form-control form-control-lg text-center" 
                                           id="transcript_id" placeholder="JU-TRS-XXXXXX" required>
                                    <div class="form-text">Format: JU-TRS-XXXXXX</div>
                                </div>
                                
                                <div class="captcha-container">
                                    <img id="captcha-image" src="/captcha" alt="Captcha" class="mb-2">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshCaptcha()">
                                        <i class="fas fa-refresh me-1"></i>
                                        Refresh
                                    </button>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="captcha" class="form-label">Enter the answer</label>
                                    <input type="number" class="form-control text-center" id="captcha" required>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-check me-2"></i>
                                    Verify Transcript
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                
            <?php else: ?>
                <!-- Verification Results -->
                <?php if ($isValid && $transcriptData): ?>
                    <!-- Valid Transcript -->
                    <div class="verification-result">
                        <div class="text-center mb-4">
                            <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                            <div class="verification-status authentic">
                                ✓ AUTHENTIC TRANSCRIPT
                            </div>
                            <p class="text-success">This transcript has been verified as authentic</p>
                        </div>
                        
                        <!-- Transcript Details -->
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-certificate me-2"></i>
                                    Verified Transcript Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td><strong>Transcript ID:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['transcript_id'] ?? '') ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Student Name:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['student_name'] ?? '') ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Registration Number:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['reg_number'] ?? '') ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Program:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['program_name'] ?? '') ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Date of Birth:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['date_of_birth'] ?? '') ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td><strong>Graduation Date:</strong></td>
                                                <td>
                                                    <?php
                                                    // Display expected_graduation or handle cases where it might be null
                                                    echo htmlspecialchars($transcriptData['expected_graduation'] ?? 'N/A');
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Classification:</strong></td>
                                                <td>
                                                     <?php
                                                     // Display classification code or a default value
                                                     echo htmlspecialchars($transcriptData['classification_code'] ?? 'N/A');
                                                     ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>CGPA:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['cgpa']) ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Issue Date:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['issued_date'] ?? '') ?></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Academic Standing:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['academic_standing'] ?? '') ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Transcript Courses (Example - you would loop through transcript_courses here) -->
                                <h6 class="mt-4 mb-3">Academic Record</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th>Academic Year</th>
                                                <th>Semester</th>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Credits</th>
                                                <th>Grade</th>
                                                <th>Grade Point</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($transcriptData['courses'])): ?>
                                                <?php foreach ($transcriptData['courses'] as $year => $semesters): ?>
                                                    <?php foreach ($semesters as $semester => $courses): ?>
                                                        <?php foreach ($courses as $course): ?>
                                                            <tr>
                                                                <td><?= htmlspecialchars($year) ?></td>
                                                                <td><?= htmlspecialchars($semester) ?></td>
                                                                <td><?= htmlspecialchars($course['course_code']) ?></td>
                                                                <td><?= htmlspecialchars($course['course_name']) ?></td>
                                                                <td><?= htmlspecialchars($course['credits']) ?></td>
                                                                <td><?= htmlspecialchars($course['grade_code']) ?></td>
                                                                <td><?= htmlspecialchars($course['grade_point']) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php endforeach; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr><td colspan="7" class="text-center">No course data available for this transcript.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Summary (Example - you would calculate this based on courses) -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <table class="table table-sm table-borderless">
                                             <tr>
                                                <td><strong>Total Credits Attempted:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['total_credits_attempt'] ?? 'N/A') ?></td>
                                            </tr>
                                             <tr>
                                                <td><strong>Total Credits Earned:</strong></td>
                                                <td><?= htmlspecialchars($transcriptData['total_credits_earned'] ?? 'N/A') ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                         <table class="table table-sm table-borderless">
                                             <tr>
                                                <td><strong>Cumulative GPA:</strong></td>
                                                <td><?= htmlspecialchars(number_format($transcriptData['cumulative_gpa'] ?? 0, 2)) ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- Page Information (Optional, depending on transcript format) -->
                                <div class="text-end text-muted mt-3">
                                     Page <?= htmlspecialchars($transcriptData['page_number'] ?? 1) ?> of <?= htmlspecialchars($transcriptData['total_pages'] ?? 1) ?>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                
                                <!-- Verification Stamp -->
                                <div class="text-center mt-4 p-4 bg-light border">
                                    <h5 class="text-success mb-3">
                                        <i class="fas fa-stamp me-2"></i>
                                        OFFICIAL VERIFICATION STAMP
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Verified By:</strong>
                                            <br>
                                            Juba University ORVS
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Verification Date:</strong>
                                            <br>
                                            <?= date('F j, Y') ?>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Verification Time:</strong>
                                            <br>
                                            <?= date('g:i A') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card border-info">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0">Verification Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Transcript digitally verified
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Student records confirmed
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Academic credentials validated
                                            </li>
                                            <li class="mb-0">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Official university seal verified
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0">Important Notice</h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2">
                                            <strong>This verification is valid for official use.</strong>
                                        </p>
                                        <p class="mb-2">
                                            For additional verification or inquiries, contact:
                                        </p>
                                        <ul class="list-unstyled mb-0">
                                            <li><strong>Email:</strong> registrar@ju.edu.ss</li>
                                            <li><strong>Phone:</strong> +211 123 456 789</li>
                                            <li><strong>Office:</strong> Academic Registry</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php else: ?>
                    <!-- Invalid Transcript -->
                    <div class="verification-result">
                        <div class="text-center mb-4">
                            <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                            <div class="verification-status invalid">
                                ✗ INVALID TRANSCRIPT
                            </div>
                            <p class="text-danger">This transcript could not be verified</p>
                        </div>
                        
                        <div class="card border-danger">
                            <div class="card-header bg-danger text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Verification Failed
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-danger">
                                    <h6>Possible Reasons for Failure:</h6>
                                    <ul class="mb-0">
                                        <li>Invalid transcript ID format</li>
                                        <li>Transcript not found in university records</li>
                                        <li>Transcript may be fraudulent or altered</li>
                                        <li>System error or database connectivity issue</li>
                                    </ul>
                                </div>
                                
                                <div class="text-center">
                                    <p class="mb-3">
                                        <strong>Searched ID:</strong> 
                                        <code><?= htmlspecialchars($transcriptId) ?></code>
                                    </p>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <a href="/" class="btn btn-outline-primary w-100">
                                                <i class="fas fa-search me-2"></i>
                                                Verify Another Transcript
                                            </a>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <button class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#contactModal">
                                                <i class="fas fa-phone me-2"></i>
                                                Contact Support
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Action Buttons -->
                <div class="text-center mt-4">
                    <a href="/" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search me-2"></i>
                        Verify Another Transcript
                    </a>
                    
                    <?php if ($isValid): ?>
                        <button class="btn btn-success me-2" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>
                            Print Verification
                        </button>
                        <button class="btn btn-info">
                            <i class="fas fa-download me-2"></i>
                            Download Report
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Contact Support Modal -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contact Support</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h6>Academic Registry Office</h6>
                        <p class="mb-1"><strong>Email:</strong> registrar@ju.edu.ss</p>
                        <p class="mb-1"><strong>Phone:</strong> +211 123 456 789</p>
                        <p class="mb-3"><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                    </div>
                    <div class="col-12">
                        <h6>For Technical Issues:</h6>
                        <p class="mb-1"><strong>IT Support:</strong> support@ju.edu.ss</p>
                        <p class="mb-1"><strong>Phone:</strong> +211 123 456 790</p>
                        <p class="mb-0"><strong>Available:</strong> 24/7</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="mailto:registrar@ju.edu.ss" class="btn btn-primary">Send Email</a>
            </div>
        </div>
    </div>
</div>

<style>
.verification-result {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    margin: 30px 0;
}

.verification-header {
    text-align: center;
    margin-bottom: 30px;
}

.verification-status.authentic {
    color: #10b981;
    font-size: 1.5rem;
    font-weight: bold;
}

.verification-status.invalid {
    color: #ef4444;
    font-size: 1.5rem;
    font-weight: bold;
}

@media print {
    .btn, .modal, nav, footer {
        display: none !important;
    }
    
    .verification-result {
        box-shadow: none;
        border: 2px solid #000;
    }
}
</style>
