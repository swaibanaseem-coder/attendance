<?php 
require_once __DIR__ . '/../includes/header.php'; 

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// 1. Fetch Stats based on Role
$stats = ['total_students' => 0, 'total_faculty' => 0, 'total_courses' => 0, 'today_present' => 0];

if ($role === 'super_admin') {
    $stats['total_students'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
    $stats['total_faculty'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role='teacher'")->fetchColumn();
    $stats['total_courses'] = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $stats['today_present'] = $pdo->query("SELECT COUNT(*) FROM attendance WHERE attendance_date=CURDATE() AND status='P'")->fetchColumn();
} else if ($role === 'teacher') {
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT e.student_id) 
                           FROM enrollments e 
                           JOIN subject_assignments sa ON e.section_id = sa.section_id 
                           JOIN teacher_allocations ta ON sa.subject_id = ta.subject_id
                           WHERE ta.teacher_id = ?");
    $stmt->execute([$user_id]);
    $stats['total_students'] = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT ta.subject_id) 
                           FROM teacher_allocations ta 
                           WHERE ta.teacher_id = ?");
    $stmt->execute([$user_id]);
    $stats['total_courses'] = $stmt->fetchColumn(); // Subjects assigned to allocated sections
}

// 2. Data for Charts (Monthly Trends - Last 6 Months)
$chart_sql = "SELECT DATE_FORMAT(MAX(attendance_date), '%b') as month, 
              AVG(CASE WHEN status='P' OR status='L' THEN 100 ELSE 0 END) as avg_p 
              FROM attendance 
              WHERE attendance_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
              GROUP BY DATE_FORMAT(attendance_date, '%Y-%m') 
              ORDER BY DATE_FORMAT(attendance_date, '%Y-%m') ASC";
$chart_data = $pdo->query($chart_sql)->fetchAll(PDO::FETCH_ASSOC);

$months = json_encode(array_column($chart_data, 'month'));
$averages = json_encode(array_column($chart_data, 'avg_p'));

// 3. Dept-wise distribution for Admin
$dept_dist = $pdo->query("SELECT d.dept_code, COUNT(u.id) as count 
                         FROM departments d LEFT JOIN users u ON d.id = u.dept_id AND u.role='student' 
                         GROUP BY d.id")->fetchAll(PDO::FETCH_ASSOC);
$dept_labels = json_encode(array_column($dept_dist, 'dept_code'));
$dept_counts = json_encode(array_column($dept_dist, 'count'));
?>

<!-- Info Boxes -->
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm border-0 rounded-4">
            <span class="info-box-icon bg-primary elevation-1 rounded-3"><i class="bi bi-people-fill text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small fw-bold">Total Students</span>
                <span class="info-box-number h4 fw-bold mb-0"><?= $stats['total_students'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm border-0 rounded-4">
            <span class="info-box-icon bg-success elevation-1 rounded-3"><i class="bi bi-person-badge-fill text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small fw-bold">Faculty Members</span>
                <span class="info-box-number h4 fw-bold mb-0"><?= $stats['total_faculty'] ?: $stats['total_courses'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm border-0 rounded-4">
            <span class="info-box-icon bg-warning elevation-1 rounded-3"><i class="bi bi-mortarboard-fill text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small fw-bold">Programs/Courses</span>
                <span class="info-box-number h4 fw-bold mb-0"><?= $stats['total_courses'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box shadow-sm border-0 rounded-4">
            <span class="info-box-icon bg-danger elevation-1 rounded-3"><i class="bi bi-calendar-check-fill text-white"></i></span>
            <div class="info-box-content">
                <span class="info-box-text text-muted small fw-bold">Today's Presence</span>
                <span class="info-box-number h4 fw-bold mb-0"><?= $stats['today_present'] ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-indigo"><i class="bi bi-bar-chart-line me-2"></i>Attendance Trends</h5>
                <small class="text-muted">Last 6 Months Average</small>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="fw-bold mb-0 text-indigo"><i class="bi bi-pie-chart me-2"></i>Dept Distribution</h5>
            </div>
            <div class="card-body d-flex align-items-center">
                <canvas id="distChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// 1. Attendance Trend Chart
const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: <?= $months ?>,
        datasets: [{
            label: 'Avg Attendance %',
            data: <?= $averages ?>,
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.05)',
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#4e73df'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, max: 100, grid: { borderDash: [2, 2] } },
            x: { grid: { display: false } }
        }
    }
});

// 2. Dept Distribution Chart
const distCtx = document.getElementById('distChart').getContext('2d');
new Chart(distCtx, {
    type: 'doughnut',
    data: {
        labels: <?= $dept_labels ?>,
        datasets: [{
            data: <?= $dept_counts ?>,
            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
            borderWidth: 0,
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
        },
        cutout: '70%'
    }
});
</script>

<style>
.text-indigo { color: #4e73df !important; }
.info-box { display: flex; align-items: center; background: #fff; padding: 1rem; }
.info-box-icon { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
.info-box-content { margin-left: 1rem; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
