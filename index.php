<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                    <a href="auth.php?logout=1" class="btn btn-secondary">Logout (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a>
                <?php else: ?>
                    <a href="auth.php" class="btn btn-secondary">Login</a>
                    <a href="auth.php?action=register" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero">
            <h1>Discover & Organize Amazing Events</h1>
            <p>The ultimate platform to create your own events or find new experiences happening around you. Fast, secure, and beautiful.</p>
            <div class="hero-buttons">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                <?php else: ?>
                    <a href="auth.php?action=register" class="btn btn-primary">Get Started Now</a>
                <?php endif; ?>
                <a href="events.php" class="btn btn-secondary">Explore Events</a>
            </div>
        </section>
        
        <section class="features" style="margin-top: 4rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="card">
                <div class="card-body">
                    <h3 style="margin-bottom: 1rem; color: var(--primary);">Create Events</h3>
                    <p style="color: var(--text-muted);">Easily set up your events with details like date, time, and location. Keep track of all your upcoming activities in one place.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 style="margin-bottom: 1rem; color: var(--primary);">Secure Platform</h3>
                    <p style="color: var(--text-muted);">Your data is safe with us. We use modern security standards, password hashing, and prepared statements to protect your information.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h3 style="margin-bottom: 1rem; color: var(--primary);">Discover</h3>
                    <p style="color: var(--text-muted);">Browse through public events created by other users. Filter and search to find exactly what you are looking for.</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Event Registration System. Group Project for CSE 471.</p>
    </footer>
</body>
</html>
