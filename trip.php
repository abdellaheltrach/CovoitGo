<?php
require_once __DIR__ . "/func/functions.php";
require_once __DIR__ . "/config/db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $db->prepare("SELECT t.*, u.name AS driver_name,
        t.seats - COALESCE(SUM(CASE WHEN r.status <> 'cancelled' THEN r.seats_booked END), 0) AS seats_left
        FROM trips t
        JOIN users u ON u.id = t.driver_id
        LEFT JOIN reservations r ON r.trip_id = t.id
        WHERE t.id = ?
        GROUP BY t.id, u.name");
$stmt->bind_param("i", $id);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();

if (!$trip) {
    set_flash("error", "Trip not found.");
    redirect("index.php");
}

// reviews of this trip
$stmt = $db->prepare("SELECT v.rating, v.comment, u.name AS author
        FROM reviews v
        JOIN reservations r ON r.id = v.reservation_id
        JOIN users u ON u.id = r.passenger_id
        WHERE r.trip_id = ? ORDER BY v.id DESC");
$stmt->bind_param("i", $id);
$stmt->execute();
$reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$logged    = isset($_SESSION["user_id"]);
$user_id   = $_SESSION["user_id"] ?? 0;
$is_future = $trip["trip_date"] >= date("Y-m-d");
$can_reserve = $logged && $user_id != $trip["driver_id"] && $is_future && $trip["seats_left"] > 0;

// a passenger can review a finished trip through one of his confirmed reservations
// that has no review yet (the review is linked to the reservation)
$review_reservation_id = 0;
if ($logged && !$is_future) {
    $stmt = $db->prepare("SELECT r.id FROM reservations r
            WHERE r.trip_id = ? AND r.passenger_id = ? AND r.status = 'confirmed'
            AND NOT EXISTS (SELECT 1 FROM reviews v WHERE v.reservation_id = r.id)
            LIMIT 1");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) {
        $review_reservation_id = $row["id"];
    }
}
$can_review = $review_reservation_id > 0;

$page_title = "Trip details";
?>
<?php require_once __DIR__ . "/components/header.php" ?>

<div class="card">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-2xl font-bold"><?= html($trip["city_from"]) ?> &rarr; <?= html($trip["city_to"]) ?></h1>
        <p class="text-2xl font-bold text-indigo-600"><?= html(number_format($trip["price"], 2)) ?> DH</p>
    </div>
    <p class="mt-2 text-slate-500"><?= html($trip["trip_date"]) ?> at <?= html(substr($trip["trip_time"], 0, 5)) ?></p>
    <p class="mt-4">Driver: <strong><?= html($trip["driver_name"]) ?></strong></p>
    <p>Seats left: <strong><?= html($trip["seats_left"]) ?></strong> / <?= html($trip["seats"]) ?></p>

    <?php if ($can_reserve): ?>
        <form method="post" action="actions/reserve.php" class="mt-6 flex flex-wrap items-end gap-4 border-t pt-6">
            <input type="hidden" name="trip_id" value="<?= $trip["id"] ?>">
            <div>
                <label for="seats" class="lbl">Seats to book</label>
                <input id="seats" name="seats" type="number" min="1" max="<?= $trip["seats_left"] ?>" value="1" class="field w-32" required>
            </div>
            <button type="submit" class="btn">Book now</button>
        </form>
    <?php endif; ?>
    <?php if (!$logged): ?>
        <p class="mt-6 border-t pt-6 text-sm text-slate-500"><a href="login.php" class="font-semibold text-indigo-600">Log in</a> to book a seat.</p>
    <?php endif; ?>
</div>

<h2 class="mb-4 mt-10 text-xl font-bold">Reviews</h2>
<div class="space-y-4">
<?php foreach ($reviews as $rv): ?>
    <div class="card">
        <p class="font-semibold"><?= html($rv["author"]) ?> <span class="ml-2 text-amber-500">&#9733; <?= html($rv["rating"]) ?>/5</span></p>
        <p class="mt-1 text-slate-600"><?= html($rv["comment"]) ?></p>
    </div>
<?php endforeach; ?>
</div>
<?php if (!$reviews): ?>
    <p class="text-slate-500">No reviews yet.</p>
<?php endif; ?>

<?php if ($can_review): ?>
    <form method="post" action="actions/review_add.php" class="card mt-6 space-y-4">
        <h3 class="text-lg font-bold">Leave a review</h3>
        <input type="hidden" name="reservation_id" value="<?= $review_reservation_id ?>">
        <div>
            <label for="rating" class="lbl">Rating</label>
            <select id="rating" name="rating" class="field">
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Good</option>
                <option value="3">3 - Average</option>
                <option value="2">2 - Poor</option>
                <option value="1">1 - Bad</option>
            </select>
        </div>
        <div>
            <label for="comment" class="lbl">Comment</label>
            <textarea id="comment" name="comment" rows="3" class="field" required></textarea>
        </div>
        <button type="submit" class="btn">Send review</button>
    </form>
<?php endif; ?>

<?php require_once __DIR__ . "/components/footer.php"?>
