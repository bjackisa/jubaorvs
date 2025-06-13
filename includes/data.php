<?php

require_once 'db.php'; // Include the database connection file

function getAnnouncements() {
 global $conn; // Assuming $conn is your database connection

 $announcements = [];
 // Query to fetch announcements and the name of the staff member who posted it
 $sql = "SELECT a.announcement_id, a.title, a.content, s.name AS posted_by_name, a.posted_time
 FROM announcements a
 LEFT JOIN staff s ON a.posted_by = s.staff_id # Assuming posted_by in announcements is staff_id
 ORDER BY a.posted_time DESC";

 $result = $conn->query($sql);

 if ($result && $result->num_rows > 0) {
 while ($row = $result->fetch_assoc()) {
 $announcements[] = [
 'id' => $row['announcement_id'],
 'title' => $row['title'],
 'content' => $row['content'],
 'posted_by' => $row['posted_by_name'] ?? 'System', // Use 'System' if posted_by is NULL
 'posted_time' => (new DateTime($row['posted_time']))->format('Y-m-d H:i:s') // Format as needed
 ];
 }
 }

 return $announcements;
}

function getStudentData($regNumber) {
 global $conn; // Assuming $conn is your database connection

    // Prepare and execute the query to find the student by registration number, joining with programs and classifications
 $sql = "SELECT s.student_id, s.reg_number, s.name, s.email, p.program_name, c.description AS classification, s.status,
            (SELECT ay.year_name FROM academic_years ay JOIN semesters sem ON ay.year_id = sem.year_id JOIN course_offerings co ON sem.semester_id = co.semester_id JOIN enrollments e ON co.offering_id = e.offering_id WHERE e.student_id = s.student_id ORDER BY ay.year_id DESC, sem.term_number DESC LIMIT 1) as current_academic_year,
            (SELECT sem.term_number FROM academic_years ay JOIN semesters sem ON ay.year_id = sem.year_id JOIN course_offerings co ON sem.semester_id = co.semester_id JOIN enrollments e ON co.offering_id = e.offering_id WHERE e.student_id = s.student_id ORDER BY ay.year_id DESC, sem.term_number DESC LIMIT 1) as current_semester_number,
            (SELECT AVG(t.cumulative_gpa) FROM transcripts t WHERE t.student_id = s.student_id) as average_gpa
 FROM students s
 JOIN programs p ON s.program_id = p.program_id
            JOIN classifications c ON s.classification = c.class_code
            WHERE s.reg_number = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $regNumber);
 $stmt->execute();
 $result = $stmt->get_result();
 $studentData = $result->fetch_assoc();
 $stmt->close();

 return $studentData;
}

function getStaffData($staffId) {
 global $conn; // Assuming $conn is your database connection

 // Prepare and execute the query to find the staff member by staff key, joining with roles
 $sql = "SELECT s.staff_id, s.staff_key, s.name, s.email, r.role_name AS role, s.department, s.status
            FROM staff s
            JOIN roles r ON s.role_id = r.role_id
            WHERE s.staff_key = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("s", $staffId);
 $stmt->execute();
 $result = $stmt->get_result();
 if ($staffData = $result->fetch_assoc()) {
 return $staffData;
 } else {
 return null; // Staff not found
 }
}

function studentLogin($regNumber) {
    global $conn; // Assuming $conn is your database connection

    // Prepare and execute the query to find the student by registration number
 $stmt = $conn->prepare("SELECT student_id, reg_number, name, email FROM students WHERE reg_number = ?");
    $stmt->bind_param("s", $regNumber);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($student = $result->fetch_assoc()) {
        $stmt->close();
 return ['success' => true, 'message' => 'Student found. Proceed to OTP verification.', 'student_id' => $student['student_id']];
    } else {
        $stmt->close();
 return ['success' => false, 'message' => 'Invalid registration number or student not found.'];
    }
}

