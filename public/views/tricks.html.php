<?php require_once __DIR__ . '/layout/header.php'; ?>

<?php
$trickCards = $tricks ?? [
    ['id' => 1, 'discipline' => 'SLALOM', 'difficulty' => 'Beginner', 'name' => 'Cross', 'status' => 'Mastered', 'statusClass' => 'status-mastered'],
    ['id' => 2, 'discipline' => 'SLALOM', 'difficulty' => 'Intermediate', 'name' => 'Powerslide', 'status' => 'Learning', 'statusClass' => 'status-learning'],
    ['id' => 3, 'discipline' => 'SLALOM', 'difficulty' => 'Intermediate', 'name' => 'Soul grind', 'status' => 'Unlearned', 'statusClass' => 'status-unlearned'],
    ['id' => 1, 'discipline' => 'SLALOM', 'difficulty' => 'Beginner', 'name' => 'Cross', 'status' => 'Mastered', 'statusClass' => 'status-mastered'],
    ['id' => 2, 'discipline' => 'SLALOM', 'difficulty' => 'Intermediate', 'name' => 'Powerslide', 'status' => 'Learning', 'statusClass' => 'status-learning'],
    ['id' => 3, 'discipline' => 'SLALOM', 'difficulty' => 'Intermediate', 'name' => 'Soul grind', 'status' => 'Unlearned', 'statusClass' => 'status-unlearned'],
];
?>

<section class="hero-card tricks-hero">
    <div class="hero-text">
        <p class="eyebrow-text">Find new tricks for yourself to learn</p>
        <h1>Tricks</h1>
        <p class="subtitle-text">Get better 1% everyday</p>
    </div>
</section>

<section class="tricks-toolbar" aria-label="Search and sort tricks">
    <div class="search-input-wrapper">
        <svg class="toolbar-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="search" class="search-input" placeholder="Search tricks, techniques, or disciplines..." aria-label="Search tricks">
        <kbd class="shortcut-badge">⌘ K</kbd>
    </div>
    <button type="button" class="sort-btn">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <line x1="4" y1="6" x2="14" y2="6"></line>
            <line x1="4" y1="12" x2="11" y2="12"></line>
            <line x1="4" y1="18" x2="8" y2="18"></line>
            <polyline points="15 15 18 18 21 15"></polyline>
            <line x1="18" y1="6" x2="18" y2="18"></line>
        </svg>
        <span>Recommended</span>
    </button>
</section>

<div class="tricks-layout">
    <aside class="tricks-sidebar" aria-label="Filter tricks">
        <a href="#progress" class="progress-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
            <span>My progress</span>
        </a>

        <h2 class="sidebar-brand-title">Explore tricks</h2>

        <ul class="discipline-list">
            <li>
                <button type="button" class="discipline-btn active">
                    <span>All disciplines</span>
                    <span class="count">128</span>
                </button>
            </li>
            <li>
                <button type="button" class="discipline-btn">
                    <span>Slalom</span>
                    <span class="count">54</span>
                </button>
            </li>
            <li>
                <button type="button" class="discipline-btn">
                    <span>Freeride</span>
                    <span class="count">42</span>
                </button>
            </li>
            <li>
                <button type="button" class="discipline-btn">
                    <span>Aggressive</span>
                    <span class="count">32</span>
                </button>
            </li>
        </ul>

        <div class="filter-group">
            <h3>MY MASTERY</h3>
            <label class="checkbox-label">
                <input type="checkbox" name="mastery" value="unlearned">
                <span>Unlearned</span>
            </label>
            <label class="checkbox-label">
                <input type="checkbox" name="mastery" value="learning">
                <span>Learning</span>
            </label>
            <label class="checkbox-label">
                <input type="checkbox" name="mastery" value="mastered">
                <span>Mastered</span>
            </label>
        </div>

        <div class="filter-group">
            <h3>DIFFICULTY</h3>
            <label class="checkbox-label">
                <input type="checkbox" name="difficulty" value="beginner">
                <span>Beginner</span>
            </label>
            <label class="checkbox-label">
                <input type="checkbox" name="difficulty" value="intermediate">
                <span>Intermediate</span>
            </label>
            <label class="checkbox-label">
                <input type="checkbox" name="difficulty" value="advanced">
                <span>Advanced</span>
            </label>
        </div>
    </aside>

    <div class="tricks-main">
        <div class="tricks-grid-frame">
            <div class="tricks-grid">
                <?php foreach ($trickCards as $trick): ?>
                    <article class="trick-card">
                        <div class="trick-card-media">
                            <button type="button" class="bookmark-btn" aria-label="Bookmark <?= htmlspecialchars($trick['name']) ?>">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </button>
                            <a href="/tricks/<?= (int) $trick['id'] ?>" class="trick-image-link">
                                <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($trick['name']) ?>">
                            </a>
                        </div>
                        <div class="trick-card-body">
                            <div class="trick-meta">
                                <span class="trick-discipline"><?= htmlspecialchars($trick['discipline']) ?></span>
                                <span class="trick-difficulty"><?= htmlspecialchars($trick['difficulty']) ?></span>
                            </div>
                            <h3 class="trick-title">
                                <a href="/tricks/<?= (int) $trick['id'] ?>"><?= htmlspecialchars($trick['name']) ?></a>
                            </h3>
                            <div class="trick-card-footer">
                                <span class="status-badge <?= htmlspecialchars($trick['statusClass']) ?>">
                                    ✓ <?= htmlspecialchars($trick['status']) ?>
                                </span>
                                <a href="/tricks/<?= (int) $trick['id'] ?>" class="card-expand-link" aria-label="View details">⌄</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tricks-pagination">
            <span class="pagination-info">Showing 1–6 of 128 tricks</span>
            <nav class="pagination-controls" aria-label="Pagination">
                <a href="?page=1" class="page-btn active">1</a>
                <a href="?page=2" class="page-btn">2</a>
                <a href="?page=3" class="page-btn">3</a>
                <a href="?page=2" class="page-btn page-next">Next →</a>
            </nav>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>