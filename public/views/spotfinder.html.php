<?php require_once __DIR__ . '/layout/header.php'; ?>

<?php
$spots = $spotList ?? [
    [
        'name' => 'Bercy Skatepark',
        'location' => '12th arrondissement · 1.2 km',
        'rating' => '4.8',
        'reviews' => 124,
        'disciplines' => 'Aggressive · Freeride',
        'status' => 'Open now',
        'active' => true,
    ],
    [
        'name' => 'Place de la Bastille',
        'location' => '11th arrondissement · 2.4 km',
        'rating' => '4.6',
        'reviews' => 86,
        'disciplines' => 'Slalom · Freeride',
        'status' => 'Open now',
        'active' => false,
    ],
    [
        'name' => 'Quai de la Gare',
        'location' => '13th arrondissement · 1.8 km',
        'rating' => '4.7',
        'reviews' => 62,
        'disciplines' => 'Freeride · Slalom',
        'status' => 'Open now',
        'active' => false,
    ],
    [
        'name' => 'Espace glisse de Paris',
        'location' => '18th arrondissement · 6.1 km',
        'rating' => '4.9',
        'reviews' => 203,
        'disciplines' => 'Aggressive',
        'status' => 'Open now',
        'active' => false,
    ],
    [
        'name' => 'Trocadéro Esplanade',
        'location' => '16th arrondissement · 5.4 km',
        'rating' => '4.8',
        'reviews' => 178,
        'disciplines' => 'Slalom · Freeride',
        'status' => 'Open now',
        'active' => false,
    ],
    [
        'name' => 'Place de la République',
        'location' => '3rd arrondissement · 3.1 km',
        'rating' => '4.5',
        'reviews' => 94,
        'disciplines' => 'Freeride · Aggressive',
        'status' => 'Open now',
        'active' => false,
    ],
];
?>

<section class="hero-card spotfinder-hero">
    <div class="hero-text">
        <p class="eyebrow-text">Let's explore on skates</p>
        <h1>SpotFinder</h1>
        <p class="subtitle-text">From your neighborhood ledge to your next favorite place to roll.</p>
    </div>
    <a href="#add-spot" class="add-spot-btn">+ Add a spot</a>
</section>

<section class="spotfinder-toolbar" aria-label="Search and filter spots">
    <div class="spotfinder-filters-row">
        <div class="location-search-box">
            <svg class="toolbar-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" class="location-input" value="Paris, France" aria-label="Search location">
            <button type="button" class="clear-location-btn" aria-label="Clear location">×</button>
        </div>

        <div class="spot-chip-group" role="group" aria-label="Discipline filters">
            <button type="button" class="spot-chip active">All disciplines</button>
            <button type="button" class="spot-chip">Slalom</button>
            <button type="button" class="spot-chip">Freeride</button>
            <button type="button" class="spot-chip">Aggressive</button>
        </div>

        <span class="toolbar-divider" aria-hidden="true"></span>

        <div class="spot-chip-group">
            <button type="button" class="spot-chip">☆ 4+ rating</button>
            <button type="button" class="spot-chip">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <line x1="4" y1="18" x2="20" y2="18"></line>
                    <circle cx="9" cy="6" r="2" fill="currentColor"></circle>
                    <circle cx="15" cy="12" r="2" fill="currentColor"></circle>
                    <circle cx="11" cy="18" r="2" fill="currentColor"></circle>
                </svg>
                <span>More filters</span>
            </button>
        </div>
    </div>

    <a href="#saved-spots" class="saved-spots-link">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
        </svg>
        <span>Saved spots</span>
    </a>
</section>