function staffLogin($staffId) {
    global $conn; // Assuming $conn is your database connection

 // Prepare and execute the query to find the staff member by staff key
    $stmt = $conn->prepare("SELECT s.staff_id, s.staff_key, s.name, s.email, r.role_key FROM staff s JOIN roles r ON s.role_id = r.role_id WHERE s.staff_key = ?");
 $stmt->bind_param("s", $staffId);
 $stmt->execute();
 $result = $stmt->get_result();

    if ($staff = $result->fetch_assoc()) {
        $stmt->close();
 return ['success' => true, 'message' => 'Staff found. Proceed to OTP verification.', 'staff_id' => $staff['staff_id'], 'role' => $staff['role_key']];
    } else {
        $stmt->close();
        return ['success' => false, 'message' => 'Invalid staff ID.'];
    }
}

function verifyOTP($otp, $userType) {
    global $conn; // Assuming $conn is your database connection

    // Prepare and execute the query to find the OTP
    $stmt = $conn->prepare("SELECT user_id, expires_at FROM otps WHERE otp_code = ? AND user_type = ?");
    $stmt->bind_param("is", $otp, $userType);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $stmt->close();
        // Check if OTP has expired
        if (new DateTime() < new DateTime($row['expires_at'])) {
            // OTP is valid, delete it after verification
            $stmt = $conn->prepare("DELETE FROM otps WHERE otp_code = ? AND user_type = ?");
            $stmt->bind_param("is", $otp, $userType);
            $stmt->execute();
            $stmt->close();
            return $row['user_id']; // Return user ID on successful verification
        }
    }
    $stmt->close();
    return false; // Return false if OTP is invalid or expired
}

