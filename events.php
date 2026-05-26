<?php
session_start();
require_once 'db.php';

$search = $_GET['search'] ?? '';

if (!empty($search)) {
    // Search by title or location
    $stmt = $pdo->prepare("SELECT events.*, users.name as creator_name FROM events JOIN users ON events.user_id = users.id WHERE title LIKE ? OR location LIKE ? ORDER BY event_date ASC, event_time ASC");
    $searchTerm = "%$search%";
    $stmt->execute([$searchTerm, $searchTerm]);
} else {
    // All events
    $stmt = $pdo->query("SELECT events.*, users.name as creator_name FROM events JOIN users ON events.user_id = users.id ORDER BY event_date ASC, event_time ASC");
}
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Events - ERS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                ERS
            </a>
            <div class="nav-links">
                <a href="events.php" class="nav-link" style="color: var(--primary);">Browse Events</a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <a href="auth.php?logout=1" class="btn btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="auth.php" class="btn btn-secondary">Login</a>
                    <a href="auth.php?action=register" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <div class="page-header">
            <div>
                <h1 class="page-title">Explore Events</h1>
                <p style="color: var(--text-muted);">Find exciting events created by our community.</p>
            </div>
        </div>

        <div class="search-container">
            <form action="events.php" method="GET" style="display: flex; gap: 1rem; width: 100%;">
                <input type="text" name="search" class="search-input" placeholder="Search by title or location..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if(!empty($search)): ?>
                    <a href="events.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (count($events) > 0): ?>
            <div class="grid">
                <?php foreach ($events as $event): ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?= htmlspecialchars($event['title']) ?></h3>
                            <div class="card-meta">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <?= htmlspecialchars($event['event_date']) ?> at <?= htmlspecialchars($event['event_time']) ?>
                            </div>
                            <div class="card-meta" style="margin-top: 4px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                <?= htmlspecialchars($event['location']) ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
                        </div>
                        <div class="card-footer">
                            <div style="font-size: 0.875rem; color: var(--text-muted);">
                                Organized by <strong><?= htmlspecialchars($event['creator_name']) ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 4rem; background: var(--surface); border-radius: 1rem; box-shadow: var(--shadow-sm);">
                <h3 style="margin-bottom: 1rem; color: var(--text-main);">No Events Found</h3>
                <p style="color: var(--text-muted);">We couldn't find any events matching your criteria.</p>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Event Registration System. Group Project for CSE 471.</p>
    </footer>
</body>
</html>
