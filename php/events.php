<?php
require_once __DIR__ . '/db.php';

function getEvents($limit = 10, $featured_only = false) {
    global $conn;
    $query = "SELECT * FROM events WHERE 1=1";
    
    if ($featured_only) {
        $query .= " AND is_featured = 1";
    }
    
    $query .= " ORDER BY start_date DESC LIMIT ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
    
    return $events;
}

function getUpcomingEvents($limit = 5) {
    global $conn;
    $query = "SELECT * FROM events WHERE start_date >= CURRENT_DATE() ORDER BY start_date ASC LIMIT ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
    
    return $events;
}

function addEvent($title, $description, $start_date, $end_date, $location, $image_url, $is_featured = false) {
    global $conn;
    $query = "INSERT INTO events (title, description, start_date, end_date, location, image_url, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssss", $title, $description, $start_date, $end_date, $location, $image_url, $is_featured);
    
    return $stmt->execute();
}

function updateEvent($id, $title, $description, $start_date, $end_date, $location, $image_url, $is_featured) {
    global $conn;
    $query = "UPDATE events SET title = ?, description = ?, start_date = ?, end_date = ?, location = ?, image_url = ?, is_featured = ? WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssssi", $title, $description, $start_date, $end_date, $location, $image_url, $is_featured, $id);
    
    return $stmt->execute();
}

function deleteEvent($id) {
    global $conn;
    $query = "DELETE FROM events WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    return $stmt->execute();
}
