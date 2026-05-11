<?php
session_start();
include_once __DIR__ . '/../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function renderSidebar($activePage = 'dashboard') {
    $links = [
        'index.php' => 'Dashboard',
        'messages.php' => 'Messages',
        'events.php' => 'Events',
        'gallery.php' => 'Gallery',
        'schedules.php' => 'Schedules',
        'prayer-requests.php' => 'Prayer Requests',
        'subscribers.php' => 'Subscribers',
        'branches.php' => 'Branches',
        'settings.php' => 'Settings',
    ];

    echo '<div class="sidebar">';
    echo '<div class="sidebar-brand">';
    echo '<h2>' . escape(SITE_NAME) . '</h2>';
    echo '<p>Admin Panel</p>';
    echo '</div>';

    foreach ($links as $file => $label) {
        $active = $file === $activePage ? ' active' : '';
        echo '<a href="' . escape($file) . '" class="sidebar-link' . $active . '">' . escape($label) . '</a>';
    }

    echo '<a href="logout.php" class="sidebar-link logout-link">Logout</a>';
    echo '</div>';
}
