<?php
// Database and Schedule Management Functions

function getStudentsByYear($con, $status_column) {
    $dependency_condition = "$status_column = 'Pending'";
    $sql = "SELECT StudentId, FirstName, LastName, YearLevel 
            FROM enrolled_students 
            WHERE $dependency_condition 
            ORDER BY YearLevel, LastName, FirstName";
    $result = $con->query($sql);

    $students_by_year = [];
    while ($row = $result->fetch_assoc()) {
        $students_by_year[$row['YearLevel']][] = $row;
    }
    return $students_by_year;
}

function getPredefinedData() {
    return [
        'instructions' => 'Complete all prior steps and bring required documents.',
        'things_to_bring' => 'ID, enrollment slip, and payment receipt.',
    ];
}

function updateStudentSchedule($con, $student_id, $schedule_type, $schedule_date, $instructions, $things_to_bring, $status_column) {
    $sql = "INSERT INTO enrolled_students_schedules (enrolled_student_id, schedule_type, schedule_date, instructions, things_to_bring, scheduling_status) 
            VALUES (?, ?, ?, ?, ?, 'Done') 
            ON DUPLICATE KEY UPDATE schedule_date = VALUES(schedule_date)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("issss", $student_id, $schedule_type, $schedule_date, $instructions, $things_to_bring);
    $stmt->execute();

    $update_sql = "UPDATE enrolled_students SET $status_column = 'Done' WHERE StudentId = ?";
    $update_stmt = $con->prepare($update_sql);
    $update_stmt->bind_param("i", $student_id);
    $update_stmt->execute();
}

function handleFormSubmission($con, $selected_students, $schedule_type, $schedule_date) {
    $predefined = getPredefinedData();
    $status_column = 'EnrollmentStatus';

    foreach ($selected_students as $student_id) {
        updateStudentSchedule(
            $con,
            $student_id,
            $schedule_type,
            $schedule_date,
            $predefined['instructions'],
            $predefined['things_to_bring'],
            $status_column
        );
    }
    header("Location: ../views/Admin_Manage_Schedules.php");
    exit;
}
?>