function generateAndStoreOTP($userId, $userType) {
    global $conn; // Assuming $conn is your database connection
    
    $otp = rand(100000, 999999); // Generate a 6-digit OTP
    $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes')); // OTP valid for 10 minutes

 // Delete any existing OTP for this user and type
    $stmt = $conn->prepare("DELETE FROM otps WHERE user_id = ? AND user_type = ?");
    $stmt->bind_param("is", $userId, $userType);
    $stmt->execute();
    $stmt->close();
    
    // Store the new OTP
    $stmt = $conn->prepare("INSERT INTO otps (user_id, user_type, otp_code, created_at, expires_at) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("iiss", $userId, $userType, $otp, $expires_at);
 $success = $stmt->execute();
    $stmt->close();

    return $success ? $otp : false;
}

function verifyTranscriptId($transcriptId) {
 global $conn; // Assuming $conn is your database connection
 $stmt = $conn->prepare("SELECT COUNT(*) FROM transcripts WHERE transcript_id = ?");
 $stmt->bind_param("s", $transcriptId);
 $stmt->execute();
 $stmt->bind_result($count);
 $stmt->fetch();
    $stmt->close(); // Close the statement after fetching
 return $count > 0;
}


function getStudentResults($regNumber) {
    global $conn; // Assuming $conn is your database connection

    $studentResults = [];

    // Get student ID first
 $stmt = $conn->prepare("SELECT student_id FROM students WHERE reg_number = ?");
    $stmt->bind_param("s", $regNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    if (!$student) {
        return []; // Student not found
    }

    $studentId = $student['student_id'];

    // Query to get all enrollments with course and grade information for the student
    $sql = "SELECT ay.year_name, sem.term_number, c.course_code, c.course_name, c.credits, gs.grade_code, gs.grade_point
            FROM enrollments e
            JOIN course_offerings co ON e.offering_id = co.offering_id
            JOIN academic_years ay ON co.year_id = ay.year_id
            JOIN semesters sem ON co.semester_id = sem.semester_id AND co.year_id = sem.year_id
            JOIN courses c ON co.course_code = c.course_code
            LEFT JOIN grade_scale gs ON e.grade_code = gs.grade_code
            WHERE e.student_id = ? AND e.status = 'Completed'
            ORDER BY ay.year_name ASC, sem.term_number ASC";

 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $studentId);
 $stmt->execute();
    $result = $stmt->get_result();

    $organizedResults = [];
    while ($row = $result->fetch_assoc()) {
        $academicYear = $row['year_name'];
        $semesterNumber = $row['term_number'];
        $courseCode = $row['course_code'];

        if (!isset($organizedResults[$academicYear])) {
            $organizedResults[$academicYear] = [];
        }
        if (!isset($organizedResults[$academicYear][$semesterNumber])) {
            $organizedResults[$academicYear][$semesterNumber] = [
                'semester' => 'Semester ' . $semesterNumber,
                'courses' => [],
                'total_points' => 0,
                'total_credits' => 0,
                'gpa' => 0
            ];
        }

        $gradePoint = $row['grade_point'] ?? 0; // Use 0 if no grade is assigned yet
        $credits = $row['credits'];
        $organizedResults[$academicYear][$semesterNumber]['courses'][$courseCode] = [
            'name' => $row['course_name'],
            'grade' => $row['grade_code'] ?? 'N/A',
            'points' => $gradePoint
        ];
        $organizedResults[$academicYear][$semesterNumber]['total_points'] += ($gradePoint * $credits);
        $organizedResults[$academicYear][$semesterNumber]['total_credits'] += $credits;
    }

 // Calculate GPA for each semester
    foreach ($organizedResults as $year => &$semesters) {
        foreach ($semesters as $semester => &$data) {
            $data['gpa'] = ($data['total_credits'] > 0) ? round($data['total_points'] / $data['total_credits'], 2) : 0;
            unset($data['total_points']); // Remove intermediate calculation fields
            unset($data['total_credits']);
        }
    }

    return $organizedResults;
}

function getDetailedResults($regNumber, $academicYearName, $semesterNumber, $courseCode) {
 global $conn; // Assuming $conn is your database connection

    $detailedResults = [];

    // Get student ID first
 $stmt = $conn->prepare("SELECT student_id FROM students WHERE reg_number = ?");
 $stmt->bind_param("s", $regNumber);
 $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    if (!$student) {
 return null; // Student not found
    }

    $studentId = $student['student_id'];

    // Query to get detailed assessment scores for a specific course, year, and semester
    $sql = "SELECT a.title AS assignment_title, s.score, a.max_score
            FROM submissions s
            JOIN assignments a ON s.assignment_id = a.assignment_id
            JOIN course_offerings co ON a.offering_id = co.offering_id
            JOIN academic_years ay ON co.year_id = ay.year_id
            JOIN semesters sem ON co.semester_id = sem.semester_id AND co.year_id = sem.year_id
            JOIN courses c ON co.course_code = c.course_code
            WHERE s.student_id = ? AND ay.year_name = ? AND sem.term_number = ? AND c.course_code = ?";

 $stmt = $conn->prepare($sql);
 $stmt->bind_param("isis", $studentId, $academicYearName, $semesterNumber, $courseCode);
 $stmt->execute();
 $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $detailedResults[] = $row;
    }

 return $detailedResults;
}

function getAcademicCalendar() {
 global $conn; // Assuming $conn is your database connection

 $events = [];
 $sql = "SELECT title, start_time, end_time FROM calendar_events ORDER BY start_time";
 $result = $conn->query($sql);

 if ($result && $result->num_rows > 0) {
 while ($row = $result->fetch_assoc()) {
 $start = new DateTime($row['start_time']);
 $end = $row['end_time'] ? new DateTime($row['end_time']) : null;
 $now = new DateTime();

                $status = 'upcoming';
                if ($end && $end < $now) {
                    $status = 'completed';
                } elseif ($start <= $now && ($end === null || $end >= $now)) {
 $status = 'ongoing';
                }

 $date_string = $start->format('Y-m-d H:i');
 if ($end) {
 $date_string .= ' - ' . $end->format('Y-m-d H:i');
                }

 $events[] = ['event' => $row['title'], 'date' => $date_string, 'status' => $status];
 }
 }
 return $events;
}
?>
