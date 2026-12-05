<?php
require_once '../config/db.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$area_id = isset($_GET['area_id']) ? trim($_GET['area_id']) : '';

$sql = "SELECT s.*, p.area_name 
        FROM legal_services s 
        LEFT JOIN practice_areas p ON s.practice_area_id = p.id 
        WHERE 1=1";
$params = [];

if ($keyword !== '') {
    $sql .= " AND (s.service_name LIKE ? OR s.description LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
if ($area_id !== '') {
    $sql .= " AND s.practice_area_id = ?";
    $params[] = $area_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($services) === 0) {
    echo "<div class='card' style='grid-column: 1 / -1; text-align: center;'><p>No matching legal services found.</p></div>";
    exit;
}

foreach ($services as $service): ?>
    <article class="service-card" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <span style="display: inline-block; background: rgba(212, 175, 55, 0.15); color: #b5952f; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">
                <?php echo htmlspecialchars($service['area_name'] ?? 'General Practice'); ?>
            </span>
            <h2 style="margin-top: 12px;"><?php echo htmlspecialchars($service['service_name']); ?></h2>
            <p style="color: var(--muted); font-size: 0.94rem;"><?php echo htmlspecialchars($service['description']); ?></p>
        </div>
        <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="font-size: 0.78rem; color: var(--muted); display: block;">Consultation Fee</span>
                <strong style="font-size: 1.2rem; color: #10b981;">$<?php echo number_format($service['consultation_fee'], 2); ?></strong>
            </div>
            <a href="request_consultation.php?service_id=<?php echo $service['id']; ?>" class="btn">Book Counsel &rarr;</a>
        </div>
    </article>
<?php endforeach; ?>