<?php require_once __DIR__ . '/layout/header.php'; ?>

<?php
$activeSpot = $spots[0] ?? null;
?>

<section class="hero-card spotfinder-hero">
    <div class="hero-text">
        <p class="eyebrow-text">Let's explore on skates</p>
        <h1>SpotFinder</h1>
        <p class="subtitle-text">From your neighborhood ledge to your next favorite place to roll.</p>
    </div>
    <a href="#add-spot-section" class="add-spot-btn">+ Add a spot</a>
</section>

<?php if (!empty($addedSuccess)): ?>
    <div class="info-card" role="status" style="border: 2px solid var(--color-accent);">
        <p style="font-weight: 700; text-align: center;">
            ✓ New skating spot has been added and saved!
        </p>
    </div>
<?php endif; ?>

<form method="get" action="/spotfinder" class="spotfinder-toolbar">
    <div class="spotfinder-filters-row">
        <div class="location-search-box">
            <input
                type="text"
                name="city"
                class="location-input"
                value="<?= htmlspecialchars($cityQuery ?? '') ?>"
                placeholder="Search city, district or spot..."
                aria-label="Search spot location"
            >
            <?php if (!empty($cityQuery)): ?>
                <a href="/spotfinder" class="clear-location-btn" aria-label="Clear search">×</a>
            <?php endif; ?>
        </div>

        <div class="spot-chip-group">
            <?php foreach (['all' => 'All disciplines', 'Slalom' => 'Slalom', 'Freeride' => 'Freeride', 'Aggressive' => 'Aggressive'] as $val => $label): ?>
                <button
                    type="submit"
                    name="discipline"
                    value="<?= htmlspecialchars($val) ?>"
                    class="spot-chip <?= strtolower($activeDiscipline ?? 'all') === strtolower($val) ? 'active' : '' ?>"
                >
                    <?= htmlspecialchars($label) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</form>

<div class="spotfinder-layout">
    <aside class="spots-list-column" aria-label="Spots list">
        <div class="spots-list-header">
            <span><?= count($spots) ?> spots found</span>
        </div>

        <div class="spots-cards-stack">
            <?php if ($spots === []): ?>
                <div class="info-card">
                    <p>No spots matched your search criteria.</p>
                </div>
            <?php else: ?>
                <?php foreach ($spots as $index => $spot): ?>
                    <article class="spot-list-card <?= $index === 0 ? 'active' : '' ?>">
                        <div class="spot-thumb">
                            <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($spot->getName()) ?>">
                        </div>
                        <div class="spot-card-content">
                            <h3><?= htmlspecialchars($spot->getName()) ?></h3>
                            <p class="spot-location"><?= htmlspecialchars($spot->getLocation()) ?></p>
                            <p class="spot-rating">
                                <span class="star-icon">★</span> <?= number_format($spot->getRating(), 1) ?> (<?= $spot->getReviewsCount() ?> ratings)
                            </p>
                            <div class="spot-card-bottom">
                                <span class="spot-disciplines"><?= htmlspecialchars($spot->getDisciplines()) ?></span>
                                <span class="spot-open-status"><?= $spot->isOpen() ? 'Open now' : 'Closed' ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <a href="#add-spot-section" class="hidden-gem-card">
            <span class="gem-pin-icon" aria-hidden="true">📍</span>
            <div>
                <strong>Know a hidden gem?</strong>
                <p>Add your local spot using the form below.</p>
            </div>
        </a>
    </aside>

    <section class="spotfinder-map-area" aria-label="Spot preview">
        <div class="map-placeholder-media">
            <img src="/assets/images/home-community.png" alt="Map preview placeholder">
        </div>

        <?php if ($activeSpot !== null): ?>
            <article class="map-spot-preview">
                <div class="preview-media">
                    <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($activeSpot->getName()) ?>">
                </div>
                <div class="preview-body">
                    <div class="preview-header">
                        <h3><?= htmlspecialchars($activeSpot->getName()) ?></h3>
                    </div>
                    <p class="preview-rating">
                        ★ <?= number_format($activeSpot->getRating(), 1) ?> (<?= $activeSpot->getReviewsCount() ?> ratings) · <?= htmlspecialchars($activeSpot->getLocation()) ?>
                    </p>
                    <p class="preview-description"><?= htmlspecialchars($activeSpot->getDescription()) ?></p>
                    <p class="preview-tags">
                        <span class="status-dot">●</span> <?= $activeSpot->isOpen() ? 'Open now' : 'Closed' ?> · <?= htmlspecialchars($activeSpot->getDisciplines()) ?>
                    </p>
                </div>
            </article>
        <?php endif; ?>
    </section>
