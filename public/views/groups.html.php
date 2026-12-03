<?php require_once __DIR__ . '/layout/header.php'; ?>

<?php
$groups =$userGroups ?? [
    [
        'initials' => 'SF',
        'name' => 'Slalom foundations',
        'meta' => '12 students · Private',
        'badge' => '4 new',
        'active' => true,
    ],
    [
        'initials' => 'FF',
        'name' => 'Friday freeride',
        'meta' => '10 students · Private',
        'badge' => '2 new',
        'active' => false,
    ],
    [
        'initials' => 'PP',
        'name' => 'Park progression',
        'meta' => '6 students · Private',
        'badge' => '',
        'active' => false,
    ],
    [
        'initials' => 'NC',
        'name' => 'Night city cruise',
        'meta' => '15 students · Private',
        'badge' => '1 new',
        'active' => false,
    ],
    [
        'initials' => 'BS',
        'name' => 'Beginner balance',
        'meta' => '8 students · Private',
        'badge' => '',
        'active' => false,
    ],
];

$approvals = [
    [
        'initials' => 'MC',
        'student' => 'Maya Chen',
        'trick' => 'Cross · submitted today',
        'transition' => 'Learning → Mastered',
        'duration' => '0:18',
    ],
    [
        'initials' => 'SR',
        'student' => 'Sofia Rivera',
        'trick' => 'Nelson · submitted today',
        'transition' => 'Learning → Mastered',
        'duration' => '0:18',
    ],
];

$crewProgress = [
    ['initials' => 'MC', 'name' => 'Maya Chen', 'count' => '8 / 12 mastered', 'percent' => 67],
    ['initials' => 'LM', 'name' => 'Leo Martin', 'count' => '6 / 12 mastered', 'percent' => 50],
    ['initials' => 'SR', 'name' => 'Sofia Rivera', 'count' => '5 / 12 mastered', 'percent' => 42],
];
?>

<section class="hero-card groups-hero">
    <div class="hero-text">
        <p class="eyebrow-text">Learning from each other is the greatest fun</p>
        <h1>Your crew, in motion.</h1>
        <p class="subtitle-text">A little structure. A lot of progress. Welcome back, Alex.</p>
    </div>
    <a href="#schedule-session" class="schedule-session-btn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        <span>Schedule session</span>
    </a>
</section>

<section class="groups-stats-grid" aria-label="Crew overview statistics">
    <article class="group-stat-card">
        <div class="stat-icon-box" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
        </div>
        <div>
            <strong>3 private groups</strong>
            <span>28 students</span>
        </div>
    </article>

    <article class="group-stat-card">
        <div class="stat-icon-box" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
        </div>
        <div>
            <strong>4 sessions this week</strong>
            <span>Next up: today, 18:00</span>
        </div>
    </article>

    <article class="group-stat-card">
        <div class="stat-icon-box" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div>
            <strong>3 progress approvals</strong>
            <span>Ready for your review</span>
        </div>
    </article>
</section>

