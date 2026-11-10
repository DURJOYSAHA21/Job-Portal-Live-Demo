<?php
require_once __DIR__ . '/../db.php';

// Latest announcements posted by the admin (progga module), shown on the dashboards.
function getLatestAnnouncements($limit = 3) {
    $conn = connect();
    $sql = "SELECT title, body, created_at FROM announcements ORDER BY created_at DESC, id DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $announcements = [];
    while($row = $result->fetch_assoc()) { $announcements[] = $row; }
    $stmt->close();
    $conn->close();
    return $announcements;
}
