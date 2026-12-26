<?php
require_once __DIR__ . "/func/functions.php";
require_once __DIR__ . "/config/db.php";
//read the r
$from = $_GET["from"]??"";
$to = $_GET["to"]??"";
$like_from = "%". $from ."%";
$like_to = "%". $to ."%";



$stmt = $db->prepare("SELECT t.id, t.city_from, t.city_to, t.trip_date, t.trip_time, t.price, u.name AS driver_name,
        t.seats - COALESCE(SUM(CASE WHEN r.status <> 'cancelled' THEN r.seats_booked END), 0) AS seats_left
        FROM trips t
        JOIN users u ON u.id = t.driver_id
        LEFT JOIN reservations r ON r.trip_id = t.id
        WHERE t.city_from LIKE ? AND t.city_to LIKE ? AND t.trip_date >= CURDATE()
        GROUP BY t.id, u.name
        ORDER BY t.trip_date, t.trip_time");


$stmt-> bind_param("ss", $like_from, $like_to);

$stmt->execute();

$trips = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


$stmt->close();
$page_title = "Find a trip";
?>

<?php require_once __DIR__ . "/components/header.php" ?>

<section class="mb-8 rounded-2xl bg-gradient-to-r from-indigo-600 to-sky-500 p-8 text-center text-white shadow-lg">
    <h1 class="text-3xl font-bold">Find your next ride</h1>
    <p class="mt-2 text-indigo-100">Search a trip by departure and arrival city.</p>
</section>

<form method="get" action="index.php" class="card mb-8 grid gap-4 sm:grid-cols-3 sm:items-end">
    <div>
        <label for="from" class="lbl">From</label>
        <input id="from" name="from" type="text" placeholder="Casablanca" class="field" value="<?= html($from) ?>">
    </div>
    <div>
        <label for="to" class="lbl">To</label>
        <input id="to" name="to" type="text" placeholder="Marrakech" class="field" value="<?= html($to) ?>">
    </div>
    <button type="submit" class="btn">Search</button>
</form>

<div class="grid gap-4 sm:grid-cols-2">

<!--  t.trip_time, t.price, u.name AS driver_name,
        t.seats  -->
    <?php 
    foreach ($trips as $value) {?>
        <a href="trip.php?id=<?= html($value["id"])?>" class="card block transition hover:shadow-xl">
            <div class="flex items-center justify-between gap-2">
                <p class="text-lg font-bold"><?= html($value["city_from"])?> &rarr; <?=html($value["city_to"])?></p>
                <p class="text-lg font-bold text-indigo-600"><?= html(number_format((float)$value["price"], 2)) . " DH" ?></p>
            </div>
        <p class="mt-1 text-sm text-slate-500"><?= html($value['trip_date']) . " at " . html(substr($value['trip_time'], 0, 5)) ?></p>
        <p class="mt-3 text-sm"><?="Driver: " . html($value["driver_name"])   ?> &middot; <?= html($value["seats_left"]) . " seat(s) left" ?> </p>
        </a>


    <?php } ?>
    

</div>
<?php if(!$trips): ?>
        <p class="text-center text-slate-500">No trip found.</p>
<?php endif; ?>
<?php require_once __DIR__ . "/components/footer.php"?>
