<?php
// Include language system
require_once __DIR__ . '/languages.php';

// Get current page name for active navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Get current language
$current_lang = getCurrentLang();
$is_rtl = isRTL();
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? t($page_title) . ' - ' : ''; ?>Mauri-Coding - Software Engineering Solutions</title>
    <link rel="stylesheet" href="css/style.css">
    <?php if ($is_rtl): ?>
    <style>
        body { direction: rtl; }
        .container { text-align: right; }
    </style>
    <?php endif; ?>
</head>
<body class="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>">
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <img src="assets/images/Logo.png" alt="Mauri-Coding Logo" class="logo-img">
                        <span class="logo-text">Mauri-Coding</span>
                    </a>
                </div>
                <div class="header-right">
                    <div class="language-switcher">
                        <button class="lang-toggle" aria-label="Language">
                            <span class="lang-icon">🌐</span>
                            <span class="lang-current"><?php echo strtoupper($current_lang); ?></span>
                        </button>
                        <div class="lang-dropdown">
                            <a href="?lang=en" class="lang-option <?php echo $current_lang == 'en' ? 'active' : ''; ?>">
                                <span>🇬🇧</span> English
                            </a>
                            <a href="?lang=ar" class="lang-option <?php echo $current_lang == 'ar' ? 'active' : ''; ?>">
                                <span>🇸🇦</span> العربية
                            </a>
                            <a href="?lang=fr" class="lang-option <?php echo $current_lang == 'fr' ? 'active' : ''; ?>">
                                <span>🇫🇷</span> Français
                            </a>
                        </div>
                    </div>
                    <button class="mobile-menu-toggle" aria-label="Toggle menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
                <nav class="main-nav" id="main-nav">
                    <ul>
                        <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><?php echo t('nav_home'); ?></a></li>
                        <li><a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>"><?php echo t('nav_about'); ?></a></li>
                        <li><a href="services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>"><?php echo t('nav_services'); ?></a></li>
                        <li><a href="projects.php" class="<?php echo $current_page == 'projects.php' ? 'active' : ''; ?>"><?php echo t('nav_projects'); ?></a></li>
                        <li><a href="contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>"><?php echo t('nav_contact'); ?></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main>
