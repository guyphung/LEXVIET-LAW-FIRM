<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once '../config/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service_id'] ?? '';
    $lawyer_id = $_POST['lawyer_id'] ?? '';
    $issue = trim($_POST['issue_description'] ?? '');
    $contact = $_POST['preferred_contact'] ?? '';
    $pref_time = $_POST['preferred_time'] ?? '';

    // Server-side validation
    if (empty($service_id) || empty($lawyer_id) || empty($issue) || empty($contact) || empty($pref_time)) {
        $message = "Error: All consultation fields are required.";
    } elseif (strtotime($pref_time) < time()) {
        $message = "Error: Preferred consultation time must be in the future.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO consultation_requests (client_id, service_id, lawyer_id, issue_description, preferred_contact, preferred_time, status) VALUES (?, ?, ?, ?, ?, ?, 'Submitted')");
        $stmt->execute([$_SESSION['user_id'], $service_id, $lawyer_id, $issue, $contact, $pref_time]);
        $message = "Success: Your consultation request has been submitted!";
    }
}

$services = $pdo->query("SELECT * FROM legal_services")->fetchAll(PDO::FETCH_ASSOC);
$lawyers = $pdo->query("SELECT lp.id, u.full_name, pa.area_name FROM lawyer_profiles lp JOIN users u ON lp.user_id = u.id JOIN practice_areas pa ON lp.practice_area_id = pa.id")->fetchAll(PDO::FETCH_ASSOC);

// Fetch current user's requests
$myReqs = $pdo->prepare("
    SELECT cr.*, ls.service_name, u.full_name AS lawyer_name 
    FROM consultation_requests cr
    JOIN legal_services ls ON cr.service_id = ls.id
    JOIN lawyer_profiles lp ON cr.lawyer_id = lp.id
    JOIN users u ON lp.user_id = u.id
    WHERE cr.client_id = ?
    ORDER BY cr.created_at DESC
");
$myReqs->execute([$_SESSION['user_id']]);
$requests = $myReqs->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Legal Consultation | LexViet Law Firm</title>
</head>
<body>
    <?php include_once __DIR__ . '/../components/header.php'; ?>
    <main class="container">
        <div class="breadcrumb">
            <a href="services.php">Home</a> &rarr; <span>Book Consultation</span>
        </div>

        <h1>Submit a Consultation Request</h1>
        <?php if ($message): ?>
            <div class="card" style="border-left: 5px solid #2980b9;"><strong><?php echo htmlspecialchars($message); ?></strong></div>
        <?php endif; ?>

        <form method="POST" class="card" onsubmit="return validateConsultationForm();">
            <label>Select Legal Service:</label>
            <select name="service_id" required>
                <option value="">-- Choose a Service --</option>
                <?php foreach ($services as $s): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo (isset($_GET['service_id']) && $_GET['service_id'] == $s['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['service_name']); ?> ($<?php echo $s['consultation_fee']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Select Lawyer:</label>
            <select name="lawyer_id" required>
                <option value="">-- Choose an Attorney --</option>
                <?php foreach ($lawyers as $l): ?>
                    <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['full_name'] . ' (' . $l['area_name'] . ')'); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Brief Description of Legal Issue:</label>
            <textarea name="issue_description" id="issue_desc" rows="4" required placeholder="Describe your case or consultation needs (minimum 15 characters)..."></textarea>

            <label>Preferred Contact Method:</label>
            <select name="preferred_contact" required>
                <option value="Email">Email</option>
                <option value="Phone">Phone</option>
                <option value="In-Person">In-Person Meeting</option>
            </select>

            <label>Preferred Consultation Date & Time:</label>
            <input type="datetime-local" name="preferred_time" required>

            <button type="submit">Submit Request</button>
        </form>

        <h2>My Consultation Requests</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Service</th>
                <th>Assigned Lawyer</th>
                <th>Preferred Time</th>
                <th>Contact</th>
                <th>Status Workflow</th>
            </tr>
            <?php foreach ($requests as $r): ?>
            <tr>
                <td>#<?php echo $r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['service_name']); ?></td>
                <td><?php echo htmlspecialchars($r['lawyer_name']); ?></td>
                <td><?php echo htmlspecialchars($r['preferred_time']); ?></td>
                <td><?php echo htmlspecialchars($r['preferred_contact']); ?></td>
                <td><strong><?php echo htmlspecialchars($r['status']); ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>
</body>
</html>