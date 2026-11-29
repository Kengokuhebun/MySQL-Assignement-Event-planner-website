<?php
require 'db.php';

if (!isset($_SESSION["UserID"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["event_id"])) {
    $userID = $_SESSION["UserID"];
    $eventID = (int) $_POST["event_id"];

    $delStmt = $conn->prepare("DELETE FROM bookings WHERE UserID = ? AND EventID = ?");
    $delStmt->bind_param("ii", $userID, $eventID);
    $delStmt->execute();

    if ($delStmt->affected_rows > 0) {
        $_SESSION["message"] = "Your booking has been cancelled and the place is now free.";
    } else {
        $_SESSION["message"] = "Booking could not be found.";
    }
}

header("Location: events.php");
exit();
?>
