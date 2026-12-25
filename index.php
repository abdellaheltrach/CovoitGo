<?php
require_once("./func/funtions.php");
require_once("config/db.php");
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a trip - CovoitGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer components {
            .field { @apply w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200; }
            .lbl { @apply mb-1.5 block text-sm font-semibold text-slate-700; }
            .btn { @apply inline-block rounded-lg bg-indigo-600 px-4 py-2.5 text-center font-semibold text-white shadow transition hover:bg-indigo-700; }
            .btn-light { @apply inline-block rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100; }
            .card { @apply rounded-2xl bg-white p-6 shadow-lg ring-1 ring-slate-100; }
            .nav-link { @apply text-sm font-medium text-slate-700 hover:text-indigo-600; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<header class="bg-white shadow-sm">
    <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-3">
        <a href="/index.php" class="text-xl font-bold text-indigo-600">CovoitGo</a>
        <button id="menu-btn" type="button" aria-controls="menu" class="btn-light md:hidden">Menu</button>
        <div id="menu" class="hidden w-full md:block md:w-auto">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">
                <a href="index.php" class="nav-link">Trips</a>

                    <a href="trip_form.php" class="nav-link">Publish a trip</a>
                    <a href="my_trips.php" class="nav-link">My trips</a>
                    <a href="reservations.php" class="nav-link">Reservations</a>
                    <span class="text-sm text-slate-500">Hi, Abdellah</span>
                    <form method="post" action="#">
                        <button type="submit" class="btn-light">Log out</button>
                    </form>

            </div>
        </div>
    </nav>
</header>
<main class="mx-auto max-w-5xl px-4 py-8">

<section class="mb-8 rounded-2xl bg-gradient-to-r from-indigo-600 to-sky-500 p-8 text-center text-white shadow-lg">
    <h1 class="text-3xl <?php
require_once("./func/funtions.php");

$from = $_GET["from"]??"";
$to = $_GET["to"]??"";

?>
font-bold">Find your next ride</h1>
    <p class="mt-2 text-indigo-100">Search a trip by departure and arrival city.</p>
</section>

<form method="get" action="index.php" class="card mb-8 grid gap-4 sm:grid-cols-3 sm:items-end">
    <div>
        <label for="from" class="lbl">From</label>
        <input id="from" name="from" type="text" placeholder="Casablanca" class="field" value="">
    </div>
    <div>
        <label for="to" class="lbl">To</label>
        <input id="to" name="to" type="text" placeholder="Marrakech" class="field" value="">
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
                <p class="text-lg font-bold text-indigo-600"><?= html($value["price"]) . "DH" ?></p>
            </div>
        <p class="mt-1 text-sm text-slate-500"><?=  html($value['trip_date']) ." at ". html($value['trip_time']) ?></p>
        <p class="mt-3 text-sm"><?="Driver: " . html($value["driver_name"])   ?> &middot; <?= html($value["seats_left"]) . " seat(s) left" ?> </p>
        </a>


    <?php } ?>
    

</div>
<?php if(!$trips): ?>
        <p class="text-center text-slate-500">No trip found.</p>
<?php endif; ?>
</main>
<footer class="border-t bg-white py-6 text-center text-sm text-slate-400">
    CovoitGo &middot; Carpooling made simple
</footer>
<script src="assets/app.js"></script>
</body>
</html>
