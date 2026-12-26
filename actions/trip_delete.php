<?php
require_once __DIR__ . "/../func/functions.php";
require_once __DIR__ . "/../config/db.php";
require_login("../login.php");


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $driver_id = $_SESSION["user_id"];



    $stmt = $db->prepare("DELETE FROM trips WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $id, $driver_id);
    $stmt->execute();
    set_flash("success", "Trip deleted.");
}

redirect("../my_trips.php");