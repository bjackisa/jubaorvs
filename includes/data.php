<?php
function getAnnouncements() {
    return [
        [
            'id' => 1,
            'title' => 'End of Semester Examinations Schedule',
            'content' => 'The end of semester examinations for AY2024/2025 Semester 1 will commence on December 2nd, 2024. All students are required to check their examination timetables on the student portal.',
            'posted_by' => 'Academic Registrar',
            'posted_time' => '2 days ago'
        ],
        [
            'id' => 2,
            'title' => 'Registration Deadline Extension',
            'content' => 'The registration deadline for Semester 2 has been extended to January 15th, 2025. Late registration fees will apply after this date.',
            'posted_by' => 'Registrar Office',
            'posted_time' => '1 week ago'
        ],
        [
            'id' => 3,
            'title' => 'Library Hours Update',
            'content' => 'The university library will now operate 24/7 during examination periods. Please bring your student ID for access.',
            'posted_by' => 'Library Services',
            'posted_time' => '1 week ago'
        ],
        [
            'id' => 4,
            'title' => 'IT Faculty Graduation Ceremony',
            'content' => 'The Faculty of Information Technology graduation ceremony will be held on December 20th, 2024, at the Main Campus Auditorium.',
            'posted_by' => 'Dean, Faculty of IT',
            'posted_time' => '2 weeks ago'
        ],
        [
            'id' => 5,
            'title' => 'Fee Payment Reminder',
            'content' => 'All outstanding fees must be cleared before the end of semester examinations. Contact the finance office for payment arrangements.',
            'posted_by' => 'Finance Office',
            'posted_time' => '3 weeks ago'
        ]
    ];
}

function getStudentData($regNumber) {
    return [
        'reg_number' => $regNumber,
        'name' => 'John Doe',
        'email' => strtolower(str_replace('-', '', $regNumber)) . '@student.ju.edu.ss',
        'program' => 'Bachelor of Science in Information Technology',
        'year' => '3rd Year',
        'semester' => 'Semester 1',
        'gpa' => '3.75',
        'status' => 'Active'
    ];
}

function getStaffData($staffId) {
    $roles = ['lecturer' => 'Lecturer', 'ar' => 'Academic Registrar', 'vc' => 'Vice Chancellor'];
    $role = array_key_exists(strtolower($staffId), $roles) ? $roles[strtolower($staffId)] : 'Lecturer';
    
    return [
        'staff_id' => $staffId,
        'name' => 'Dr. Jane Smith',
        'email' => strtolower($staffId) . '@ju.edu.ss',
        'role' => $role,
        'department' => 'Faculty of Information Technology',
        'status' => 'Active'
    ];
}

function verifyTranscriptId($transcriptId) {
    // Mock verification - in real system, this would check against database
    return preg_match('/^JU-TRS-\d{4,6}$/', $transcriptId);
}

function getTranscriptData($transcriptId) {
    return [
        'transcript_id' => $transcriptId,
        'student_name' => 'John Doe',
        'reg_number' => 'JU/IT/2021/0123',
        'program' => 'Bachelor of Science in Information Technology',
        'graduation_date' => 'July 2024',
        'classification' => 'Second Class Upper Division',
        'cgpa' => '3.75',
        'issued_date' => 'August 15, 2024',
        'verification_status' => 'AUTHENTIC'
    ];
}

function getStudentResults($regNumber) {
    return [
        'AY2024' => [
            '1' => [
                'semester' => 'Semester 1',
                'courses' => [
                    'CSC301' => ['name' => 'Database Systems', 'grade' => 'A', 'points' => 4.0],
                    'CSC302' => ['name' => 'Software Engineering', 'grade' => 'B+', 'points' => 3.5],
                    'CSC303' => ['name' => 'Computer Networks', 'grade' => 'A-', 'points' => 3.7],
                    'CSC304' => ['name' => 'Web Development', 'grade' => 'A', 'points' => 4.0],
                    'GEN301' => ['name' => 'Research Methods', 'grade' => 'B+', 'points' => 3.5]
                ],
                'gpa' => 3.74
            ],
            '2' => [
                'semester' => 'Semester 2',
                'courses' => [
                    'CSC305' => ['name' => 'Mobile App Development', 'grade' => 'A', 'points' => 4.0],
                    'CSC306' => ['name' => 'Data Structures', 'grade' => 'A-', 'points' => 3.7],
                    'CSC307' => ['name' => 'System Analysis', 'grade' => 'B+', 'points' => 3.5],
                    'CSC308' => ['name' => 'IT Project Management', 'grade' => 'A', 'points' => 4.0],
                    'GEN302' => ['name' => 'Professional Ethics', 'grade' => 'A-', 'points' => 3.7]
                ],
                'gpa' => 3.78
            ]
        ]
    ];
}

function getDetailedResults($regNumber, $year, $semester) {
    $courses = [
        'CSC301' => [
            'name' => 'Database Systems',
            'credit_hours' => 3,
            'assessments' => [
                'Test 1' => ['score' => 85, 'weight' => 15, 'contribution' => 12.75],
                'Test 2' => ['score' => 78, 'weight' => 15, 'contribution' => 11.7],
                'Assignment' => ['score' => 92, 'weight' => 20, 'contribution' => 18.4],
                'Final Exam' => ['score' => 82, 'weight' => 50, 'contribution' => 41.0]
            ],
            'total' => 83.85,
            'grade' => 'A',
            'points' => 4.0
        ]
    ];
    
    return $courses;
}

function getAcademicCalendar() {
    return [
        [
            'event' => 'Semester 1 Registration',
            'date' => 'August 15 - September 1, 2024',
            'status' => 'completed'
        ],
        [
            'event' => 'Semester 1 Classes Begin',
            'date' => 'September 2, 2024',
            'status' => 'completed'
        ],
        [
            'event' => 'Mid-Semester Break',
            'date' => 'October 15 - 22, 2024',
            'status' => 'completed'
        ],
        [
            'event' => 'End of Semester Exams',
            'date' => 'December 2 - 16, 2024',
            'status' => 'upcoming'
        ],
        [
            'event' => 'Semester 2 Registration',
            'date' => 'January 6 - 15, 2025',
            'status' => 'upcoming'
        ]
    ];
}
?>
