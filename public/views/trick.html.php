<?php require_once __DIR__ . '/layout/header.php'; ?>

<?php
$trickName = $name ?? ($trick['name'] ?? 'Cross');
$trickDiscipline = $discipline ?? ($trick['discipline'] ?? 'Slalom');
$trickDifficulty = $difficulty ?? ($trick['difficulty'] ?? 'Beginner');
$trickTagline = $tagline ?? 'Build your slalom foundations, one cone at a time.';
$trickDescription = $description ?? 'Cross is a forward slalom move: your skates cross and uncross as you weave around a line of cones.';
$trickStatus = $status ?? 'Mastered';

$tutorials = $recommendedTutorials ?? [
    ['number' => '01', 'title' => 'Title - author', 'url' => 'https://www.youtube.com/watch=example'],
    ['number' => '02', 'title' => 'Title - author', 'url' => 'https://www.youtube.com/watch=example'],
    ['number' => '03', 'title' => 'Title - author', 'url' => 'https://www.youtube.com/watch=example'],
    ['number' => '04', 'title' => 'Title - author', 'url' => 'https://www.youtube.com/watch=example'],
];

$relatedTricks = [
    ['id' => 2, 'discipline' => 'SLALOM', 'difficulty' => 'Intermediate', 'name' => 'Powerslide', 'status' => 'Learning', 'statusClass' => 'status-learning'],
    ['id' => 3, 'discipline' => 'SLALOM', 'difficulty' => 'Intermediate', 'name' => 'Soul grind', 'status' => 'Unlearned', 'statusClass' => 'status-unlearned'],
];
?>

<section class="hero-card trick-detail-hero">
    <div class="hero-text">
        <a href="/tricks" class="back-link">← Back to tricks</a>
        <p class="eyebrow-text"><?= htmlspecialchars(strtoupper($trickDiscipline . ' / ' . $trickDifficulty)) ?></p>
        <h1><?= htmlspecialchars($trickName) ?></h1>
        <p class="subtitle-text"><?= htmlspecialchars($trickTagline) ?></p>
    </div>
    <div class="hero-status-box">
        <span class="hero-status-badge">✓ <?= htmlspecialchars($trickStatus) ?></span>
    </div>
</section>

<section class="trick-overview-grid">
    <div class="trick-detail-media">
        <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($trickName) ?>">
    </div>

    <article class="info-card trick-about-card">
        <h2>About this trick</h2>
        <p class="trick-description"><?= htmlspecialchars($trickDescription) ?></p>

        <div class="trick-specs">
            <div class="spec-item">
                <span class="spec-label">DISCIPLINE</span>
                <strong class="spec-value"><?= htmlspecialchars(ucfirst(strtolower($trickDiscipline))) ?></strong>
            </div>
            <div class="spec-item">
                <span class="spec-label">DIFFICULTY</span>
                <strong class="spec-value"><?= htmlspecialchars(ucfirst(strtolower($trickDifficulty))) ?></strong>
            </div>
        </div>

        <div class="trick-progress-block">
            <span class="spec-label">MY PROGRESS</span>
            <div class="progress-pills" role="group" aria-label="Trick mastery status">
                <button type="button" class="progress-pill">Unlearned</button>
                <button type="button" class="progress-pill">Learning</button>
                <button type="button" class="progress-pill">Learning</button>
                <button type="button" class="progress-pill active">Mastered</button>
            </div>
            <p class="progress-caption">You have this trick in your repertoire.</p>
        </div>
    </article>
</section>

<section class="trick-guides-grid">
    <article class="info-card tutorials-card">
        <h2>Recommended tutorials:</h2>
        <div class="tutorials-scroll-list">
            <?php foreach ($tutorials as $tutorial): ?>
                <div class="tutorial-item">
                    <span class="tutorial-number"><?= htmlspecialchars($tutorial['number']) ?></span>
                    <div class="tutorial-info">
                        <strong><?= htmlspecialchars($tutorial['title']) ?></strong>
                        <a href="<?= htmlspecialchars($tutorial['url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= htmlspecialchars($tutorial['url']) ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </article>

    <article class="info-card tips-card">
        <h2>Before you start</h2>
        <p>Feel comfortable gliding forward, turning and stopping before trying the cone line.</p>

        <h2 class="tips-subheading">Keep in mind</h2>
        <ul class="tips-list">
            <li>Look ahead, not down at your skates.</li>
            <li>Keep your knees soft and your upper body calm.</li>
            <li>Practice both crossing directions.</li>
            <li>Wear protective gear and start slowly.</li>
        </ul>
    </article>
</section>

<section class="explore-more-section">
    <div class="explore-more-intro">
        <div>
            <p class="explore-eyebrow">Keep rolling</p>
            <h2>Explore more tricks</h2>
            <p class="explore-desc">Find your next challenge in the trick dictionary and keep building your own skating repertoire.</p>
        </div>
        <a href="/tricks" class="explore-back-link">← Browse all tricks</a>
    </div>

    <div class="explore-more-cards">
        <?php foreach ($relatedTricks as $item): ?>
            <article class="trick-card">
                <div class="trick-card-media">
                    <button type="button" class="bookmark-btn" aria-label="Bookmark <?= htmlspecialchars($item['name']) ?>">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </button>
                    <a href="/tricks/<?= (int) $item['id'] ?>" class="trick-image-link">
                        <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($item['name']) ?>">
                    </a>
                </div>
                <div class="trick-card-body">
                    <div class="trick-meta">
                        <span class="trick-discipline"><?= htmlspecialchars($item['discipline']) ?></span>
                        <span class="trick-difficulty"><?= htmlspecialchars($item['difficulty']) ?></span>
                    </div>
                    <h3 class="trick-title">
                        <a href="/tricks/<?= (int) $item['id'] ?>"><?= htmlspecialchars($item['name']) ?></a>
                    </h3>
                    <div class="trick-card-footer">
                        <span class="status-badge <?= htmlspecialchars($item['statusClass']) ?>">
                            ✓ <?= htmlspecialchars($item['status']) ?>
                        </span>
                        <a href="/tricks/<?= (int) $item['id'] ?>" class="card-expand-link" aria-label="View details">⌄</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>