<?php
$userData = getUserData();
$role = strtolower($userData['role']);
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <div class="p-3">
                <h5 class="text-primary">Staff Portal</h5>
                <p class="text-muted small"><?= htmlspecialchars($userData['role']) ?></p>
                <hr>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="/sta/dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Dashboard
                        </a>
                    </li>
                    
                    <?php if ($role === 'lecturer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#courses">
                                <i class="fas fa-book me-2"></i>
                                My Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#grades">
                                <i class="fas fa-edit me-2"></i>
                                Grade Entry
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#students">
                                <i class="fas fa-users me-2"></i>
                                Student Lists
                            </a>
                        </li>
                    <?php elseif ($role === 'academic registrar'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#registrations">
                                <i class="fas fa-user-plus me-2"></i>
                                Student Registration
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#transcripts">
                                <i class="fas fa-certificate me-2"></i>
                                Transcript Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#records">
                                <i class="fas fa-file-alt me-2"></i>
                                Academic Records
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#disputes">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Result Disputes
                            </a>
                        </li>
                    <?php elseif ($role === 'vice chancellor'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#analytics">
                                <i class="fas fa-chart-bar me-2"></i>
                                Analytics
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#reports">
                                <i class="fas fa-file-chart me-2"></i>
                                Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#policies">
                                <i class="fas fa-gavel me-2"></i>
                                Policies
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#administration">
                                <i class="fas fa-cogs me-2"></i>
                                Administration
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">
                            <i class="fas fa-user me-2"></i>
                            Profile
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
                        <h2>Welcome, <?= htmlspecialchars($userData['name']) ?>!</h2>
                        <p class="text-muted mb-0"><?= htmlspecialchars($userData['role']) ?> - <?= htmlspecialchars($userData['department']) ?></p>
                    </div>
                    <button class="btn btn-outline-primary d-md-none" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                
                <!-- Role-based Dashboard Content -->
                <?php if ($role === 'lecturer'): ?>
                    <!-- Lecturer Dashboard -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card lecturer-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-book role-icon"></i>
                                    <h3>6</h3>
                                    <p class="mb-0">Active Courses</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card lecturer-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-users role-icon"></i>
                                    <h3>180</h3>
                                    <p class="mb-0">Total Students</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card lecturer-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-clipboard-check role-icon"></i>
                                    <h3>12</h3>
                                    <p class="mb-0">Pending Grades</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card lecturer-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar role-icon"></i>
                                    <h3>3</h3>
                                    <p class="mb-0">Classes Today</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activities -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-list me-2"></i>
                                        My Courses
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Course Code</th>
                                                    <th>Course Name</th>
                                                    <th>Students</th>
                                                    <th>Schedule</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>CSC301</td>
                                                    <td>Database Systems</td>
                                                    <td>32</td>
                                                    <td>Mon 9:00-11:00</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary">Manage</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>CSC302</td>
                                                    <td>Software Engineering</td>
                                                    <td>28</td>
                                                    <td>Tue 2:00-4:00</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary">Manage</button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>CSC303</td>
                                                    <td>Computer Networks</td>
                                                    <td>30</td>
                                                    <td>Wed 10:00-12:00</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary">Manage</button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>
                                            Enter Grades
                                        </button>
                                        <button class="btn btn-success">
                                            <i class="fas fa-users me-2"></i>
                                            View Attendance
                                        </button>
                                        <button class="btn btn-info">
                                            <i class="fas fa-file-upload me-2"></i>
                                            Upload Materials
                                        </button>
                                        <button class="btn btn-warning">
                                            <i class="fas fa-bell me-2"></i>
                                            Send Announcement
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php elseif ($role === 'academic registrar'): ?>
                    <!-- Academic Registrar Dashboard -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card ar-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-graduate role-icon"></i>
                                    <h3>1,245</h3>
                                    <p class="mb-0">Total Students</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card ar-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-plus role-icon"></i>
                                    <h3>89</h3>
                                    <p class="mb-0">New Registrations</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card ar-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-certificate role-icon"></i>
                                    <h3>23</h3>
                                    <p class="mb-0">Transcript Requests</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card ar-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-exclamation-triangle role-icon"></i>
                                    <h3>5</h3>
                                    <p class="mb-0">Pending Disputes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activities -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent Registrations</h5>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <h6 class="mb-1">John Doe</h6>
                                                <small>JU/IT/2024/0089</small>
                                            </div>
                                            <span class="badge bg-success">Approved</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <h6 class="mb-1">Jane Smith</h6>
                                                <small>JU/IT/2024/0090</small>
                                            </div>
                                            <span class="badge bg-warning">Pending</span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <h6 class="mb-1">Mark Johnson</h6>
                                                <small>JU/IT/2024/0091</small>
                                            </div>
                                            <span class="badge bg-info">Review</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Pending Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-outline-primary d-flex justify-content-between align-items-center">
                                            <span>Transcript Requests</span>
                                            <span class="badge bg-primary">23</span>
                                        </button>
                                        <button class="btn btn-outline-warning d-flex justify-content-between align-items-center">
                                            <span>Result Disputes</span>
                                            <span class="badge bg-warning">5</span>
                                        </button>
                                        <button class="btn btn-outline-info d-flex justify-content-between align-items-center">
                                            <span>Registration Reviews</span>
                                            <span class="badge bg-info">12</span>
                                        </button>
                                        <button class="btn btn-outline-success d-flex justify-content-between align-items-center">
                                            <span>Graduation Clearance</span>
                                            <span class="badge bg-success">8</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                <?php elseif ($role === 'vice chancellor'): ?>
                    <!-- Vice Chancellor Dashboard -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card vc-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-university role-icon"></i>
                                    <h3>4,850</h3>
                                    <p class="mb-0">Total Enrollment</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card vc-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-chalkboard-teacher role-icon"></i>
                                    <h3>156</h3>
                                    <p class="mb-0">Faculty Members</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card vc-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-line role-icon"></i>
                                    <h3>3.2</h3>
                                    <p class="mb-0">Average GPA</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card staff-role-card vc-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-graduation-cap role-icon"></i>
                                    <h3>92%</h3>
                                    <p class="mb-0">Graduation Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Executive Dashboard -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">University Performance Overview</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Student Satisfaction</h6>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-success" style="width: 87%">87%</div>
                                            </div>
                                            
                                            <h6>Faculty Performance</h6>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-info" style="width: 91%">91%</div>
                                            </div>
                                            
                                            <h6>Resource Utilization</h6>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-warning" style="width: 76%">76%</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Budget Allocation</h6>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-primary" style="width: 68%">68%</div>
                                            </div>
                                            
                                            <h6>Research Output</h6>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-success" style="width: 84%">84%</div>
                                            </div>
                                            
                                            <h6>Industry Partnerships</h6>
                                            <div class="progress mb-3">
                                                <div class="progress-bar bg-info" style="width: 72%">72%</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Executive Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary">
                                            <i class="fas fa-chart-bar me-2"></i>
                                            View Analytics
                                        </button>
                                        <button class="btn btn-success">
                                            <i class="fas fa-file-alt me-2"></i>
                                            Generate Reports
                                        </button>
                                        <button class="btn btn-info">
                                            <i class="fas fa-cogs me-2"></i>
                                            System Settings
                                        </button>
                                        <button class="btn btn-warning">
                                            <i class="fas fa-bullhorn me-2"></i>
                                            University Announcements
                                        </button>
                                        <button class="btn btn-secondary">
                                            <i class="fas fa-gavel me-2"></i>
                                            Policy Management
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Recent Announcements -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-bullhorn me-2"></i>
                            Recent Announcements
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="border-start border-primary ps-3 mb-3">
                                    <h6 class="mb-1">End of Semester Examinations</h6>
                                    <small class="text-muted">Posted 2 days ago by Academic Registrar</small>
                                    <p class="mb-0 mt-2">Examination schedules have been published...</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border-start border-success ps-3 mb-3">
                                    <h6 class="mb-1">Faculty Meeting</h6>
                                    <small class="text-muted">Posted 5 days ago by Dean</small>
                                    <p class="mb-0 mt-2">Monthly faculty meeting scheduled for...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
