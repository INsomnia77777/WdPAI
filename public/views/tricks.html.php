<?php require_once __DIR__ . '/layout/header.php'; ?>

<?php
$q = $filters['q'] ?? '';
$activeDiscipline = strtolower($filters['discipline'] ?? 'all');
$activeDifficulties = array_map('strtolower', $filters['difficulty'] ?? []);
$activeStatuses = array_map('strtolower', $filters['status'] ?? []);
$activeSort = $filters['sort'] ?? 'recommended';
$totalCount = $totalTricksCount ?? count($tricks);
?>

<section class="hero-card tricks-hero">
    <div class="hero-text">
        <p class="eyebrow-text">Find new tricks for yourself to learn</p>
        <h1>Tricks</h1>
        <p class="subtitle-text">Get better 1% everyday</p>
    </div>
</section>

<form method="get" action="/tricks" class="tricks-filter-form">
    <div class="tricks-toolbar">
        <div class="search-input-wrapper">
            <svg class="toolbar-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input
                type="search"
                name="q"
                class="search-input"
                value="<?= htmlspecialchars($q) ?>"
                placeholder="Search tricks, techniques, or disciplines..."
                aria-label="Search tricks"
            >
            <button type="submit" class="sort-btn">Search</button>
        </div>

        <label class="sort-btn" aria-label="Sort tricks">
            <select name="sort" onchange="this.form.submit()" style="border:none; background:transparent; font:inherit; color:inherit; cursor:pointer;">
                <option value="recommended" <?= $activeSort === 'recommended' ? 'selected' : '' ?>>Recommended</option>
                <option value="az" <?= $activeSort === 'az' ? 'selected' : '' ?>>Name: A → Z</option>
                <option value="za" <?= $activeSort === 'za' ? 'selected' : '' ?>>Name: Z → A</option>
            </select>
        </label>
    </div>

    <div class="tricks-layout" style="margin-top: 24px;">
        <aside class="tricks-sidebar" aria-label="Tricks filters">
            <a href="/tricks" class="progress-btn">Reset filters</a>

            <h2 class="sidebar-brand-title">Explore tricks</h2>

            <ul class="discipline-list">
                <li>
                    <button type="submit" name="discipline" value="all" class="discipline-btn <?= $activeDiscipline === 'all' ? 'active' : '' ?>">
                        <span>All disciplines</span>
                        <span class="count"><?= (int) $totalCount ?></span>
                    </button>
                </li>
                <li>
                    <button type="submit" name="discipline" value="slalom" class="discipline-btn <?= $activeDiscipline === 'slalom' ? 'active' : '' ?>">
                        <span>Slalom</span>
                        <span class="count">2</span>
                    </button>
                </li>
                <li>
                    <button type="submit" name="discipline" value="freeride" class="discipline-btn <?= $activeDiscipline === 'freeride' ? 'active' : '' ?>">
                        <span>Freeride</span>
                        <span class="count">2</span>
                    </button>
                </li>
                <li>
                    <button type="submit" name="discipline" value="aggressive" class="discipline-btn <?= $activeDiscipline === 'aggressive' ? 'active' : '' ?>">
                        <span>Aggressive</span>
                        <span class="count">2</span>
                    </button>
                </li>
            </ul>

            <input type="hidden" name="discipline" value="<?= htmlspecialchars($activeDiscipline) ?>">

            <div class="filter-group">
                <h3>MY MASTERY</h3>
                <?php foreach (['Unlearned', 'Learning', 'Mastered'] as $statusOption): ?>
                    <label class="checkbox-label">
                        <input
                            type="checkbox"
                            name="status[]"
                            value="<?= htmlspecialchars($statusOption) ?>"
                            <?= in_array(strtolower($statusOption), $activeStatuses, true) ? 'checked' : '' ?>
                        >
                        <span><?= htmlspecialchars($statusOption) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="filter-group">
                <h3>DIFFICULTY</h3>
                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $diffOption): ?>
                    <label class="checkbox-label">
                        <input
                            type="checkbox"
                            name="difficulty[]"
                            value="<?= htmlspecialchars($diffOption) ?>"
                            <?= in_array(strtolower($diffOption), $activeDifficulties, true) ? 'checked' : '' ?>
                        >
                        <span><?= htmlspecialchars($diffOption) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="progress-btn">Apply filters</button>
        </aside>

        <div class="tricks-main">
            <div class="tricks-grid-frame">
                <?php if ($tricks === []): ?>
                    <div class="info-card" style="text-align: center;">
                        <h2>No tricks match your filters</h2>
                        <hr class="accent-divider">
                        <p>Try clearing your search query or resetting selected filters.</p>
                    </div>
                <?php else: ?>
                    <div class="tricks-grid">
                        <?php foreach ($tricks as $trick): ?>
                            <article class="trick-card">
                                <div class="trick-card-media">
                                    <a href="/tricks/<?= $trick->getId() ?>" class="trick-image-link">
                                        <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($trick->getName()) ?>">
                                    </a>
                                    <button type="button" class="bookmark-btn" aria-label="Save <?= htmlspecialchars($trick->getName()) ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="trick-card-body">
                                    <div class="trick-meta">
                                        <span class="trick-discipline"><?= htmlspecialchars(strtoupper($trick->getDiscipline())) ?></span>
                                        <span class="trick-difficulty"><?= htmlspecialchars($trick->getDifficulty()) ?></span>
                                    </div>

                                    <h3 class="trick-title">
                                        <a href="/tricks/<?= $trick->getId() ?>"><?= htmlspecialchars($trick->getName()) ?></a>
                                    </h3>

                                    <div class="trick-card-footer">
                                        <span class="status-badge <?= htmlspecialchars($trick->getStatusCssClass()) ?>">
                                            <?= htmlspecialchars($trick->getStatus()) ?>
                                        </span>
                                        <a href="/tricks/<?= $trick->getId() ?>" class="card-expand-link" aria-label="View details">⌄</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="tricks-pagination">
                <p class="pagination-info">Showing <?= count($tricks) ?> of <?= (int) $totalCount ?> tricks</p>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/layout/footer.php'; ?>