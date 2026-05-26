<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $event_date = $_POST['event_date'];
        $event_time = $_POST['event_time'];
        $location = trim($_POST['location']);

        if (empty($title) || empty($description) || empty($event_date) || empty($event_time) || empty($location)) {
            header("Location: dashboard.php?error=All fields are required");
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, location, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $event_date, $event_time, $location, $user_id])) {
            header("Location: dashboard.php?success=Event created successfully");
        } else {
            header("Location: dashboard.php?error=Failed to create event");
        }
        exit;
    } 
    elseif ($action === 'update') {
        $id = $_POST['id'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $event_date = $_POST['event_date'];
        $event_time = $_POST['event_time'];
        $location = trim($_POST['location']);

        // Verify ownership
        $stmt = $pdo->prepare("SELECT id FROM events WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        if ($stmt->rowCount() === 0) {
            header("Location: dashboard.php?error=Unauthorized or Event not found");
            exit;
        }

        $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, location = ? WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$title, $description, $event_date, $event_time, $location, $id, $user_id])) {
            header("Location: dashboard.php?success=Event updated successfully");
        } else {
            header("Location: dashboard.php?error=Failed to update event");
        }
        exit;
    }
    elseif ($action === 'delete') {
        $id = $_POST['id'];

        // Verify ownership and delete
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$id, $user_id])) {
            header("Location: dashboard.php?success=Event deleted successfully");
        } else {
            header("Location: dashboard.php?error=Failed to delete event");
        }
        exit;
    }
}

header("Location: dashboard.php");
exit;
