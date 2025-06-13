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
                        <a class="nav-link active" href="/stu/calendar">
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
                    <h2>Academic Calendar</h2>
                    <div>
                        <button class="btn btn-outline-primary me-2">
                            <i class="fas fa-download me-2"></i>
                            Export Calendar
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-sync me-2"></i>
                            Sync to Device
                        </button>
                    </div>
                </div>
                
                <!-- Current Semester Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-calendar-check me-2"></i>
                                    Current Semester
                                </h5>
                                <h3>AY2024/2025 - Semester 1</h3>
                                <p class="mb-0">September 2, 2024 - December 16, 2024</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Next Important Date
                                </h5>
                                <h3>End of Semester Exams</h3>
                                <p class="mb-0">December 2, 2024 - 8 days remaining</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Calendar View Toggle -->
                <div class="card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Academic Events
                            </h5>
                            <div class="btn-group" role="group">
                                <input type="radio" class="btn-check" name="calendarView" id="monthView" checked>
                                <label class="btn btn-outline-primary" for="monthView">Month</label>
                                
                                <input type="radio" class="btn-check" name="calendarView" id="listView">
                                <label class="btn btn-outline-primary" for="listView">List</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Month View -->
                        <div id="monthViewContent">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <h4>November 2024</h4>
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            
                            <!-- Simple Calendar Grid -->
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">Sun</th>
                                            <th class="text-center">Mon</th>
                                            <th class="text-center">Tue</th>
                                            <th class="text-center">Wed</th>
                                            <th class="text-center">Thu</th>
                                            <th class="text-center">Fri</th>
                                            <th class="text-center">Sat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-muted p-2">27</td>
                                            <td class="text-muted p-2">28</td>
                                            <td class="text-muted p-2">29</td>
                                            <td class="text-muted p-2">30</td>
                                            <td class="text-muted p-2">31</td>
                                            <td class="p-2">1</td>
                                            <td class="p-2">2</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">3</td>
                                            <td class="p-2">4</td>
                                            <td class="p-2">5</td>
                                            <td class="p-2">6</td>
                                            <td class="p-2">7</td>
                                            <td class="p-2">8</td>
                                            <td class="p-2">9</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">10</td>
                                            <td class="p-2">11</td>
                                            <td class="p-2">12</td>
                                            <td class="p-2">13</td>
                                            <td class="p-2">14</td>
                                            <td class="p-2 bg-warning">
                                                15
                                                <br>
                                                <small class="text-dark">Mid-term</small>
                                            </td>
                                            <td class="p-2">16</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">17</td>
                                            <td class="p-2">18</td>
                                            <td class="p-2">19</td>
                                            <td class="p-2">20</td>
                                            <td class="p-2">21</td>
                                            <td class="p-2 bg-info text-white">
                                                22
                                                <br>
                                                <small>Holiday</small>
                                            </td>
                                            <td class="p-2">23</td>
                                        </tr>
                                        <tr>
                                            <td class="p-2">24</td>
                                            <td class="p-2">25</td>
                                            <td class="p-2">26</td>
                                            <td class="p-2">27</td>
                                            <td class="p-2">28</td>
                                            <td class="p-2">29</td>
                                            <td class="p-2">30</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- List View -->
                        <div id="listViewContent" style="display: none;">
                            <?php $calendar = getAcademicCalendar(); ?>
                            <?php foreach ($calendar as $event): ?>
                                <div class="calendar-event <?= $event['status'] ?> mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($event['event']) ?></h6>
                                            <p class="mb-1 text-muted"><?= htmlspecialchars($event['date']) ?></p>
                                            <span class="badge <?= $event['status'] === 'completed' ? 'bg-success' : 'bg-warning' ?>">
                                                <?= ucfirst($event['status']) ?>
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <?php if ($event['status'] === 'upcoming'): ?>
                                                <button class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-bell me-1"></i>
                                                    Remind Me
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Upcoming Events -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    Upcoming Events
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                        <div>
                                            <h6 class="mb-1">End of Semester Exams</h6>
                                            <small class="text-muted">December 2 - 16, 2024</small>
                                        </div>
                                        <span class="badge bg-danger">8 days</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                        <div>
                                            <h6 class="mb-1">Semester Break</h6>
                                            <small class="text-muted">December 17 - January 5, 2025</small>
                                        </div>
                                        <span class="badge bg-info">25 days</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                        <div>
                                            <h6 class="mb-1">Semester 2 Registration</h6>
                                            <small class="text-muted">January 6 - 15, 2025</small>
                                        </div>
                                        <span class="badge bg-warning">35 days</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-bookmark me-2"></i>
                                    My Schedule
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item border-0 px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Database Systems</h6>
                                                <small class="text-muted">Monday, 9:00 AM - 11:00 AM</small>
                                            </div>
                                            <span class="badge bg-primary">CSC301</span>
                                        </div>
                                    </div>
                                    <div class="list-group-item border-0 px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Software Engineering</h6>
                                                <small class="text-muted">Tuesday, 2:00 PM - 4:00 PM</small>
                                            </div>
                                            <span class="badge bg-success">CSC302</span>
                                        </div>
                                    </div>
                                    <div class="list-group-item border-0 px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">Computer Networks</h6>
                                                <small class="text-muted">Wednesday, 10:00 AM - 12:00 PM</small>
                                            </div>
                                            <span class="badge bg-info">CSC303</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        View Full Schedule
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle between month and list view
    $('input[name="calendarView"]').change(function() {
        if ($(this).attr('id') === 'monthView') {
            $('#monthViewContent').show();
            $('#listViewContent').hide();
        } else {
            $('#monthViewContent').hide();
            $('#listViewContent').show();
        }
    });
});
</script>
