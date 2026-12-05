<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_theme = isset($_COOKIE['site_theme']) ? $_COOKIE['site_theme'] : 'light';
$current_lang = isset($_COOKIE['site_lang']) ? $_COOKIE['site_lang'] : 'en';

$translations = [
    'en' => [
        'portal' => 'LEXVIET COUNSEL',
        'tagline' => 'Attorneys at Law',
        'services' => 'Practice Areas',
        'lawyers' => 'Attorneys',
        'consult' => 'Book Consultation',
        'manage_srv' => 'Manage Services',
        'manage_req' => 'Case Workflow',
        'logout' => 'Sign Out',
        'login' => 'Client Login',
        'register' => 'Register'
    ],
    'vi' => [
        'portal' => 'LUẬT LEXVIET',
        'tagline' => 'Tư vấn & Tranh tụng',
        'services' => 'Dịch vụ Pháp lý',
        'lawyers' => 'Luật sư',
        'consult' => 'Đặt lịch Tư vấn',
        'manage_srv' => 'Quản lý Dịch vụ',
        'manage_req' => 'Quản lý Hồ sơ',
        'logout' => 'Đăng xuất',
        'login' => 'Đăng nhập',
        'register' => 'Đăng ký'
    ]
];
$t = $translations[$current_lang];
?>
<!DOCTYPE html>
<!-- Language attribute -->
<html lang="<?php echo htmlspecialchars($current_lang); ?>" data-theme="<?php echo htmlspecialchars($current_theme); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Meaningful Page Title -->
    <title><?php echo $t['portal']; ?> | <?php echo $t['tagline']; ?></title>
    
    <!-- Meta Description -->
    <meta name="description" content="LexViet Law Firm - Premier corporate law, family mediation, intellectual property, and online legal consultation.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Load External Stylesheet & Script from public/ Subfolders -->
    <link rel="stylesheet" href="../public/css/style.css">
    <script src="../public/js/script.js" defer></script>
</head>
<body>
    <!-- Semantic HTML (<header>, <nav>) -->
    <header class="site-header">
        <nav class="nav-links">
            <a href="../public/services.php" class="brand-identity">
                <span class="brand-icon">&#9878;</span>
                <span>
                    <span class="brand-title"><?php echo $t['portal']; ?></span>
                    <span class="brand-subtitle"><?php echo $t['tagline']; ?></span>
                </span>
            </a>

            <a href="../public/services.php"><?php echo $t['services']; ?></a>
            <a href="../public/lawyers.php"><?php echo $t['lawyers']; ?></a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../public/request_consultation.php"><?php echo $t['consult']; ?></a>
                <?php if ($_SESSION['role'] === 'Lawyer'): ?>
                    <a href="../public/manage_services.php"><?php echo $t['manage_srv']; ?></a>
                    <a href="../public/manage_requests.php"><?php echo $t['manage_req']; ?></a>
                <?php endif; ?>
                <span class="user-pill"><?php echo htmlspecialchars($_SESSION['full_name']); ?> &bull; <?php echo $_SESSION['role']; ?></span>
                <a href="../auth/logout.php" style="color: #f87171;"><?php echo $t['logout']; ?></a>
            <?php else: ?>
                <a href="../auth/login.php" style="color: #fbbf24;"><?php echo $t['login']; ?></a>
                <a href="../auth/register.php" style="background: var(--gold); color: #0f172a; font-weight: 600;"><?php echo $t['register']; ?></a>
            <?php endif; ?>
        </nav>
        
        <div class="utility-toggles">
            <button type="button" id="themeToggleBtn" onclick="toggleThemeInstant()" class="toggle-btn" style="cursor: pointer;">
                <?php echo ($current_theme === 'light') ? '🌙 Dark' : '☀️ Light'; ?>
            </button>

            <?php if ($current_lang === 'en'): ?>
                <a href="../public/set_language.php?lang=vi" class="toggle-btn">🇻🇳 VI</a>
            <?php else: ?>
                <a href="../public/set_language.php?lang=en" class="toggle-btn">🇺🇸 EN</a>
            <?php endif; ?>
        </div>
    </header>