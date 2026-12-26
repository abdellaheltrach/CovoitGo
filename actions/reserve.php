<?php
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";

require_login("../login.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("../index.php");
}

$trip_id = (int)($_POST["trip_id"] ?? 0);
$seats   = (int)($_POST["seats"] ?? 0);
$user_id = $_SESSION["user_id"];

// the trip + the seats already booked
$stmt = $db->prepare("SELECT t.driver_id, t.seats, t.trip_date,
        COALESCE(SUM(CASE WHEN r.status <> 'cancelled' THEN r.seats_booked END), 0) AS booked
        FROM trips t LEFT JOIN reservations r ON r.trip_id = t.id
        WHERE t.id = ? GROUP BY t.id");
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();

if (!$trip) {
    set_flash("error", "Trip not found.");
    redirect("../index.php");
}

if ($trip["driver_id"] == $user_id) {
    set_flash("error", "You cannot book your own trip.");
} elseif ($trip["trip_date"] < date("Y-m-d")) {
    set_flash("error", "This trip is already finished.");
} elseif ($seats < 1) {
    set_flash("error", "Choose at least one seat.");
} elseif ($seats > $trip["seats"] - $trip["booked"]) {
    set_flash("error", "Not enough seats available.");
} else {
    $stmt = $db->prepare("INSERT INTO reservations (trip_id, passenger_id, seats_booked) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $trip_id, $user_id, $seats);
    $stmt->execute();
    set_flash("success", "Reservation sent! The driver must confirm it.");
    redirect("../reservations.php");
}
redirect("../trip.php?id=" . $trip_id);