<?php 
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";
require_login("../login.php");



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id      = (int)($_POST["id"] ?? 0);
    $status  = $_POST["status"] ?? "";
    $user_id = $_SESSION["user_id"];

    $stmt = $db->prepare("SELECT r.passenger_id, r.status, t.driver_id
                          FROM reservations r JOIN trips t ON t.id = r.trip_id WHERE r.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();

    $is_driver    = $r && $r["driver_id"] == $user_id;
    $is_passenger = $r && $r["passenger_id"] == $user_id;
    $allowed = false;

    // the driver confirms a pending reservation
    if ($is_driver && $status == "confirmed" && $r["status"] == "pending") {
        $allowed = true;
    }
    // the driver or the passenger cancels
    if (($is_driver || $is_passenger) && $status == "cancelled" && $r["status"] != "cancelled") {
        $allowed = true;
    }

    if ($allowed) {
        $stmt = $db->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        set_flash("success", "Reservation updated.");
    } else {
        set_flash("error", "Action not allowed.");
    }
}
redirect("../reservations.php");