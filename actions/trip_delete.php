<?php
require_once '../func/funtions.php';
require_once '../config/db.php';


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
    $driver_id = $_SESSION["user_id"];



    $stmt = $db->prepare("DELETE FROM trips WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $id, $driver_id);
    $stmt->execute();
    set_flash("success", "Trip deleted.");
}

redirect("../my_trips.php");