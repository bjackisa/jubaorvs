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
                        <a class="nav-link active" href="/stu/degree-audit">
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
                    <h2>Degree Audit</h2>
                    <button class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>
                        Download Report
                    </button>
                </div>
                
                <!-- Progress Summary -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card text-center bg-primary text-white">
                            <div class="card-body">
                                <h3>75%</h3>
                                <p class="mb-0">Overall Progress</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body">
                                <h3>90</h3>
                                <p class="mb-0">Credits Earned</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-center bg-warning text-white">
                            <div class="card-body">
                                <h3>30</h3>
                                <p class="mb-0">Credits Remaining</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-center bg-info text-white">
                            <div class="card-body">
                                <h3>3.75</h3>
                                <p class="mb-0">Cumulative GPA</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Requirements Progress -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>
                            Graduation Requirements
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Core Courses -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Core Courses (60 credits)</h6>
                                <span class="badge bg-success">54/60 completed</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success" style="width: 90%"></div>
                            </div>
                            <small class="text-muted">6 credits remaining</small>
                        </div>
                        
                        <!-- Electives -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Elective Courses (30 credits)</h6>
                                <span class="badge bg-warning">18/30 completed</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                            </div>
                            <small class="text-muted">12 credits remaining</small>
                        </div>
                        
                        <!-- General Education -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">General Education (18 credits)</h6>
                                <span class="badge bg-success">18/18 completed</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                            <small class="text-success">Requirement fulfilled</small>
                        </div>
                        
                        <!-- Capstone Project -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Capstone Project (12 credits)</h6>
                                <span class="badge bg-secondary">0/12 completed</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-secondary" style="width: 0%"></div>
                            </div>
                            <small class="text-muted">Available in final year</small>
                        </div>
                    </div>
                </div>
                
                <!-- Course History -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            Course History
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Credits</th>
                                        <th>Grade</th>
                                        <th>Semester</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>CSC101</td>
                                        <td>Introduction to Computer Science</td>
                                        <td>3</td>
                                        <td><span class="grade-badge grade-A">A</span></td>
                                        <td>AY2022 - Sem 1</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>CSC102</td>
                                        <td>Programming Fundamentals</td>
                                        <td>4</td>
                                        <td><span class="grade-badge grade-B">B+</span></td>
                                        <td>AY2022 - Sem 1</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>MTH101</td>
                                        <td>Calculus I</td>
                                        <td>3</td>
                                        <td><span class="grade-badge grade-A">A-</span></td>
                                        <td>AY2022 - Sem 1</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>CSC301</td>
                                        <td>Database Systems</td>
                                        <td>3</td>
                                        <td><span class="grade-badge grade-A">A</span></td>
                                        <td>AY2024 - Sem 1</td>
                                        <td><span class="badge bg-primary">In Progress</span></td>
                                    </tr>
                                    <tr>
                                        <td>CSC302</td>
                                        <td>Software Engineering</td>
                                        <td>3</td>
                                        <td><span class="grade-badge grade-B">B+</span></td>
                                        <td>AY2024 - Sem 1</td>
                                        <td><span class="badge bg-primary">In Progress</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Recommendations -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-lightbulb me-2"></i>
                            Recommendations
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Next Semester Recommendations:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Enroll in CSC303 (Computer Networks) - Core requirement</li>
                                <li>Consider CSC304 (Web Development) - Elective option</li>
                                <li>Complete remaining general education requirements</li>
                                <li>Start planning for capstone project in Year 4</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Important Notes:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Minimum 2.0 GPA required for graduation</li>
                                <li>All core courses must be completed with C or better</li>
                                <li>Maximum 7 years to complete degree program</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
