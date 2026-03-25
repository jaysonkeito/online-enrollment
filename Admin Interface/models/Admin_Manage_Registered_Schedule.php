<?php
function getStudentsForSchedule($con, $schedule_type) {
    $status_column = '';
    $dependency_condition = '';

    if ($schedule_type === 'Entrance Exam') {
        $status_column = 'EntranceExamStatus';
        $dependency_condition = "EnrollmentFinalStatus = 'UnEnrolled' AND EntranceExamStatus = 'Pending'";
    } elseif ($schedule_type === 'Interview') {
        $status_column = 'InterviewStatus';
        $dependency_condition = "EnrollmentFinalStatus = 'UnEnrolled' AND EntranceExamStatus = 'Done' AND InterviewStatus = 'Pending'";
    } elseif ($schedule_type === 'Enrollment') {
        $status_column = 'EnrollmentStatus';
        $dependency_condition = "EnrollmentFinalStatus = 'UnEnrolled' AND InterviewStatus = 'Done' AND EnrollmentStatus = 'Pending'";
    }

    $sql = "SELECT Id, FirstName, LastName 
            FROM registeredstudents 
            WHERE $dependency_condition";
    $result = $con->query($sql);

    return $result;
}

function getPredefinedInstructions($schedule_type) {
    $instructions = [
        'Entrance Exam' => [
            'instructions' => 'Be on time and bring necessary documents.',
            'things_to_bring' => 'ID, pen, and exam permit.',
        ],
        'Interview' => [
            'instructions' => 'Dress professionally and be punctual.',
            'things_to_bring' => 'Resume, ID, and interview permit.',
        ],
        'Enrollment' => [
            'instructions' => 'Complete all prior steps and bring required documents.',
            'things_to_bring' => 'ID, enrollment slip, and payment receipt.',
        ],
    ];
    return $instructions[$schedule_type];
}

function updateSchedule($con, $selected_students, $schedule_type, $schedule_date) {
    $predefined = getPredefinedInstructions($schedule_type);
    $status_column = '';

    if ($schedule_type === 'Entrance Exam') $status_column = 'EntranceExamStatus';
    elseif ($schedule_type === 'Interview') $status_column = 'InterviewStatus';
    elseif ($schedule_type === 'Enrollment') $status_column = 'EnrollmentStatus';

    foreach ($selected_students as $student_id) {
        $sql = "INSERT INTO registered_students_schedules (registered_student_id, schedule_type, schedule_date, instructions, things_to_bring, scheduling_status) 
                VALUES (?, ?, ?, ?, ?, 'Done') 
                ON DUPLICATE KEY UPDATE schedule_date = VALUES(schedule_date)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param(
            "issss",
            $student_id,
            $schedule_type,
            $schedule_date,
            $predefined['instructions'],
            $predefined['things_to_bring']
        );
        $stmt->execute();

        $update_sql = "UPDATE registeredstudents SET $status_column = 'Done' WHERE Id = ?";
        $update_stmt = $con->prepare($update_sql);
        $update_stmt->bind_param("i", $student_id);
        $update_stmt->execute();
    }
}
?>
