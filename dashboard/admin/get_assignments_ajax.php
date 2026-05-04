<?php
require_once __DIR__ . '/../../core/db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

try {
    if ($action === 'get_sections') {
        $stmt = $pdo->prepare("SELECT id, section_name FROM sections WHERE course_id = ? ORDER BY section_name");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } elseif ($action === 'get_subjects') {
        $stmt = $pdo->prepare("SELECT sa.id, s.subject_name 
                               FROM subject_assignments sa 
                               JOIN subjects s ON sa.subject_id = s.id 
                               WHERE sa.section_id = ? 
                               ORDER BY s.subject_name");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
