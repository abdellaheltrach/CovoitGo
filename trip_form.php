<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publish a trip - CovoitGo</title>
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
        <a href="index.php" class="text-xl font-bold text-indigo-600">CovoitGo</a>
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

<div class="mx-auto max-w-xl">
    <div class="card">
        <h1 class="mb-6 text-2xl font-bold">Publish a trip</h1>
        <form method="post" action="#" class="space-y-4">
            <input type="hidden" name="id" value="">

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="city_from" class="lbl">Departure city</label>
                    <input id="city_from" name="city_from" type="text" maxlength="100" class="field" value="" required>
                </div>
                <div>
                    <label for="city_to" class="lbl">Arrival city</label>
                    <input id="city_to" name="city_to" type="text" maxlength="100" class="field" value="" required>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="trip_date" class="lbl">Date</label>
                    <input id="trip_date" name="trip_date" type="date" min="2026-12-22" class="field" value="" required>
                </div>
                <div>
                    <label for="trip_time" class="lbl">Time</label>
                    <input id="trip_time" name="trip_time" type="time" class="field" value="" required>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="lbl">Price per seat (DH)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0.01" class="field" value="" required>
                </div>
                <div>
                    <label for="seats" class="lbl">Available seats</label>
                    <input id="seats" name="seats" type="number" min="1" max="8" class="field" value="" required>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn flex-1">Save the trip</button>
                <a href="my_trips.php" class="btn-light flex items-center">Cancel</a>
            </div>
        </form>
    </div>
</div>

</main>
<footer class="border-t bg-white py-6 text-center text-sm text-slate-400">
    CovoitGo &middot; Carpooling made simple
</footer>
<script src="assets/app.js"></script>
</body>
</html>
