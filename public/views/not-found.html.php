<?php require_once __DIR__ . '/layout/header.php'; ?>

<section class="hero-card">
    <div class="hero-text">
        <p class="eyebrow-text">HTTP 404 · PAGE NOT FOUND</p>
        <h1>Off the rail!</h1>
        <p class="subtitle-text">The page or trick you are looking for doesn't exist or was moved.</p>
    </div>
    <div class="hero-graphic" aria-hidden="true">
        <img src="/assets/images/home-skate.png" alt="">
    </div>
</section>

<section class="full-width-section">
    <article class="info-card">
        <h2>Where do you want to roll next?</h2>
        <hr class="accent-divider">
        <p style="text-align: center; margin-bottom: 20px;">
            Check the URL address for typos or jump back to one of the main sections below.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="/" class="progress-btn">Back to Homepage</a>
            <a href="/tricks" class="add-spot-btn">Browse Tricks</a>
            <a href="/spotfinder" class="add-spot-btn">Open SpotFinder</a>
        </div>
    </article>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>