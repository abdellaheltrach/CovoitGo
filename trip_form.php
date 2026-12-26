<?php


require_once __DIR__ . "/func/functions.php";
require_once __DIR__ . "/config/db.php";
require_login();

//read id from url if none add new trip
$id = (int)($_GET["id"] ?? 0);
$trip = ["city_from" => "", "city_to" => "", "trip_date" => "", "trip_time" => "", "price" => "", "seats" => ""];
if ($id > 0) {
    $driver_id = $_SESSION["user_id"];
    $stmt = $db->prepare("SELECT * FROM trips WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $id, $driver_id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();

    if (!$found) {
        set_flash("error", "Trip not found.");
        redirect("my_trips.php");
    }
    $trip = $found;
}

$page_title = $id > 0 ? "Edit a trip" : "Publish a trip";
?>
<?php require_once __DIR__ . "/components/header.php" ?>

<div class="mx-auto max-w-xl">
    <div class="card">
        <h1 class="mb-6 text-2xl font-bold"><?= html($page_title) ?></h1>
        <form method="post" action="./actions/trip_save.php" class="space-y-4">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="city_from" class="lbl">Departure city</label>
                    <input id="city_from" name="city_from" type="text" maxlength="30" class="field" value="<?= html($trip["city_from"])?>" required>
                </div>
                <div>
                    <label for="city_to" class="lbl">Arrival city</label>
                    <input id="city_to" name="city_to" type="text" maxlength="30" class="field" value="<?= html($trip["city_to"])?>" required>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="trip_date" class="lbl">Date</label>
                    <input id="trip_date" name="trip_date" type="date" min="<?= date("Y-m-d") ?>" class="field" value="<?= html($trip["trip_date"])?>" required>
                </div>
                <div>
                    <label for="trip_time" class="lbl">Time</label>
                    <input id="trip_time" name="trip_time" type="time" class="field" value="<?= html(substr($trip["trip_time"], 0, 5)) ?>" required>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="lbl">Price per seat (DH)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0.01" class="field" value="<?= html($trip["price"])?>" required>
                </div>
                <div>
                    <label for="seats" class="lbl">Available seats</label>
                    <input id="seats" name="seats" type="number" min="1" max="8" class="field" value="<?= html($trip["seats"])?>" required>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn flex-1">Save the trip</button>
                <a href="my_trips.php" class="btn-light flex items-center">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . "/components/footer.php"?>

