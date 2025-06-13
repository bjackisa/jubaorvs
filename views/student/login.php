<div class="container">
    <div class="login-container">
        <div class="login-header">
            <h3 class="mb-0">
                <i class="fas fa-graduation-cap me-2"></i>
                Student Portal
            </h3>
            <p class="mb-0 mt-2">Sign in to access your academic information</p>
        </div>
        
        <div class="login-body">
            <!-- Step 1: Registration Number -->
            <div id="loginStep">
                <form id="studentLoginForm">
                    <div class="mb-3">
                        <label for="reg_number" class="form-label">Registration Number</label>
                        <input type="text" class="form-control" id="reg_number" 
                               placeholder="e.g., JU/IT/2021/0123" required>
                        <div class="form-text">Enter your university registration number</div>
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
                    <i class="fas fa-mobile-alt fa-2x text-primary mb-2"></i>
                    <p class="mb-0">OTP sent to your university email</p>
                    <small class="text-muted">Check your email for the verification code</small>
                </div>
                
                <form id="studentOtpForm">
                    <div class="mb-3">
                        <label for="otp" class="form-label">Enter OTP</label>
                        <input type="text" class="form-control text-center" id="otp" 
                               placeholder="123456" maxlength="6" required>
                        <div class="form-text">Use <strong>123456</strong> for demo purposes</div>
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
</div>
