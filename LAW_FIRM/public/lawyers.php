<?php
require_once '../config/db.php';
$stmt = $pdo->query("
    SELECT lp.*, u.full_name, u.email, pa.area_name 
    FROM lawyer_profiles lp
    JOIN users u ON lp.user_id = u.id
    JOIN practice_areas pa ON lp.practice_area_id = pa.id
");
$lawyers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Legal Team & Attorneys | LexViet Law Firm</title>
</head>
<body>
    <?php include_once __DIR__ . '/../components/header.php'; ?>
    <main class="container">
        <div class="breadcrumb">
            <a href="services.php">Home</a> &rarr; <span>Our Lawyers</span>
        </div>

        <h1>Meet Our Legal Attorneys</h1>
        <div class="grid-container">
            <?php foreach ($lawyers as $lawyer): ?>
                <article class="card" style="text-align: center;">
                    <img src="<?php echo htmlspecialchars($lawyer['photo_url']); ?>" 
                         alt="Profile photo of <?php echo htmlspecialchars($lawyer['full_name']); ?>" 
                         style="width: 125px; height: 125px; border-radius: 50%; object-fit: cover; border: 3px solid var(--gold); box-shadow: 0 4px 12px rgba(0,0,0,0.12); margin-bottom: 12px;">
                    <h2 style="margin-bottom: 4px;"><?php echo htmlspecialchars($lawyer['full_name']); ?></h2>
                    <p style="color: var(--gold-hover); font-weight: 600; font-size: 0.9rem; margin-top: 0; margin-bottom: 12px;">
                        <?php echo htmlspecialchars($lawyer['position']); ?> &bull; <?php echo htmlspecialchars($lawyer['area_name']); ?>
                    </p>
                    <p style="font-size: 0.92rem; color: var(--muted); text-align: left;">
                        <?php echo htmlspecialchars($lawyer['biography']); ?>
                    </p>
                    <div style="text-align: left; margin-top: 15px; padding-top: 12px; border-top: 1px solid var(--border); font-size: 0.85rem;">
                        <strong>Expertise:</strong> <?php echo htmlspecialchars($lawyer['expertise']); ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
    <?php include_once __DIR__ . '/../components/footer.php'; ?>
</body>
</html>