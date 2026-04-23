<?php
include 'db.php';

/* DELETE ALL BOOKINGS */
$conn->query("DELETE FROM bookings");

/* RESET ALL SLOTS */
$conn->query("UPDATE slots SET status='available'");

/* OPTIONAL: CLEAR WAITING LIST */
$conn->query("DELETE FROM waiting_list");

header("Location: admin_dashboard.php");
exit();
?>