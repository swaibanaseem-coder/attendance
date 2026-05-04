<?php
/**
 * University ERP: Automated Attendance Guard
 * Checks for attendance shortages and generates system notifications
 */
function check_attendance_shortage($pdo, $student_id) {
    // 1. Calculate subject-wise attendance
    $sql = "SELECT sub.subject_name,
            AVG(CASE WHEN a.status = 'P' OR a.status = 'L' THEN 100 ELSE 0 END) as avg_p
            FROM attendance a
            JOIN subject_assignments sa ON a.assignment_id = sa.id
            JOIN subjects sub ON sa.subject_id = sub.id
            JOIN enrollments e ON sa.section_id = e.section_id
            WHERE a.student_id = ? AND e.student_id = ?
            GROUP BY sub.id
            HAVING avg_p < 75";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$student_id, $student_id]);
    $shortages = $stmt->fetchAll();

    foreach ($shortages as $s) {
        $subject = $s['subject_name'];
        $percent = round($s['avg_p'], 1);
        $title = "Attendance Shortage Alert!";
        $message = "Your attendance in <b>$subject</b> has dropped to <b>$percent%</b>. Minimum 75% is required for exam eligibility.";
        
        // Check if notification already exists for this subject recently (to avoid spam)
        $check = $pdo->prepare("SELECT id FROM notifications WHERE user_id = ? AND title = ? AND created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)");
        $check->execute([$student_id, $title]);
        
        if (!$check->fetch()) {
            $ins = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
            $ins->execute([$student_id, $title, $message]);
        }
    }
}
?>
