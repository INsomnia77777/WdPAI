<?php require_once __DIR__ . '/layout/header.php'; ?>

<section class="hero-card trick-detail-hero">
    <div class="hero-text">
        <a href="/tricks" class="back-link">← Back to tricks</a>
        <p class="eyebrow-text"><?= htmlspecialchars(strtoupper($trick->getDiscipline() . ' / ' . $trick->getDifficulty())) ?></p>
        <h1><?= htmlspecialchars($trick->getName()) ?></h1>
        <p class="subtitle-text">Build your skating foundations, one move at a time.</p>
    </div>

    <span class="hero-status-badge"><?= htmlspecialchars($trick->getStatus()) ?></span>
</section>

<section class="trick-overview-grid">
    <div class="trick-detail-media">
        <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($trick->getName()) ?>">
    </div>

    <article class="info-card trick-about-card">
        <h2>About this trick</h2>
        <p class="trick-description"><?= htmlspecialchars($trick->getDescription()) ?></p>

        <div class="trick-specs">
            <div class="spec-item">
                <span class="spec-label">DISCIPLINE</span>
                <strong class="spec-value"><?= htmlspecialchars($trick->getDiscipline()) ?></strong>
            </div>
            <div class="spec-item">
                <span class="spec-label">DIFFICULTY</span>
                <strong class="spec-value"><?= htmlspecialchars($trick->getDifficulty()) ?></strong>
            </div>
        </div>

        <div class="trick-progress-block">
            <span class="spec-label">MY PROGRESS</span>
            <div class="progress-pills">
                <?php foreach (['Unlearned', 'Learning', 'Mastered'] as $pillStatus): ?>
                    <span class="progress-pill <?= strtolower($trick->getStatus()) === strtolower($pillStatus) ? 'active' : '' ?>">
                        <?= htmlspecialchars($pillStatus) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
    </article>
</section>

<section class="trick-guides-grid">
    <article class="info-card tutorials-card">
        <h2>Recommended tutorials:</h2>
        <div class="tutorials-scroll-list">
            <?php foreach ($trick->getTutorials() as $index => $tutorial): ?>
                <div class="tutorial-item">
                    <span class="tutorial-number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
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
        <h2>Keep in mind</h2>
        <ul class="tips-list">
            <?php foreach ($trick->getTips() as $tip): ?>
                <li><?= htmlspecialchars($tip) ?></li>
            <?php endforeach; ?>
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
        <?php foreach ($relatedTricks as $related): ?>
            <article class="trick-card">
                <div class="trick-card-media">
                    <a href="/tricks/<?= $related->getId() ?>" class="trick-image-link">
                        <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($related->getName()) ?>">
                    </a>
                </div>
                <div class="trick-card-body">
                    <div class="trick-meta">
                        <span class="trick-discipline"><?= htmlspecialchars(strtoupper($related->getDiscipline())) ?></span>
                        <span class="trick-difficulty"><?= htmlspecialchars($related->getDifficulty()) ?></span>
                    </div>
                    <h3 class="trick-title">
                        <a href="/tricks/<?= $related->getId() ?>"><?= htmlspecialchars($related->getName()) ?></a>
                    </h3>
                    <div class="trick-card-footer">
                        <span class="status-badge <?= htmlspecialchars($related->getStatusCssClass()) ?>">
                            <?= htmlspecialchars($related->getStatus()) ?>
                        </span>
                        <a href="/tricks/<?= $related->getId() ?>" class="card-expand-link">⌄</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>