<?php $userData = getUserData(); ?>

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
                        <a class="nav-link active" href="/stu/transcript">
                            <i class="fas fa-certificate me-2"></i>
                            Transcript
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/stu/results">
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
                    <h2>Official Transcript</h2>
                    <div>
                        <button class="btn btn-outline-primary me-2" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>
                            Print
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>
                            Download PDF
                        </button>
                    </div>
                </div>
                
                <!-- Transcript Document -->
                <div class="card">
                    <div class="card-body p-5">
                        <!-- Header -->
                        <div class="text-center mb-5">
                            <h3 class="text-primary mb-2">JUBA UNIVERSITY</h3>
                            <h4 class="mb-2">Faculty of Information Technology</h4>
                            <h5 class="text-muted">OFFICIAL ACADEMIC TRANSCRIPT</h5>
                            <hr class="w-50 mx-auto">
                        </div>
                        
                        <!-- Student Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Student Name:</strong></td>
                                        <td><?= htmlspecialchars($userData['name']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Registration Number:</strong></td>
                                        <td><?= htmlspecialchars($userData['reg_number']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Program:</strong></td>
                                        <td><?= htmlspecialchars($userData['program']) ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Date of Birth:</strong></td>
                                        <td>January 15, 2001</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Admission Date:</strong></td>
                                        <td>September 2021</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Expected Graduation:</strong></td>
                                        <td>July 2025</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Academic Record -->
                        <h5 class="mb-3">Academic Record</h5>
                        
                        <!-- Year 1 -->
                        <div class="mb-4">
                            <h6 class="bg-light p-2 mb-2">Academic Year 2021/2022</h6>
                            
                            <div class="mb-3">
                                <strong>Semester 1</strong>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credits</th>
                                            <th>Grade</th>
                                            <th>Points</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>CSC101</td>
                                            <td>Introduction to Computer Science</td>
                                            <td>3</td>
                                            <td>A</td>
                                            <td>4.0</td>
                                        </tr>
                                        <tr>
                                            <td>CSC102</td>
                                            <td>Programming Fundamentals</td>
                                            <td>4</td>
                                            <td>B+</td>
                                            <td>3.5</td>
                                        </tr>
                                        <tr>
                                            <td>MTH101</td>
                                            <td>Calculus I</td>
                                            <td>3</td>
                                            <td>A-</td>
                                            <td>3.7</td>
                                        </tr>
                                        <tr>
                                            <td>ENG101</td>
                                            <td>English Composition</td>
                                            <td>3</td>
                                            <td>B+</td>
                                            <td>3.5</td>
                                        </tr>
                                        <tr>
                                            <td>PHY101</td>
                                            <td>Physics I</td>
                                            <td>3</td>
                                            <td>B</td>
                                            <td>3.0</td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="2">Semester Totals</th>
                                            <th>16</th>
                                            <th>GPA: 3.54</th>
                                            <th>56.6</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Semester 2</strong>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credits</th>
                                            <th>Grade</th>
                                            <th>Points</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>CSC103</td>
                                            <td>Data Structures</td>
                                            <td>4</td>
                                            <td>A-</td>
                                            <td>3.7</td>
                                        </tr>
                                        <tr>
                                            <td>CSC104</td>
                                            <td>Digital Logic Design</td>
                                            <td>3</td>
                                            <td>B+</td>
                                            <td>3.5</td>
                                        </tr>
                                        <tr>
                                            <td>MTH102</td>
                                            <td>Calculus II</td>
                                            <td>3</td>
                                            <td>B+</td>
                                            <td>3.5</td>
                                        </tr>
                                        <tr>
                                            <td>STA101</td>
                                            <td>Statistics</td>
                                            <td>3</td>
                                            <td>A</td>
                                            <td>4.0</td>
                                        </tr>
                                        <tr>
                                            <td>PHY102</td>
                                            <td>Physics II</td>
                                            <td>3</td>
                                            <td>B</td>
                                            <td>3.0</td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="2">Semester Totals</th>
                                            <th>16</th>
                                            <th>GPA: 3.54</th>
                                            <th>56.8</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <div class="text-end mb-3">
                                <strong>Academic Year GPA: 3.54</strong>
                            </div>
                        </div>
                        
                        <!-- Cumulative Summary -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Cumulative Summary</h6>
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td>Total Credits Earned:</td>
                                                <td><strong>90</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Total Credits Attempted:</td>
                                                <td><strong>96</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Cumulative GPA:</td>
                                                <td><strong>3.75</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Academic Standing:</td>
                                                <td><strong>Good Standing</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Grading Scale</h6>
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td>A:</td>
                                                <td>4.0 (85-100%)</td>
                                            </tr>
                                            <tr>
                                                <td>A-:</td>
                                                <td>3.7 (80-84%)</td>
                                            </tr>
                                            <tr>
                                                <td>B+:</td>
                                                <td>3.5 (75-79%)</td>
                                            </tr>
                                            <tr>
                                                <td>B:</td>
                                                <td>3.0 (70-74%)</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="row mt-5">
                            <div class="col-md-6">
                                <div class="border-top pt-3">
                                    <small>
                                        <strong>Academic Registrar</strong><br>
                                        Juba University<br>
                                        Date: <?= date('F j, Y') ?>
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="border-top pt-3">
                                    <small>
                                        <strong>Official Seal</strong><br>
                                        Transcript ID: JU-TRS-<?= rand(100000, 999999) ?><br>
                                        Page 1 of 1
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Request Options -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                                <h5>Request Official Copy</h5>
                                <p class="text-muted">Send official transcript to institutions</p>
                                <button class="btn btn-primary">Submit Request</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-shield-alt fa-2x text-success mb-3"></i>
                                <h5>Verify Authenticity</h5>
                                <p class="text-muted">Verify this transcript online</p>
                                <button class="btn btn-success" onclick="window.open('/', '_blank')">Verify Online</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
