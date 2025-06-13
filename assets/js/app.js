$(document).ready(function() {
    // Load announcements on homepage
    if (window.location.pathname === '/') {
        loadAnnouncements();
    }
    
    // Handle student login
    $('#studentLoginForm').submit(function(e) {
        e.preventDefault();
        const regNumber = $('#reg_number').val();
        
        $.post('/stu/login', { reg_number: regNumber })
            .done(function(response) {
                if (response.success) {
                    $('#loginStep').hide();
                    $('#otpStep').show();
                    showAlert('success', response.message);
                } else {
                    showAlert('danger', response.message);
                }
            })
            .fail(function() {
                showAlert('danger', 'An error occurred. Please try again.');
            });
    });
    
    // Handle student OTP verification
    $('#studentOtpForm').submit(function(e) {
        e.preventDefault();
        const otp = $('#otp').val();
        
        $.post('/stu/verify-otp', { otp: otp })
            .done(function(response) {
                if (response.success) {
                    window.location.href = response.redirect;
                } else {
                    showAlert('danger', response.message);
                }
            })
            .fail(function() {
                showAlert('danger', 'An error occurred. Please try again.');
            });
    });
    
    // Handle staff login
    $('#staffLoginForm').submit(function(e) {
        e.preventDefault();
        const staffId = $('#staff_id').val();
        
        $.post('/sta/login', { staff_id: staffId })
            .done(function(response) {
                if (response.success) {
                    $('#loginStep').hide();
                    $('#otpStep').show();
                    showAlert('success', response.message);
                } else {
                    showAlert('danger', response.message);
                }
            })
            .fail(function() {
                showAlert('danger', 'An error occurred. Please try again.');
            });
    });
    
    // Handle staff OTP verification
    $('#staffOtpForm').submit(function(e) {
        e.preventDefault();
        const otp = $('#otp').val();
        
        $.post('/sta/verify-otp', { otp: otp })
            .done(function(response) {
                if (response.success) {
                    window.location.href = response.redirect;
                } else {
                    showAlert('danger', response.message);
                }
            })
            .fail(function() {
                showAlert('danger', 'An error occurred. Please try again.');
            });
    });
    
    // Handle transcript verification
    $('#transcriptVerificationForm').submit(function(e) {
        e.preventDefault();
        const transcriptId = $('#transcript_id').val();
        const captcha = $('#captcha').val();
        
        $.post('/verify-transcript', { 
            transcript_id: transcriptId, 
            captcha: captcha 
        })
            .done(function(response) {
                if (response.success) {
                    window.location.href = response.redirect;
                } else {
                    showAlert('danger', response.message);
                    refreshCaptcha();
                }
            })
            .fail(function() {
                showAlert('danger', 'An error occurred. Please try again.');
                refreshCaptcha();
            });
    });
    
    // Handle result dispute
    $('.dispute-btn').click(function() {
        const courseCode = $(this).data('course');
        const semester = $(this).data('semester');
        const year = $(this).data('year');
        
        const reason = prompt('Please provide a reason for disputing this result:');
        if (reason) {
            $.post('/api/dispute-result', {
                course_code: courseCode,
                semester: semester,
                year: year,
                reason: reason
            })
                .done(function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                    } else {
                        showAlert('danger', response.message);
                    }
                })
                .fail(function() {
                    showAlert('danger', 'An error occurred. Please try again.');
                });
        }
    });
});

function loadAnnouncements() {
    $.get('/api/announcements')
        .done(function(data) {
            const container = $('#announcements-container');
            container.empty();
            
            // Handle case where response may contain PHP warnings
            let announcements = data;
            if (typeof data === 'string') {
                try {
                    const jsonStart = data.indexOf('[');
                    const jsonEnd = data.lastIndexOf(']') + 1;
                    if (jsonStart !== -1 && jsonEnd > 0) {
                        announcements = JSON.parse(data.substring(jsonStart, jsonEnd));
                    } else {
                        throw new Error('No valid JSON found');
                    }
                } catch (e) {
                    container.html('<p class="text-danger">Error loading announcements. Please refresh the page.</p>');
                    return;
                }
            }
            
            if (!Array.isArray(announcements)) {
                container.html('<p class="text-muted">No announcements available.</p>');
                return;
            }
            
            announcements.forEach(function(announcement) {
                const card = `
                    <div class="card announcement-card" onclick="showAnnouncementModal(${announcement.id})">
                        <div class="card-body">
                            <h6 class="card-title mb-1">${announcement.title}</h6>
                            <small class="text-muted">
                                Posted by ${announcement.posted_by} • ${announcement.posted_time}
                            </small>
                        </div>
                    </div>
                `;
                container.append(card);
            });
        })
        .fail(function() {
            $('#announcements-container').html('<p class="text-muted">Unable to load announcements.</p>');
        });
}

function showAnnouncementModal(id) {
    $.get('/api/announcements')
        .done(function(announcements) {
            const announcement = announcements.find(a => a.id === id);
            if (announcement) {
                $('#announcementModalTitle').text(announcement.title);
                $('#announcementModalBody').html(`
                    <p>${announcement.content}</p>
                    <hr>
                    <small class="text-muted">
                        Posted by <strong>${announcement.posted_by}</strong> • ${announcement.posted_time}
                    </small>
                `);
                $('#announcementModal').modal('show');
            }
        });
}

function refreshCaptcha() {
    $('#captcha-image').attr('src', '/captcha?' + new Date().getTime());
}

function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('#alerts-container').html(alertHtml);
    
    // Auto-hide success alerts after 5 seconds
    if (type === 'success') {
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
}

// Initialize tooltips and popovers
$(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();
    $('[data-bs-toggle="popover"]').popover();
});

// Sidebar toggle for mobile
function toggleSidebar() {
    $('#sidebar').toggleClass('show');
}

// Auto-refresh captcha every 2 minutes
setInterval(function() {
    if ($('#captcha-image').length > 0) {
        refreshCaptcha();
    }
}, 120000);
