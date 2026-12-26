<?php
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";
require_login("../login.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("../reservations.php");
}

$reservation_id = (int)($_POST["reservation_id"] ?? 0);
$rating         = (int)($_POST["rating"] ?? 0);
$comment        = trim($_POST["comment"] ?? "");
$user_id        = $_SESSION["user_id"];

$stmt = $db->prepare("SELECT r.id, r.status, r.passenger_id, t.id AS trip_id, t.trip_date
                      FROM reservations r
                      JOIN trips t ON t.id = r.trip_id
                      WHERE r.id = ?");
$stmt->bind_param("i", $reservation_id);
$stmt->execute();
$reservation = $stmt->get_result()->fetch_assoc();

$trip_id = $reservation ? (int)$reservation["trip_id"] : 0;
$back    = $trip_id > 0 ? "../trip.php?id=" . $trip_id : "../reservations.php";

if (!$reservation) {
    set_flash("error", "Reservation not found.");
    redirect($back);
}

if ((int)$reservation["passenger_id"] !== (int)$user_id) {
    set_flash("error", "You cannot review this reservation.");
    redirect($back);
}

if ($reservation["status"] !== "confirmed") {
    set_flash("error", "Only confirmed reservations can be reviewed.");
    redirect($back);
}

if ($reservation["trip_date"] >= date("Y-m-d")) {
    set_flash("error", "You can only review a trip after it is finished.");
    redirect($back);
}

if ($rating < 1 || $rating > 5) {
    set_flash("error", "The rating must be between 1 and 5.");
    redirect($back);
}

if ($comment === "") {
    set_flash("error", "Please write a comment.");
    redirect($back);
}

$stmt = $db->prepare("SELECT id FROM reviews WHERE reservation_id = ?");
$stmt->bind_param("i", $reservation_id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    set_flash("error", "You already reviewed this reservation.");
    redirect($back);
}

try {
    $stmt = $db->prepare("INSERT INTO reviews (reservation_id, rating, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $reservation_id, $rating, $comment);
    $stmt->execute();
    set_flash("success", "Review added. Thank you!");
} catch (mysqli_sql_exception $e) {
    set_flash("error", "You already reviewed this reservation.");
}

redirect($back);
