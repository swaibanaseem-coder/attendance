<?php
// Simple CSV Export for Attendance Reports
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    require_once __DIR__ . '/../../core/config.php';
    require_once __DIR__ . '/../../core/db.php';
    require_once __DIR__ . '/../../core/session.php';
    require_once __DIR__ . '/../../core/check_access.php';

    $assignment_id = $_GET['assignment'] ?? 0;

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Reg No', 'Student Name', 'Total Classes', 'Present', 'Absent', 'Percentage']);

    $sql = "SELECT u.name, u.registration_no,
            COUNT(a.id) as total_days,
            SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as absent_days
            FROM users u
            JOIN enrollments e ON u.id = e.student_id
            JOIN subject_assignments sa ON e.section_id = sa.section_id
            LEFT JOIN attendance a ON sa.id = a.assignment_id AND a.student_id = u.id
            WHERE sa.id = ?
            GROUP BY u.id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$assignment_id]);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $perc = ($row['total_days'] > 0) ? round(($row['present_days'] / $row['total_days']) * 100, 1) . '%' : '0%';
        fputcsv($output, [
            $row['registration_no'],
            $row['name'],
            $row['total_days'],
            $row['present_days'],
            $row['absent_days'],
            $perc
        ]);
    }
    fclose($output);
    exit;
}
?>
