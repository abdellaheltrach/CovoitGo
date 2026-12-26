<?php
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";
require_login("../login.php");



if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("../my_trips.php");
}


$id        = (int)($_POST["id"] ?? 0);   // 0 = new trip, otherwise we edit
$city_from = trim($_POST["city_from"] ?? "");
$city_to   = trim($_POST["city_to"] ?? "");
$trip_date = $_POST["trip_date"] ?? "";
$trip_time = $_POST["trip_time"] ?? "";
$price     = $_POST["price"] ?? "";
$seats     = $_POST["seats"] ?? "";
$driver_id = $_SESSION["user_id"];
$back      = "../trip_form.php" . ($id > 0 ? "?id=" . $id : "");



if ($city_from == "" || $city_to == "" || $trip_date == "" || $trip_time == "" || $price == "" || $seats == "") {
    set_flash("error", "Please fill in all the fields.");
} elseif (strlen($city_from) > 30 || strlen($city_to) > 30) {
    set_flash("error", "City names must have at most 30 characters.");
} elseif (strtolower($city_from) == strtolower($city_to)) {
    set_flash("error", "Departure and arrival must be different.");
} elseif (!is_numeric($price) || $price <= 0) {
    set_flash("error", "The price must be greater than 0.");
} elseif (!ctype_digit((string)$seats) || $seats < 1 || $seats > 8) {
    set_flash("error", "Seats must be a number between 1 and 8.");
} elseif ($trip_date < date("Y-m-d")) {
    set_flash("error", "The date cannot be in the past.");
} elseif ($id == 0) {
    $stmt = $db->prepare("INSERT INTO trips (driver_id, city_from, city_to, trip_date, trip_time, price, seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssdi", $driver_id, $city_from, $city_to, $trip_date, $trip_time, $price, $seats);
    $stmt->execute();
    set_flash("success", "Trip published!");
    redirect("../my_trips.php");
} else {
    // the new number of seats cannot be lower than the seats already booked
    $stmt = $db->prepare("SELECT COALESCE(SUM(seats_booked), 0) AS booked FROM reservations WHERE trip_id = ? AND status <> 'cancelled'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $booked = $stmt->get_result()->fetch_assoc()["booked"];

    if ($seats < $booked) {
        set_flash("error", "There are already " . $booked . " seats booked on this trip.");
    } else {
        $stmt = $db->prepare("UPDATE trips SET city_from = ?, city_to = ?, trip_date = ?, trip_time = ?, price = ?, seats = ? WHERE id = ? AND driver_id = ?");
        $stmt->bind_param("ssssdiii", $city_from, $city_to, $trip_date, $trip_time, $price, $seats, $id, $driver_id);
        $stmt->execute();
        set_flash("success", "Trip updated.");
        redirect("../my_trips.php");
    }
}
redirect($back);