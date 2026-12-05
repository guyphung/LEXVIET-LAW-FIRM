<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Lawyer') {
    die("<div style='text-align:center; padding:50px;'><h2>Access Denied: Lawyer Role Required</h2></div>");
}
require_once '../config/db.php';

// Resolve the logged-in user's lawyer_profiles.id (matches consultation_requests.lawyer_id)
$profileStmt = $pdo->prepare("SELECT id FROM lawyer_profiles WHERE user_id = ?");
$profileStmt->execute([$_SESSION['user_id']]);
$current_lawyer_profile_id = $profileStmt->fetchColumn();

// 1. Handle AJAX Status Update Request
if (isset($_POST['ajax_update_status'])) {
    header('Content-Type: application/json');
    $request_id = (int)$_POST['request_id'];
    $new_status = $_POST['status'] ?? '';
    $allowed_statuses = ['Submitted', 'Under Review', 'Accepted', 'Completed'];

    if (!$current_lawyer_profile_id || !in_array($new_status, $allowed_statuses, true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid status or lawyer profile.']);
        exit;
    }

    $stmt = $pdo->prepare("
        UPDATE consultation_requests 
        SET status = ? 
        WHERE id = ? AND lawyer_id = ?
    ");
    $stmt->execute([$new_status, $request_id, $current_lawyer_profile_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'status' => $new_status]);
    } else {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Unauthorized or case not found.']);
    }
    exit;
}

// 2. Handle AJAX Delete Case Request
if (isset($_POST['ajax_delete_request'])) {
    header('Content-Type: application/json');
    $request_id = (int)$_POST['request_id'];

    if (!$current_lawyer_profile_id) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
        exit;
    }

    $stmt = $pdo->prepare("
        DELETE FROM consultation_requests 
        WHERE id = ? AND lawyer_id = ?
    ");
    $stmt->execute([$request_id, $current_lawyer_profile_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Unauthorized or case not found.']);
    }
    exit;
}

// 3. Fetch Only Cases Assigned to the Logged-In Lawyer
$all_requests = [];
if ($current_lawyer_profile_id) {
    $stmt = $pdo->prepare("
        SELECT 
            cr.id,
            u.full_name AS client_name,
            u.email AS client_email,
            s.service_name,
            l.full_name AS lawyer_name,
            cr.preferred_time,
            cr.preferred_contact,
            cr.issue_description,
            cr.status
        FROM consultation_requests cr
        JOIN users u ON cr.client_id = u.id
        JOIN legal_services s ON cr.service_id = s.id
        JOIN lawyer_profiles lp ON cr.lawyer_id = lp.id
        JOIN users l ON lp.user_id = l.id
        WHERE cr.lawyer_id = ?
        ORDER BY cr.id DESC
    ");
    $stmt->execute([$current_lawyer_profile_id]);
    $all_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Consultation Requests | LexViet Law Firm</title>
</head>
<body>
    <?php include_once __DIR__ . '/../components/header.php'; ?>

    <?php
    $pt = [
        'en' => [
            'breadcrumb' => 'Manage Consultation Requests',
            'title' => 'Client Consultation Case Management',
            'th_id' => 'ID',
            'th_client' => 'Client',
            'th_service' => 'Service',
            'th_lawyer' => 'Lawyer',
            'th_issue' => 'Issue Summary',
            'th_time' => 'Preferred Time',
            'th_status' => 'Status Workflow',
            'th_actions' => 'Actions',
            'th_contact' => 'Preferred Contact',
            'btn_delete' => 'Delete',
            'empty' => 'No consultation requests are currently assigned to you.'
        ],
        'vi' => [
            'breadcrumb' => 'Quản lý Hồ sơ Tư vấn',
            'title' => 'Quản lý Hồ sơ Tư vấn Khách hàng',
            'th_id' => 'ID',
            'th_client' => 'Khách hàng',
            'th_service' => 'Dịch vụ',
            'th_lawyer' => 'Luật sư',
            'th_issue' => 'Tóm tắt Vụ việc',
            'th_time' => 'Thời gian Hẹn',
            'th_status' => 'Trạng thái',
            'th_contact' => 'Liên hệ qua',
            'th_actions' => 'Thao tác',
            'btn_delete' => 'Xóa',
            'empty' => 'Hiện chưa có hồ sơ tư vấn nào được phân công cho bạn.'
        ]
    ][$current_lang];
    ?>

    <main class="container">
        <div class="breadcrumb">
            <a href="services.php">Home</a> &rarr; <span><?php echo $pt['breadcrumb']; ?></span>
        </div>

        <h1><?php echo $pt['title']; ?></h1>
        <p id="ajaxFeedback" style="color: #10b981; font-weight: 600; min-height: 26px;"></p>

        <table>
            <tr>
                <th><?php echo $pt['th_id']; ?></th>
                <th><?php echo $pt['th_client']; ?></th>
                <th><?php echo $pt['th_service']; ?></th>
                <th><?php echo $pt['th_lawyer']; ?></th>
                <th><?php echo $pt['th_issue']; ?></th>
                <th><?php echo $pt['th_time']; ?></th>
                <th><?php echo $pt['th_contact']; ?></th>
                <th><?php echo $pt['th_status']; ?></th>
                <th><?php echo $pt['th_actions']; ?></th>
            </tr>
            <?php if (empty($all_requests)): ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;"><?php echo $pt['empty']; ?></td>
                </tr>
            <?php else: ?>
                <?php foreach ($all_requests as $req): ?>
                <tr id="case-row-<?php echo $req['id']; ?>">
                    <td>#<?php echo $req['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($req['client_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($req['service_name']); ?></td>
                    <td><?php echo htmlspecialchars($req['lawyer_name']); ?></td>
                    <td><?php echo htmlspecialchars($req['issue_description']); ?></td>
                    <td><?php echo htmlspecialchars($req['preferred_time']); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($req['preferred_contact']); ?></strong><br>
                        <small style="opacity: 0.8;"><?php echo htmlspecialchars($req['client_email']); ?></small>
                    </td>
                    <td>
                        <select onchange="updateRequestStatus(<?php echo $req['id']; ?>, this.value)" style="margin: 0;">
                            <?php foreach (['Submitted', 'Under Review', 'Accepted', 'Completed'] as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo ($req['status'] === $st) ? 'selected' : ''; ?>>
                                    <?php echo $st; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <button type="button" 
                                onclick="deleteCaseRequest(<?php echo $req['id']; ?>)" 
                                style="background-color: #ef4444; color: #ffffff; padding: 8px 14px; font-size: 0.85rem;">
                            <?php echo $pt['btn_delete']; ?>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </main>

    <footer class="site-footer">&copy; 2026 LexViet Law Firm. All Rights Reserved.</footer>
</body>
</html>