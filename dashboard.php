<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

// Fetch User's Events
$stmt = $pdo->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY event_date DESC, event_time DESC");
$stmt->execute([$user_id]);
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ERS</title>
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
                <a href="events.php" class="nav-link">Browse Events</a>
                <a href="dashboard.php" class="nav-link" style="color: var(--primary);">Dashboard</a>
                <a href="auth.php?logout=1" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="page-header">
            <div>
                <h1 class="page-title">My Dashboard</h1>
                <p style="color: var(--text-muted);">Manage your events here.</p>
            </div>
            <button class="btn btn-primary" data-modal-target="#addEventModal">+ Create Event</button>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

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
                            <button class="btn btn-secondary btn-edit" data-modal-target="#editEventModal" data-event='<?= htmlspecialchars(json_encode($event), ENT_QUOTES, 'UTF-8') ?>'>Edit</button>
                            <form action="event_action.php" method="POST" class="delete-form" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $event['id'] ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 4rem; background: var(--surface); border-radius: 1rem; box-shadow: var(--shadow-sm);">
                <h3 style="margin-bottom: 1rem; color: var(--text-main);">No Events Yet</h3>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">You haven't created any events. Start by creating one now!</p>
                <button class="btn btn-primary" data-modal-target="#addEventModal">Create First Event</button>
            </div>
        <?php endif; ?>
    </main>

    <!-- Add Event Modal -->
    <div class="modal-overlay" id="addEventModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Create New Event</h3>
                <button class="modal-close" data-close-button>&times;</button>
            </div>
            <div class="modal-body">
                <form action="event_action.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="form-group">
                        <label class="form-label" for="title">Event Title</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" required></textarea>
                    </div>
                    <div style="display: flex; gap: 1rem;">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="date">Date</label>
                            <input type="date" id="date" name="event_date" class="form-control" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="time">Time</label>
                            <input type="time" id="time" name="event_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="location">Location</label>
                        <input type="text" id="location" name="location" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Event</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Event Modal -->
    <div class="modal-overlay" id="editEventModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Event</h3>
                <button class="modal-close" data-close-button>&times;</button>
            </div>
            <div class="modal-body">
                <form action="event_action.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_event_id">
                    <div class="form-group">
                        <label class="form-label" for="edit_title">Event Title</label>
                        <input type="text" id="edit_title" name="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_description">Description</label>
                        <textarea id="edit_description" name="description" class="form-control" required></textarea>
                    </div>
                    <div style="display: flex; gap: 1rem;">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="edit_date">Date</label>
                            <input type="date" id="edit_date" name="event_date" class="form-control" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label" for="edit_time">Time</label>
                            <input type="time" id="edit_time" name="event_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_location">Location</label>
                        <input type="text" id="edit_location" name="location" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Update Event</button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
