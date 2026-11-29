<?php
require 'db.php';

if (!isset($_SESSION["UserID"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["event_id"])) {
    $userID = $_SESSION["UserID"];
    $eventID = (int) $_POST["event_id"];

    // 1. Check if the user has already booked this event
    $dupStmt = $conn->prepare("SELECT * FROM bookings WHERE UserID = ? AND EventID = ?");
    $dupStmt->bind_param("ii", $userID, $eventID);
    $dupStmt->execute();
    if ($dupStmt->get_result()->num_rows > 0) {
        $_SESSION["message"] = "You are already signed up for this games night.";
        header("Location: events.php");
        exit();
    }

    // 2. Check if there is at least 1 place left
    $capSql = "SELECT e.Capacity, COUNT(b.UserID) AS BookedCount
               FROM events e
               LEFT JOIN bookings b ON e.EventID = b.EventID
               WHERE e.EventID = ?
               GROUP BY e.EventID, e.Capacity";
    $capStmt = $conn->prepare($capSql);
    $capStmt->bind_param("i", $eventID);
    $capStmt->execute();
    $eventRow = $capStmt->get_result()->fetch_assoc();

    if ($eventRow && ($eventRow["Capacity"] - $eventRow["BookedCount"]) > 0) {
        // Insert the booking
        $insStmt = $conn->prepare("INSERT INTO bookings (UserID, EventID) VALUES (?, ?)");
        $insStmt->bind_param("ii", $userID, $eventID);
        if ($insStmt->execute()) {
            $_SESSION["message"] = "Booking confirmed! You have signed up for the games night.";
        } else {
            $_SESSION["message"] = "Could not complete booking.";
        }
    } else {
        $_SESSION["message"] = "Sorry, this games night is now full.";
    }
}

header("Location: events.php");
exit();
?>
