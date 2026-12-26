<?php
require_once "./func/funtions.php";
require_once "./config/db.php";




require_login();

$user_id = $_SESSION["user_id"];


// my reservations (as a passenger)
$stmt = $db->prepare("SELECT r.id, r.seats_booked, r.status, t.id AS trip_id, t.city_from, t.city_to, t.trip_date, t.trip_time, u.name AS driver_name
        FROM reservations r
        JOIN trips t ON t.id = r.trip_id
        JOIN users u ON u.id = t.driver_id
        WHERE r.passenger_id = ?
        ORDER BY t.trip_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$mine = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);



$page_title = "Reservations";
?>




<?php require_once "./components/header.php" ?>

<h1 class="mb-6 text-2xl font-bold">My reservations</h1>
<div class="space-y-4">

<?php foreach ($mine as $r): ?>
    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold"><a href="trip.php?id=<?= $r["trip_id"] ?>" class="hover:text-indigo-600"><?= html($r["city_from"]) ?> &rarr; <?= html($r["city_to"]) ?></a></p>
            <p class="text-sm text-slate-500"><?= html($r["trip_date"]) ?> at <?= html(substr($r["trip_time"], 0, 5)) ?> &middot; Driver: <?= html($r["driver_name"]) ?> &middot; <?= html($r["seats_booked"]) ?> seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize <?= badgeClassesByStatus($r["status"]) ?>"><?= html($r["status"]) ?></span>
            <?php if ($r["status"] != "cancelled" && $r["trip_date"] >= date("Y-m-d")): ?>
                <form method="post" action="actions/reservation_status.php" data-confirm="Cancel  this reservation?">
                    <input type="hidden" name="id" value="<?= $r["id"] ?>">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Cancel</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php if (!$mine): ?>
    <p class="text-slate-500">You have no reservation yet.</p>
<?php endif; ?>


<h2 class="mb-6 mt-12 text-2xl font-bold">Reservations on my trips</h2>
<div class="space-y-4">

    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold">Casablanca &rarr; Marrakech</p>
            <p class="text-sm text-slate-500">2026-12-27 &middot; Salma Idrissi (0612345678) &middot; 1 seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize bg-amber-100 text-amber-800">pending</span>

                <form method="post" action="#">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn-light text-green-700">Confirm</button>
                </form>
                <form method="post" action="#" data-confirm="Refuse this reservation?">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Refuse</button>
                </form>

        </div>
    </div>

    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold">Rabat &rarr; Tanger</p>
            <p class="text-sm text-slate-500">2026-12-28 &middot; Omar Tazi (0623456789) &middot; 2 seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize bg-green-100 text-green-800">confirmed</span>

                <form method="post" action="#">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn-light text-green-700">Confirm</button>
                </form>
                <form method="post" action="#" data-confirm="Refuse this reservation?">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Refuse</button>
                </form>

        </div>
    </div>

    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold">Fes &rarr; Casablanca</p>
            <p class="text-sm text-slate-500">2026-12-30 &middot; Karim Benali (0634567890) &middot; 1 seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize bg-red-100 text-red-800">cancelled</span>

                <form method="post" action="#">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn-light text-green-700">Confirm</button>
                </form>
                <form method="post" action="#" data-confirm="Refuse this reservation?">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Refuse</button>
                </form>

        </div>
    </div>

</div>
<?php require_once "./components/footer.php"?>
