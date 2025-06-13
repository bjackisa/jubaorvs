<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">
                    Welcome to Juba University
                </h1>
                <p class="lead mb-5">
                    Online Results Verification System - Faculty of Information Technology
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-5 mb-3">
                        <a href="/stu/login" class="btn btn-light btn-lg w-100">
                            <i data-lucide="graduation-cap" class="me-2"></i>
                            Student Portal
                        </a>
                    </div>
                    <div class="col-md-5 mb-3">
                        <a href="/sta/login" class="btn btn-outline-light btn-lg w-100">
                            <i data-lucide="users" class="me-2"></i>
                            Staff Portal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Noticeboard -->
            <div class="card mb-5">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i data-lucide="megaphone" class="me-2"></i>
                        Noticeboard
                    </h4>
                </div>
                <div class="card-body">
                    <div id="announcements-container">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading announcements...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Calendar -->
            <div class="card mb-5">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0">
                        <i data-lucide="calendar" class="me-2"></i>
                        Academic Calendar
                    </h4>
                </div>
                <div class="card-body">
                    <?php $calendar = getAcademicCalendar(); ?>
                    <?php foreach ($calendar as $event): ?>
                        <div class="calendar-event <?= $event['status'] ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= htmlspecialchars($event['event']) ?></strong>
                                </div>
                                <div class="text-muted">
                                    <?= htmlspecialchars($event['date']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Transcript Verification -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i data-lucide="shield-check" class="me-2"></i>
                        Verify Transcript
                    </h5>
                </div>
                <div class="card-body">
                    <form id="transcriptVerificationForm">
                        <div class="mb-3">
                            <label for="transcript_id" class="form-label">Transcript ID</label>
                            <input type="text" class="form-control" id="transcript_id" 
                                   placeholder="JU-TRS-XXXXXX" required>
                            <div class="form-text">Format: JU-TRS-XXXXXX</div>
                        </div>
                        
                        <div class="captcha-container">
                            <img id="captcha-image" src="/captcha" alt="Captcha" class="mb-2">
                            <br>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshCaptcha()">
                                <i data-lucide="refresh-cw" class="me-1"></i>
                                Refresh
                            </button>
                        </div>
                        
                        <div class="mb-3">
                            <label for="captcha" class="form-label">Enter the answer</label>
                            <input type="number" class="form-control" id="captcha" required>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100">
                            <i data-lucide="check" class="me-2"></i>
                            Verify Transcript
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-link me-2"></i>
                        Quick Links
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="/stu/login" class="list-group-item list-group-item-action">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Student Login
                        </a>
                        <a href="/sta/login" class="list-group-item list-group-item-action">
                            <i class="fas fa-user-tie me-2"></i>
                            Staff Login
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-download me-2"></i>
                            Download Forms
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-phone me-2"></i>
                            Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
