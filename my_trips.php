<?php
require_once __DIR__ . "/func/functions.php";
require_once __DIR__ . "/config/db.php";


$page_title = "My trips";
require_login();



$driver_id = $_SESSION["user_id"];
$stmt = $db->prepare("SELECT t.id, t.city_from, t.city_to, t.trip_date, t.trip_time, t.price, t.seats,
        COALESCE(SUM(CASE WHEN r.status <> 'cancelled' THEN r.seats_booked END), 0) AS booked
        FROM trips t LEFT JOIN reservations r ON r.trip_id = t.id
        WHERE t.driver_id = ?
        GROUP BY t.id
        ORDER BY t.trip_date DESC");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$trips = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = "My trips";
?>

<?php require_once __DIR__ . "/components/header.php" ?>

<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">My trips</h1>
    <a href="trip_form.php" class="btn">Publish a trip</a>
</div>

<div class="space-y-4">





    
    


    <?php foreach ($trips as $t): ?>
    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold"><?= html($t["city_from"]) ?> &rarr; <?= html($t["city_to"]) ?></p>
            <p class="text-sm text-slate-500"><?= html($t["trip_date"]) ?> at <?= html(substr($t["trip_time"], 0, 5)) ?> &middot; <?= html(number_format($t["price"], 2)) ?> DH &middot; <?= html($t["booked"]) ?>/<?= html($t["seats"]) ?> seats booked</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="trip.php?id=<?= $t["id"] ?>" class="btn-light">View</a>
            <a href="trip_form.php?id=<?= $t["id"] ?>" class="btn-light">Edit</a>
            <form method="post" action="actions/trip_delete.php" data-confirm="Delete this trip?">
                <input type="hidden" name="id" value="<?= $t["id"] ?>">
                <button type="submit" class="btn-light text-red-600">Delete</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php if (!$trips): ?>
    <p class="text-center text-slate-500">You have not published any trip yet.</p>
<?php endif; ?>

<?php require_once __DIR__ . "/components/footer.php"?>
