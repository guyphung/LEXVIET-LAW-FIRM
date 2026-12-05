<?php
require_once '../config/db.php';
$areas = $pdo->query("SELECT * FROM practice_areas")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Legal Services & Practice Areas | LexViet Law Firm</title>
</head>
<body>
    <?php include_once __DIR__ . '/../components/header.php'; ?>
    <main class="container">
        <div class="breadcrumb">
            <a href="services.php">Home</a> &rarr; <span>Legal Services</span>
        </div>

        <section class="hero-banner">
            <h1><?php echo ($current_lang === 'vi') ? 'Dịch vụ Pháp lý & Lĩnh vực Tư vấn' : 'Trusted Legal Counsel & Representation'; ?></h1>
            <p><?php echo ($current_lang === 'vi') 
                ? 'Bảo vệ quyền lợi doanh nghiệp và cá nhân với đội ngũ luật sư giàu kinh nghiệm trong lĩnh vực Doanh nghiệp, Dân sự, Sở hữu trí tuệ và Bất động sản.' 
                : 'Delivering strategic corporate advisory, dispute resolution, and tailored legal representation across Vietnam.'; ?></p>
        </section>
        
        <!-- Search & Category Filter Bar (AJAX 1) -->
        <section class="card" style="display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-end; padding: 20px 24px;">
            <div style="flex: 2; min-width: 240px;">
                <label for="searchKeyword">🔍 <?php echo ($current_lang === 'vi') ? 'Tìm kiếm dịch vụ:' : 'Keyword Search:'; ?></label>
                <input type="text" id="searchKeyword" placeholder="Search corporate, divorce, trademark..." onkeyup="filterServices()" style="margin-bottom: 0;">
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label for="filterArea">⚖️ <?php echo ($current_lang === 'vi') ? 'Lĩnh vực Chuyên môn:' : 'Practice Area:'; ?></label>
                <select id="filterArea" onchange="filterServices()" style="margin-bottom: 0;">
                    <option value="">All Practice Areas</option>
                    <?php foreach ($areas as $area): ?>
                        <option value="<?php echo $area['id']; ?>"><?php echo htmlspecialchars($area['area_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </section>

        <!-- Dynamic AJAX Results Container -->
        <section id="servicesList" class="grid-container">
            <?php include 'ajax_filter_services.php'; ?>
        </section>
    </main>
    <?php include_once __DIR__ . '/../components/footer.php'; ?>
</body>
</html>