<div class="spotfinder-layout">
    <aside class="spots-list-column" aria-label="Nearby skating spots">
        <div class="spots-list-header">
            <strong>24 spots around Paris</strong>
            <button type="button" class="spots-sort-trigger">Nearest first ↓</button>
        </div>

        <div class="spots-cards-stack">
            <?php foreach ($spots as $spot): ?>
                <article class="spot-list-card <?= $spot['active'] ? 'active' : '' ?>">
                    <div class="spot-thumb">
                        <img src="/assets/images/home-community.png" alt="<?= htmlspecialchars($spot['name']) ?>">
                    </div>
                    <div class="spot-card-content">
                        <h3><?= htmlspecialchars($spot['name']) ?></h3>
                        <p class="spot-location"><?= htmlspecialchars($spot['location']) ?></p>
                        <p class="spot-rating">
                            <span class="star-icon">★</span>
                            <strong><?= htmlspecialchars($spot['rating']) ?></strong>
                            <span>(<?= (int) $spot['reviews'] ?> ratings)</span>
                        </p>
                        <div class="spot-card-bottom">
                            <span class="spot-disciplines"><?= htmlspecialchars($spot['disciplines']) ?></span>
                            <span class="spot-open-status"><?= htmlspecialchars($spot['status']) ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>

            <a href="#add-spot" class="hidden-gem-card">
                <span class="gem-pin-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <line x1="12" y1="7" x2="12" y2="13"></line>
                        <line x1="9" y1="10" x2="15" y2="10"></line>
                    </svg>
                </span>
                <div>
                    <strong>Know a hidden gem?</strong>
                    <p>Put your local spot on the map. →</p>
                </div>
            </a>
        </div>
    </aside>

    <section class="spotfinder-map-area" aria-label="Skate spots map preview">
        <div class="map-placeholder-media">
            <img src="/assets/images/home-community.png" alt="Default map placeholder">
        </div>

        <button type="button" class="map-search-area-btn">↻ Search this area</button>

        <div class="map-zoom-controls" aria-label="Map zoom controls">
            <button type="button" class="map-ctrl-btn" aria-label="Zoom in">+</button>
            <button type="button" class="map-ctrl-btn" aria-label="Zoom out">−</button>
            <button type="button" class="map-ctrl-btn map-locate-btn" aria-label="Center on my location">⌖</button>
        </div>

        <button type="button" class="map-pin" style="top: 23%; left: 26%;">📍 4.6</button>
        <button type="button" class="map-pin" style="top: 10%; left: 81%;">📍 4.5</button>
        <button type="button" class="map-pin active" style="top: 36%; left: 68%;">📍 4.8</button>
        <button type="button" class="map-pin" style="top: 68%; left: 34%;">📍 4.7</button>
        <button type="button" class="map-pin" style="top: 76%; left: 11%;">📍 4.4</button>

        <span class="map-user-pulse" style="top: 37%; left: 52%;" aria-hidden="true"></span>

        <div class="map-scale-bar">
            <span>Map data © OpenStreetMap</span>
            <span class="scale-line"></span>
            <span>500 m</span>
        </div>

        <article class="map-spot-preview">
            <div class="preview-media">
                <img src="/assets/images/home-community.png" alt="Bercy Skatepark">
            </div>
            <div class="preview-body">
                <div class="preview-header">
                    <h3>Bercy Skatepark</h3>
                    <button type="button" class="preview-bookmark-btn" aria-label="Save Bercy Skatepark">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </button>
                </div>
                <p class="preview-rating">
                    <span class="star-icon">★</span>
                    <strong>4.8</strong>
                    <span>(124 ratings) · 1.2 km away</span>
                </p>
                <p class="preview-description">
                    Ledges, rails, and room to roll. A local favorite under the Bercy metro line.
                </p>
                <p class="preview-tags">
                    <span class="status-dot">●</span> Open now · Free · Outdoor · Concrete
                </p>
                <div class="preview-actions">
                    <a href="#view-spot" class="preview-primary-btn">↗ View spot</a>
                    <button type="button" class="preview-secondary-btn">☆ Rate spot</button>
                </div>
            </div>
        </article>
    </section>
</div>

<div class="spotfinder-bottom-bar">
    <span>Built by skaters, for skaters. 1,248 spots and counting.</span>
    <div class="view-mode-switch">
        <a href="#map" class="active">🗺 Map view</a>
        <span>/</span>
        <a href="#list">List view</a>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>