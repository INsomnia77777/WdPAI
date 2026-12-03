<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'BladeCrew') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/jejuhallasan.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=notifications,settings">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="header-banner-bg">
            <img src="/assets/images/nav-banner.jpg" alt="" class="banner-img">
        </div>

        <div class="header-container">
            <a href="/" class="brand-logo">BladeCrew</a>

            <?php $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="/" class="nav-btn <?= $currentPath === '/' ? 'active' : '' ?>">Homepage</a>
                <a href="/tricks" class="nav-btn <?= str_starts_with($currentPath, '/tricks') ? 'active' : '' ?>">Tricks</a>
                <a href="/spotfinder" class="nav-btn <?= str_starts_with($currentPath, '/spotfinder') ? 'active' : '' ?>">SpotFinder</a>
                <a href="/groups" class="nav-btn <?= str_starts_with($currentPath, '/groups') ? 'active' : '' ?>">Groups</a>
            </nav>

            <div class="header-actions">
                <button type="button" class="icon-btn" aria-label="Settings">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <button type="button" class="icon-btn" aria-label="Notifications">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <div class="user-menu">
                    <span class="user-avatar">AK</span>
                    <button type="button" class="dropdown-toggle" aria-label="User menu">▾</button>
                </div>
            </div>
        </div>
    </header>

    <main class="page-content">
