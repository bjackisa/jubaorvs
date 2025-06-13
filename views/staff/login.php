<div class="container">
    <div class="login-container">
        <div class="login-header">
            <h3 class="mb-0">
                <i class="fas fa-chalkboard-teacher me-2"></i>
                Staff Portal
            </h3>
            <p class="mb-0 mt-2">Sign in to access administrative functions</p>
        </div>
        
        <div class="login-body">
            <!-- Step 1: Staff ID -->
            <div id="loginStep">
                <form id="staffLoginForm">
                    <div class="mb-3">
                        <label for="staff_id" class="form-label">Staff ID</label>
                        <input type="text" class="form-control" id="staff_id" 
                               placeholder="e.g., LECTURER, AR, VC" required>
                        <div class="form-text">
                            Enter your university staff ID
                            <br>
                            <small class="text-muted">Demo IDs: LECTURER, AR, VC</small>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-arrow-right me-2"></i>
                        Continue
                    </button>
                </form>
            </div>
            
            <!-- Step 2: OTP Verification -->
            <div id="otpStep" style="display: none;">
                <div class="otp-container">
                    <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                    <p class="mb-0">OTP sent to your university email</p>
                    <small class="text-muted">Check your email for the verification code</small>
                </div>
                
                <form id="staffOtpForm">
                    <div class="mb-3">
                        <label for="otp" class="form-label">Enter OTP</label>
                        <input type="text" class="form-control text-center" id="otp" 
                               placeholder="654321" maxlength="6" required>
                        <div class="form-text">Use <strong>654321</strong> for demo purposes</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Verify & Login
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <button type="button" class="btn btn-link" onclick="$('#otpStep').hide(); $('#loginStep').show();">
                        <i class="fas fa-arrow-left me-1"></i>
                        Back to login
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <a href="/" class="btn btn-outline-secondary">
            <i class="fas fa-home me-2"></i>
            Back to Home
        </a>
    </div>
    
    <!-- Staff Access Information -->
    <div class="row mt-4">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Staff Access Levels
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <i class="fas fa-chalkboard-teacher fa-2x text-primary mb-2"></i>
                            <h6>Lecturer</h6>
                            <small class="text-muted">Course management, grade entry, student records</small>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <i class="fas fa-clipboard-list fa-2x text-success mb-2"></i>
                            <h6>Academic Registrar</h6>
                            <small class="text-muted">Student registration, transcript management, academic records</small>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <i class="fas fa-crown fa-2x text-warning mb-2"></i>
                            <h6>Vice Chancellor</h6>
                            <small class="text-muted">Full administrative access, reports, policy management</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
