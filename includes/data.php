<?php
function getAnnouncements() {
    return [
        [
            'id' => 1,
            'title' => 'End of Semester Examinations Schedule Released',
            'content' => 'The end of semester examinations for AY2024/2025 Semester 1 will commence on December 2nd, 2024, and conclude on December 16th, 2024. All students are required to check their personalized examination timetables on the student portal. Special accommodations for students with disabilities should be requested through the Student Affairs Office by November 25th, 2024. Examination venues will be posted 48 hours before each exam.',
            'posted_by' => 'Academic Registrar',
            'posted_time' => '2 days ago'
        ],
        [
            'id' => 2,
            'title' => 'Academic Excellence Awards - Applications Open',
            'content' => 'The Faculty of Information Technology is pleased to announce the opening of applications for the Dean\'s List and Academic Excellence Awards for AY2024/2025. Students with a GPA of 3.5 and above are eligible to apply. Applications must be submitted through the student portal by December 1st, 2024. Awards include merit certificates, cash prizes, and priority registration for the following semester.',
            'posted_by' => 'Dean, Faculty of IT',
            'posted_time' => '5 days ago'
        ],
        [
            'id' => 3,
            'title' => 'Semester 2 Registration Extended - Important Update',
            'content' => 'Due to overwhelming response and technical improvements to our registration system, the registration deadline for Semester 2 AY2024/2025 has been extended to January 15th, 2025. Late registration fees of 50 SSP will apply after this date. Students are encouraged to complete their course selection and payment before the deadline to avoid additional charges.',
            'posted_by' => 'Registrar Office',
            'posted_time' => '1 week ago'
        ],
        [
            'id' => 4,
            'title' => 'Research Symposium and Innovation Fair 2024',
            'content' => 'The annual IT Faculty Research Symposium will take place on December 18-19, 2024, featuring student project presentations, faculty research showcases, and industry partnerships. All final-year students are required to present their capstone projects. Distinguished guests include representatives from leading tech companies in South Sudan and East Africa. Registration for attendance is now open.',
            'posted_by' => 'Research Coordinator',
            'posted_time' => '1 week ago'
        ],
        [
            'id' => 5,
            'title' => 'Library Services Enhancement - 24/7 Access During Exams',
            'content' => 'To support student academic success during the examination period, the university library will operate 24/7 from November 25th through December 20th, 2024. Additional study spaces, computer labs, and printing services will be available. Students must present valid IDs for entry. Group study rooms can be reserved through the library portal.',
            'posted_by' => 'Chief Librarian',
            'posted_time' => '1 week ago'
        ],
        [
            'id' => 6,
            'title' => 'Industry Partnership Program Launch',
            'content' => 'The Faculty of IT is launching a comprehensive industry partnership program with leading technology companies. This initiative includes internship opportunities, mentorship programs, guest lectures, and potential job placements for graduating students. Companies participating include MTN South Sudan, Zain, and various fintech startups. Information sessions will be held every Friday in November.',
            'posted_by' => 'Career Services',
            'posted_time' => '2 weeks ago'
        ],
        [
            'id' => 7,
            'title' => 'Student Fee Payment - Multiple Options Available',
            'content' => 'The Finance Office reminds all students that semester fees must be cleared before examination entry. We now accept payments through mobile money (Zain Cash, MTN Mobile Money), bank transfers, and cash payments at the finance office. Payment plans are available for students facing financial difficulties. Contact the Student Financial Aid Office for assistance.',
            'posted_by' => 'Finance Office',
            'posted_time' => '3 weeks ago'
        ],
        [
            'id' => 8,
            'title' => 'IT Infrastructure Upgrade Completed',
            'content' => 'The university has successfully completed the upgrade of its IT infrastructure, including faster internet connectivity, expanded Wi-Fi coverage across all campus buildings, and updated computer labs with modern equipment. Students can now access high-speed internet for research and online learning activities. The student portal has also been optimized for better performance.',
            'posted_by' => 'IT Services',
            'posted_time' => '1 month ago'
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
        'AY2021' => [
            '1' => [
                'semester' => 'Semester 1',
                'courses' => [
                    'CSC101' => ['name' => 'Introduction to Computer Science', 'grade' => 'A', 'points' => 4.0],
                    'CSC102' => ['name' => 'Programming Fundamentals', 'grade' => 'B+', 'points' => 3.5],
                    'MTH101' => ['name' => 'Calculus I', 'grade' => 'A-', 'points' => 3.7],
                    'ENG101' => ['name' => 'English Composition', 'grade' => 'B+', 'points' => 3.5],
                    'PHY101' => ['name' => 'Physics I', 'grade' => 'B', 'points' => 3.0]
                ],
                'gpa' => 3.54
            ],
            '2' => [
                'semester' => 'Semester 2',
                'courses' => [
                    'CSC103' => ['name' => 'Data Structures', 'grade' => 'A-', 'points' => 3.7],
                    'CSC104' => ['name' => 'Digital Logic Design', 'grade' => 'B+', 'points' => 3.5],
                    'MTH102' => ['name' => 'Calculus II', 'grade' => 'B+', 'points' => 3.5],
                    'STA101' => ['name' => 'Statistics', 'grade' => 'A', 'points' => 4.0],
                    'PHY102' => ['name' => 'Physics II', 'grade' => 'B', 'points' => 3.0]
                ],
                'gpa' => 3.54
            ]
        ],
        'AY2022' => [
            '1' => [
                'semester' => 'Semester 1',
                'courses' => [
                    'CSC201' => ['name' => 'Object-Oriented Programming', 'grade' => 'A', 'points' => 4.0],
                    'CSC202' => ['name' => 'Computer Architecture', 'grade' => 'A-', 'points' => 3.7],
                    'CSC203' => ['name' => 'Discrete Mathematics', 'grade' => 'B+', 'points' => 3.5],
                    'MTH201' => ['name' => 'Linear Algebra', 'grade' => 'A-', 'points' => 3.7],
                    'ENG201' => ['name' => 'Technical Writing', 'grade' => 'A', 'points' => 4.0]
                ],
                'gpa' => 3.78
            ],
            '2' => [
                'semester' => 'Semester 2',
                'courses' => [
                    'CSC204' => ['name' => 'Algorithms and Complexity', 'grade' => 'A', 'points' => 4.0],
                    'CSC205' => ['name' => 'Operating Systems', 'grade' => 'A-', 'points' => 3.7],
                    'CSC206' => ['name' => 'Human-Computer Interaction', 'grade' => 'A', 'points' => 4.0],
                    'MTH202' => ['name' => 'Probability Theory', 'grade' => 'B+', 'points' => 3.5],
                    'GEN201' => ['name' => 'African History', 'grade' => 'A-', 'points' => 3.7]
                ],
                'gpa' => 3.78
            ]
        ],
        'AY2023' => [
            '1' => [
                'semester' => 'Semester 1',
                'courses' => [
                    'CSC301' => ['name' => 'Database Systems', 'grade' => 'A', 'points' => 4.0],
                    'CSC302' => ['name' => 'Software Engineering', 'grade' => 'A-', 'points' => 3.7],
                    'CSC303' => ['name' => 'Computer Networks', 'grade' => 'A', 'points' => 4.0],
                    'CSC304' => ['name' => 'Artificial Intelligence', 'grade' => 'B+', 'points' => 3.5],
                    'GEN301' => ['name' => 'Research Methods', 'grade' => 'A', 'points' => 4.0]
                ],
                'gpa' => 3.84
            ],
            '2' => [
                'semester' => 'Semester 2',
                'courses' => [
                    'CSC305' => ['name' => 'Machine Learning', 'grade' => 'A', 'points' => 4.0],
                    'CSC306' => ['name' => 'Cybersecurity', 'grade' => 'A-', 'points' => 3.7],
                    'CSC307' => ['name' => 'Cloud Computing', 'grade' => 'A', 'points' => 4.0],
                    'CSC308' => ['name' => 'Mobile App Development', 'grade' => 'A', 'points' => 4.0],
                    'GEN302' => ['name' => 'Business Ethics', 'grade' => 'A-', 'points' => 3.7]
                ],
                'gpa' => 3.88
            ]
        ],
        'AY2024' => [
            '1' => [
                'semester' => 'Semester 1',
                'courses' => [
                    'CSC401' => ['name' => 'Advanced Database Systems', 'grade' => 'A', 'points' => 4.0],
                    'CSC402' => ['name' => 'Software Architecture', 'grade' => 'A-', 'points' => 3.7],
                    'CSC403' => ['name' => 'Network Security', 'grade' => 'A', 'points' => 4.0],
                    'CSC404' => ['name' => 'Web Development Frameworks', 'grade' => 'A', 'points' => 4.0],
                    'CSC490' => ['name' => 'Capstone Project I', 'grade' => 'A', 'points' => 4.0]
                ],
                'gpa' => 3.94
            ],
            '2' => [
                'semester' => 'Semester 2',
                'courses' => [
                    'CSC405' => ['name' => 'Distributed Systems', 'grade' => 'A', 'points' => 4.0],
                    'CSC406' => ['name' => 'Data Mining & Analytics', 'grade' => 'A-', 'points' => 3.7],
                    'CSC407' => ['name' => 'Enterprise Systems', 'grade' => 'A', 'points' => 4.0],
                    'CSC408' => ['name' => 'IT Project Management', 'grade' => 'A', 'points' => 4.0],
                    'CSC491' => ['name' => 'Capstone Project II', 'grade' => 'A', 'points' => 4.0]
                ],
                'gpa' => 3.94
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