</div>

<section id="add-spot-section" class="full-width-section">
    <article class="info-card">
        <h2>Add a new skating spot</h2>
        <hr class="accent-divider">

        <form method="post" action="/spotfinder/add" style="display: grid; gap: 16px; max-width: 680px; margin: 0 auto;">
            <div>
                <label for="spot-name" style="display:block; font-weight:700; margin-bottom:6px;">Spot name *</label>
                <input
                    id="spot-name"
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                    placeholder="e.g. Jordan Park Skateplaza"
                    style="width:100%; padding:10px 12px; border-radius:4px; border:1px solid var(--color-border-strong); background:var(--color-surface-soft); color:var(--color-text);"
                >
                <?php if (isset($errors['name'])): ?>
                    <p style="color:#be123c; font-size:0.82rem; margin-top:4px;"><?= htmlspecialchars($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="spot-location" style="display:block; font-weight:700; margin-bottom:6px;">Location / District *</label>
                <input
                    id="spot-location"
                    type="text"
                    name="location"
                    value="<?= htmlspecialchars($old['location'] ?? '') ?>"
                    placeholder="e.g. Kraków, Centrum · 1.5 km"
                    style="width:100%; padding:10px 12px; border-radius:4px; border:1px solid var(--color-border-strong); background:var(--color-surface-soft); color:var(--color-text);"
                >
                <?php if (isset($errors['location'])): ?>
                    <p style="color:#be123c; font-size:0.82rem; margin-top:4px;"><?= htmlspecialchars($errors['location']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="spot-disciplines" style="display:block; font-weight:700; margin-bottom:6px;">Best for discipline *</label>
                <select
                    id="spot-disciplines"
                    name="disciplines"
                    style="width:100%; padding:10px 12px; border-radius:4px; border:1px solid var(--color-border-strong); background:var(--color-surface-soft); color:var(--color-text);"
                >
                    <option value="">-- Select discipline --</option>
                    <?php foreach (['Slalom', 'Freeride', 'Aggressive', 'Slalom · Freeride', 'Aggressive · Freeride'] as $opt): ?>
                        <option value="<?= htmlspecialchars($opt) ?>" <?= ($old['disciplines'] ?? '') === $opt ? 'selected' : '' ?>>
                            <?= htmlspecialchars($opt) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['disciplines'])): ?>
                    <p style="color:#be123c; font-size:0.82rem; margin-top:4px;"><?= htmlspecialchars($errors['disciplines']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="spot-description" style="display:block; font-weight:700; margin-bottom:6px;">Surface &amp; obstacle details *</label>
                <textarea
                    id="spot-description"
                    name="description"
                    rows="3"
                    placeholder="Describe surface quality, ledges, rails, lighting..."
                    style="width:100%; padding:10px 12px; border-radius:4px; border:1px solid var(--color-border-strong); background:var(--color-surface-soft); color:var(--color-text);"
                ><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <p style="color:#be123c; font-size:0.82rem; margin-top:4px;"><?= htmlspecialchars($errors['description']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="progress-btn" style="border:none;">Save skating spot</button>
        </form>
    </article>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>