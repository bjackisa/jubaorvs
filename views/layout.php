<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juba University - Online Results Verification System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i data-lucide="graduation-cap"></i>
                Juba University ORVS
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isLoggedIn()): ?>
                        <?php $userData = getUserData(); ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i data-lucide="user" class="me-1"></i>
                                <?= htmlspecialchars($userData['name']) ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php if (getUserType() === 'student'): ?>
                                    <li><a class="dropdown-item" href="/stu/profile">Profile</a></li>
                                    <li><a class="dropdown-item" href="/stu/dashboard">Dashboard</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="/sta/dashboard">Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/logout">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/stu/login">Student Portal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/sta/login">Staff Portal</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div id="alerts-container"></div>
        <?php include "views/$view.php"; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 Juba University. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="social-icon"><i data-lucide="facebook"></i></a>
                    <a href="#" class="social-icon"><i data-lucide="twitter"></i></a>
                    <a href="#" class="social-icon"><i data-lucide="linkedin"></i></a>
                    <a href="#" class="social-icon"><i data-lucide="instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Announcement Modal -->
    <div class="modal fade" id="announcementModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="announcementModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="announcementModalBody">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="/assets/js/app.js"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