<div class="groups-workspace-layout">
    <aside class="groups-left-sidebar" aria-label="Your groups and schedule">
        <div class="groups-sidebar-header">
            <h2>Your groups</h2>
            <button type="button" class="add-group-icon-btn" aria-label="Add group">+</button>
        </div>

        <div class="your-groups-list">
            <?php foreach ($groups as$group): ?>
                <article class="group-selector-card <?= $group['active'] ? 'active' : '' ?>">
                    <div class="group-selector-top">
                        <span class="group-initials-box"><?= htmlspecialchars($group['initials']) ?></span>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <h3><?= htmlspecialchars($group['name']) ?></h3>
                    <div class="group-selector-bottom">
                        <span><?= htmlspecialchars($group['meta']) ?></span>
                        <?php if ($group['badge'] !== ''): ?>
                            <strong class="group-new-badge"><?= htmlspecialchars($group['badge']) ?></strong>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <button type="button" class="create-group-btn">+ Create private group</button>

        <section class="upcoming-week-block" aria-label="Coming up this week">
            <h3>COMING UP THIS WEEK</h3>

            <div class="upcoming-event-item">
                <span class="event-day">WED 04</span>
                <strong>City flow session</strong>
                <span class="event-meta">18:30 · Friday freeride</span>
            </div>

            <div class="upcoming-event-item">
                <span class="event-day">SAT 07</span>
                <strong>First grinds</strong>
                <span class="event-meta">10:00 · Park progression</span>
            </div>

            <a href="#full-schedule" class="pink-inline-link">View full schedule →</a>
        </section>
    </aside>

    <section class="group-chat-panel" aria-label="Active group workspace">
        <header class="chat-panel-header">
            <div>
                <h2>Slalom foundations</h2>
                <p class="chat-group-meta">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <span>Private group · 12 students · 8 online</span>
                </p>
            </div>
            <button type="button" class="invite-member-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                <span>Invite</span>
            </button>
        </header>

        <nav class="group-tabs-nav" aria-label="Group sections">
            <a href="#chat" class="group-tab active">
                <span>Chat</span>
                <span class="tab-badge">4</span>
            </a>
            <a href="#students" class="group-tab">Students</a>
            <a href="#sessions" class="group-tab">Sessions</a>
            <a href="#files" class="group-tab">Shared files</a>
        </nav>

        <div class="pinned-banner">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
            </svg>
            <span>Pinned: Bring your cones &amp; protective gear to every session.</span>
        </div>

        <article class="next-session-card">
            <div class="next-session-top">
                <span class="next-session-label">NEXT SESSION / TODAY</span>
                <button type="button" class="dots-menu-btn" aria-label="Session options">•••</button>
            </div>

            <div class="next-session-main">
                <div class="session-date-badge">
                    <span class="session-month">NOV</span>
                    <strong class="session-day">03</strong>
                </div>
                <div>
                    <h3>Find your flow: cross &amp; Nelson</h3>
                    <p>18:00–19:30 · Place de la Bastille</p>
                </div>
            </div>

            <div class="next-session-footer">
                <span>9 going · 2 maybe · 1 awaiting reply</span>
                <a href="#manage-session" class="manage-session-link">✎ Manage session</a>
            </div>
        </article>

        <div class="chat-date-separator">TODAY, NOVEMBER 3</div>

        <div class="chat-messages-feed">
            <article class="chat-message-row">
                <span class="chat-avatar">AK</span>
                <div class="chat-message-body">
                    <div class="chat-message-meta">
                        <strong>Alex Kim</strong>
                        <span class="instructor-tag">INSTRUCTOR</span>
                        <time>10:24</time>
                    </div>
                    <p>Crew! Tonight we're linking the cross into a Nelson. Come warmed up — we'll start with a few balance drills. 🛼</p>
                </div>
            </article>

            <article class="chat-message-row">
                <span class="chat-avatar">MC</span>
                <div class="chat-message-body">
                    <div class="chat-message-meta">
                        <strong>Maya Chen</strong>
                        <time>10:31</time>
                    </div>
                    <p>Can't wait! Just uploaded my cross video for review. Finally got a clean run through all 10 cones 🙌</p>
                </div>
            </article>

            <article class="chat-message-row">
                <span class="chat-avatar">LM</span>
                <div class="chat-message-body">
                    <div class="chat-message-meta">
                        <strong>Leo Martin</strong>
                        <time>10:34</time>
                    </div>
                    <p>Nice one Maya! I'll bring the extra cones tonight.</p>
                </div>
            </article>
        </div>

        <p class="typing-indicator">••• Sofia is typing</p>

        <form class="chat-composer" action="#send" method="post">
            <button type="button" class="composer-icon-btn" aria-label="Attach file">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
                </svg>
            </button>
            <input type="text" class="composer-input" placeholder="Message Slalom foundations..." aria-label="Message Slalom foundations">
            <button type="button" class="composer-icon-btn" aria-label="Insert emoji">☺</button>
            <button type="submit" class="composer-send-btn" aria-label="Send message">↑</button>
        </form>

        <p class="chat-privacy-note">Only members of this private group can see these messages.</p>
    </section>

    <aside class="groups-right-sidebar" aria-label="Progress approvals and crew progression">
        <div class="right-section-header">
            <h2>Progress approvals</h2>
            <span>3 pending</span>
        </div>
        <p class="right-section-desc">
            A new milestone deserves a second pair of eyes. Review their clips and make it official.
        </p>

        <div class="approvals-stack">
            <?php foreach ($approvals as$approval): ?>
                <article class="approval-card">
                    <div class="approval-card-header">
                        <div class="approval-student-info">
                            <span class="mini-avatar"><?= htmlspecialchars($approval['initials']) ?></span>
                            <div>
                                <strong><?= htmlspecialchars($approval['student']) ?></strong>
                                <span><?= htmlspecialchars($approval['trick']) ?></span>
                            </div>
                        </div>
                        <button type="button" class="dots-menu-btn" aria-label="Submission options">•••</button>
                    </div>

                    <div class="approval-video-row">
                        <button type="button" class="video-thumb-btn" aria-label="Play submitted video">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="4" width="20" height="16" rx="3"></rect>
                                <polygon points="10 9 15 12 10 15 10 9" fill="currentColor"></polygon>
                            </svg>
                        </button>
                        <div class="approval-video-meta">
                            <span><?= htmlspecialchars($approval['transition']) ?></span>
                            <a href="#watch-video">Watch video · <?= htmlspecialchars($approval['duration']) ?> ↗</a>
                        </div>
                    </div>

                    <div class="approval-actions">
                        <button type="button" class="approve-btn">✓ Approve</button>
                        <button type="button" class="feedback-btn">Give feedback</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <a href="#all-submissions" class="pink-inline-link">View all 3 submissions →</a>

        <section class="crew-progression-block" aria-label="Crew progression">
            <div class="right-section-header">
                <h2>Crew progression</h2>
                <span>12 students</span>
            </div>

            <div class="crew-bars-list">
                <?php foreach ($crewProgress as$member): ?>
                    <div class="crew-member-row">
                        <span class="mini-avatar"><?= htmlspecialchars($member['initials']) ?></span>
                        <div class="crew-member-progress">
                            <div class="crew-member-labels">
                                <span><?= htmlspecialchars($member['name']) ?></span>
                                <span><?= htmlspecialchars($member['count']) ?></span>
                            </div>
                            <div class="crew-progress-track">
                                <div class="crew-progress-fill" style="width: <?= (int) $member['percent'] ?>%;"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <a href="#student-progress" class="pink-inline-link">Open student progress →</a>
        </section>
    </aside>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>