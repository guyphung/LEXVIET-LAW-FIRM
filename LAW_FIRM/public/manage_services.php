<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}
if ($_SESSION['role'] !== 'Lawyer') {
    die("<div style='text-align:center; padding:50px; font-family:Arial;'>
            <h1 style='color:red;'>Access Denied</h1>
            <p>You do not have permission to access this area. Only Lawyers can manage services.</p>
            <a href='services.php'>Return to Services</a>
         </div>");
}

require_once '../config/db.php';
$message = '';
$msg_type = '';

// Handle Delete Operation
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM legal_services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $message = 'deleted';
    $msg_type = 'success';
}

// Handle Create & Update Operations with Server-Side Validation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $practice_area_id = trim($_POST['practice_area_id'] ?? '');
    $service_name = trim($_POST['service_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $fee = trim($_POST['consultation_fee'] ?? '');

    if (empty($practice_area_id) || empty($service_name) || empty($description) || $fee === '') {
        $message = 'error_empty';
        $msg_type = 'error';
    } elseif (!is_numeric($fee) || floatval($fee) < 0) {
        $message = 'error_fee';
        $msg_type = 'error';
    } else {
        if ($_POST['action'] === 'create') {
            $stmt = $pdo->prepare("INSERT INTO legal_services (practice_area_id, service_name, description, consultation_fee) VALUES (?, ?, ?, ?)");
            $stmt->execute([$practice_area_id, $service_name, $description, $fee]);
            $message = 'created';
            $msg_type = 'success';
        } elseif ($_POST['action'] === 'update' && isset($_POST['id'])) {
            $stmt = $pdo->prepare("UPDATE legal_services SET practice_area_id = ?, service_name = ?, description = ?, consultation_fee = ? WHERE id = ?");
            $stmt->execute([$practice_area_id, $service_name, $description, $fee, $_POST['id']]);
            $message = 'updated';
            $msg_type = 'success';
        }
    }
}

// Fetch record if editing
$editService = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM legal_services WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $editService = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all practice areas for the dropdown
$areas = $pdo->query("SELECT * FROM practice_areas ORDER BY area_name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all services joined with their practice area name
$stmt = $pdo->query("
    SELECT s.*, p.area_name 
    FROM legal_services s 
    LEFT JOIN practice_areas p ON s.practice_area_id = p.id 
    ORDER BY s.id DESC
");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Legal Services | LexViet Law Firm</title>
</head>
<body>
    <?php include_once __DIR__ . '/../components/header.php'; ?>

    <?php
    $pt = [
        'en' => [
            'breadcrumb' => 'Manage Services',
            'page_title' => 'Manage Legal Services',
            'add_title' => 'Add New Service',
            'edit_title' => 'Edit Service',
            'area' => 'Practice Area / Category:',
            'select_area' => '-- Select Practice Area --',
            'name' => 'Service Name:',
            'desc' => 'Description:',
            'fee' => 'Consultation Fee ($):',
            'btn_add' => 'Add Service',
            'btn_update' => 'Update Service',
            'cancel' => 'Cancel',
            'list_title' => 'Existing Legal Services',
            'th_id' => 'ID',
            'th_area' => 'Practice Area',
            'th_name' => 'Service Name',
            'th_desc' => 'Description',
            'th_fee' => 'Fee',
            'th_actions' => 'Actions',
            'edit' => 'Edit',
            'delete' => 'Delete',
            'confirm_del' => 'Are you sure you want to delete this service?',
            'msg_created' => 'Success: New legal service added.',
            'msg_updated' => 'Success: Legal service updated.',
            'msg_deleted' => 'Success: Legal service deleted.',
            'msg_empty' => 'Error: All fields (including Practice Area) are required.',
            'msg_fee' => 'Error: Consultation fee must be a valid positive number.'
        ],
        'vi' => [
            'breadcrumb' => 'Quản lý Dịch vụ',
            'page_title' => 'Quản lý Dịch vụ Pháp lý (CRUD)',
            'add_title' => 'Thêm Dịch vụ mới',
            'edit_title' => 'Sửa Dịch vụ',
            'area' => 'Lĩnh vực Pháp lý:',
            'select_area' => '-- Chọn Lĩnh vực --',
            'name' => 'Tên Dịch vụ:',
            'desc' => 'Mô tả:',
            'fee' => 'Phí Tư vấn ($):',
            'btn_add' => 'Thêm Dịch vụ',
            'btn_update' => 'Cập nhật',
            'cancel' => 'Hủy',
            'list_title' => 'Danh sách Dịch vụ Hiện tại',
            'th_id' => 'ID',
            'th_area' => 'Lĩnh vực',
            'th_name' => 'Tên Dịch vụ',
            'th_desc' => 'Mô tả',
            'th_fee' => 'Phí',
            'th_actions' => 'Thao tác',
            'edit' => 'Sửa',
            'delete' => 'Xóa',
            'confirm_del' => 'Bạn có chắc chắn muốn xóa dịch vụ này không?',
            'msg_created' => 'Thành công: Đã thêm dịch vụ pháp lý mới.',
            'msg_updated' => 'Thành công: Đã cập nhật dịch vụ pháp lý.',
            'msg_deleted' => 'Thành công: Đã xóa dịch vụ pháp lý.',
            'msg_empty' => 'Lỗi: Vui lòng điền đầy đủ tất cả các trường.',
            'msg_fee' => 'Lỗi: Phí tư vấn phải là một số dương hợp lệ.'
        ]
    ][$current_lang];

    $feedback_text = '';
    if ($message === 'created') $feedback_text = $pt['msg_created'];
    if ($message === 'updated') $feedback_text = $pt['msg_updated'];
    if ($message === 'deleted') $feedback_text = $pt['msg_deleted'];
    if ($message === 'error_empty') $feedback_text = $pt['msg_empty'];
    if ($message === 'error_fee') $feedback_text = $pt['msg_fee'];
    ?>

    <main class="container">
        <div class="breadcrumb">
            <a href="services.php">Home</a> &rarr; <span><?php echo $pt['breadcrumb']; ?></span>
        </div>

        <h1><?php echo $pt['page_title']; ?></h1>

        <?php if ($feedback_text): ?>
            <div class="card" style="border-left: 5px solid <?php echo ($msg_type === 'error') ? '#e74c3c' : '#27ae60'; ?>;">
                <strong><?php echo htmlspecialchars($feedback_text); ?></strong>
            </div>
        <?php endif; ?>
        
        <section class="card">
            <h2 style="margin-top: 0;"><?php echo $editService ? $pt['edit_title'] : $pt['add_title']; ?></h2>
            
            <form method="POST" action="manage_services.php">
                <input type="hidden" name="action" value="<?php echo $editService ? 'update' : 'create'; ?>">
                <?php if ($editService): ?>
                    <input type="hidden" name="id" value="<?php echo $editService['id']; ?>">
                <?php endif; ?>
                
                <label><?php echo $pt['area']; ?></label>
                <select name="practice_area_id" required>
                    <option value=""><?php echo $pt['select_area']; ?></option>
                    <?php foreach ($areas as $area): ?>
                        <option value="<?php echo $area['id']; ?>" <?php echo ($editService && $editService['practice_area_id'] == $area['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($area['area_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label><?php echo $pt['name']; ?></label>
                <input type="text" name="service_name" value="<?php echo $editService ? htmlspecialchars($editService['service_name']) : ''; ?>" required>
                
                <label><?php echo $pt['desc']; ?></label>
                <textarea name="description" rows="3" required><?php echo $editService ? htmlspecialchars($editService['description']) : ''; ?></textarea>
                
                <label><?php echo $pt['fee']; ?></label>
                <input type="number" step="0.01" min="0" name="consultation_fee" value="<?php echo $editService ? htmlspecialchars($editService['consultation_fee']) : ''; ?>" required>
                
                <button type="submit"><?php echo $editService ? $pt['btn_update'] : $pt['btn_add']; ?></button>
                <?php if ($editService): ?>
                    <a href="manage_services.php" class="btn" style="background-color: #7f8c8d; margin-left: 10px;"><?php echo $pt['cancel']; ?></a>
                <?php endif; ?>
            </form>
        </section>

        <h2><?php echo $pt['list_title']; ?></h2>
        <table>
            <tr>
                <th><?php echo $pt['th_id']; ?></th>
                <th><?php echo $pt['th_area']; ?></th>
                <th><?php echo $pt['th_name']; ?></th>
                <th><?php echo $pt['th_desc']; ?></th>
                <th><?php echo $pt['th_fee']; ?></th>
                <th><?php echo $pt['th_actions']; ?></th>
            </tr>
            <?php foreach ($services as $service): ?>
            <tr>
                <td><?php echo $service['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($service['area_name'] ?? 'General'); ?></strong></td>
                <td><?php echo htmlspecialchars($service['service_name']); ?></td>
                <td><?php echo htmlspecialchars($service['description']); ?></td>
                <td>$<?php echo number_format($service['consultation_fee'], 2); ?></td>
                <td>
                    <a href="?action=edit&id=<?php echo $service['id']; ?>" style="color: #2980b9; font-weight: bold; margin-right: 10px;"><?php echo $pt['edit']; ?></a>
                    <a href="?action=delete&id=<?php echo $service['id']; ?>" onclick="return confirm('<?php echo $pt['confirm_del']; ?>');" style="color: #e74c3c; font-weight: bold;"><?php echo $pt['delete']; ?></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>

    <?php include_once __DIR__ . '/../components/footer.php'; ?>
</body>
</html>