<?php
require 'db.php';

// Block visitors who are not logged in
if (!isset($_SESSION["UserID"])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION["UserID"];
$username = $_SESSION["Username"];

// Grab any status message from booking or cancelling
$message = "";
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

// 1. Get available events with remaining places > 0 (excludes full events)
$availSql = "SELECT e.EventID, e.EventName, e.EventDate, e.Location, e.Capacity,
                    (e.Capacity - COUNT(b.UserID)) AS PlacesLeft
             FROM events e
             LEFT JOIN bookings b ON e.EventID = b.EventID
             GROUP BY e.EventID, e.EventName, e.EventDate, e.Location, e.Capacity
             HAVING PlacesLeft > 0
             ORDER BY e.EventDate ASC";
$availResult = $conn->query($availSql);

// 2. Get events this logged-in user is already signed up for
$mySql = "SELECT e.EventID, e.EventName, e.EventDate, e.Location
          FROM events e
          INNER JOIN bookings b ON e.EventID = b.EventID
          WHERE b.UserID = ?
          ORDER BY e.EventDate ASC";
$myStmt = $conn->prepare($mySql);
$myStmt->bind_param("i", $userID);
$myStmt->execute();
$myResult = $myStmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Games Night - Events</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    <p><a href="logout.php">Log Out</a></p>

    <?php if ($message != ""): ?>
        <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
    <?php endif; ?>

    <h2>Available Games Nights</h2>
    <?php if ($availResult->num_rows > 0): ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
                <th>Places Left</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $availResult->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["EventName"]); ?></td>
                    <td><?php echo htmlspecialchars($row["EventDate"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Location"]); ?></td>
                    <td><?php echo $row["PlacesLeft"]; ?> / <?php echo $row["Capacity"]; ?></td>
                    <td>
                        <form method="POST" action="book.php">
                            <input type="hidden" name="event_id" value="<?php echo $row["EventID"]; ?>">
                            <button type="submit">Sign Up</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No games nights currently have available places.</p>
    <?php endif; ?>

    <h2>My Bookings</h2>
    <?php if ($myResult->num_rows > 0): ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $myResult->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["EventName"]); ?></td>
                    <td><?php echo htmlspecialchars($row["EventDate"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Location"]); ?></td>
                    <td>
                        <form method="POST" action="cancel.php">
                            <input type="hidden" name="event_id" value="<?php echo $row["EventID"]; ?>">
                            <button type="submit">Cancel</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>You are not signed up for any games nights yet.</p>
    <?php endif; ?>
</body>
</html>
