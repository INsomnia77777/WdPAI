<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'BladeCrew') ?></title>
    <script>
        (function () {
            const storageKey = 'theme';
            let savedTheme = null;

            try {
                savedTheme = localStorage.getItem(storageKey);
            } catch (error) {
                savedTheme = null;
            }

            const hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            document.documentElement.dataset.theme = hasSavedTheme
                ? savedTheme
                : (systemPrefersDark ? 'dark' : 'light');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/earlyaccess/jejuhallasan.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=dark_mode,light_mode,notifications,settings">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="header-banner-bg" aria-hidden="true">
            <img src="/assets/images/banner-pink.jpg" alt="" class="banner-img">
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
                <button
                    type="button"
                    class="icon-btn theme-toggle"
                    aria-label="Switch to dark theme"
                    aria-pressed="false"
                    title="Change theme"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">dark_mode</span>
                </button>
                <button type="button" class="icon-btn" aria-label="Settings">
                    <span class="material-symbols-outlined" aria-hidden="true">settings</span>
                </button>
                <button type="button" class="icon-btn" aria-label="Notifications">
                    <span class="material-symbols-outlined" aria-hidden="true">notifications</span>
                </button>
                <div class="user-menu">
                    <span class="user-avatar">AK</span>
                    <button type="button" class="dropdown-toggle" aria-label="User menu">▾</button>
                </div>
            </div>
        </div>
    </header>
    <main class="page-content">