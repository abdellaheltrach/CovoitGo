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
    <h1 class="text-3xl font-bold">Find your next ride</h1>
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

    <a href="trip.php?id=1" class="card block transition hover:shadow-xl">
        <div class="flex items-center justify-between gap-2">
            <p class="text-lg font-bold">Casablanca &rarr; Marrakech</p>
            <p class="text-lg font-bold text-indigo-600">80.00 DH</p>
        </div>
        <p class="mt-1 text-sm text-slate-500">2026-12-27 at 08:30</p>
        <p class="mt-3 text-sm">Driver: Youssef Amrani &middot; 2 seat(s) left</p>
    </a>

    <a href="trip.php?id=2" class="card block transition hover:shadow-xl">
        <div class="flex items-center justify-between gap-2">
            <p class="text-lg font-bold">Rabat &rarr; Tanger</p>
            <p class="text-lg font-bold text-indigo-600">40.00 DH</p>
        </div>
        <p class="mt-1 text-sm text-slate-500">2026-12-28 at 14:00</p>
        <p class="mt-3 text-sm">Driver: Nadia Fassi &middot; 3 seat(s) left</p>
    </a>

    <a href="trip.php?id=3" class="card block transition hover:shadow-xl">
        <div class="flex items-center justify-between gap-2">
            <p class="text-lg font-bold">Fes &rarr; Casablanca</p>
            <p class="text-lg font-bold text-indigo-600">90.00 DH</p>
        </div>
        <p class="mt-1 text-sm text-slate-500">2026-12-30 at 18:00</p>
        <p class="mt-3 text-sm">Driver: Karim Benali &middot; 1 seat(s) left</p>
    </a>

</div>

</main>
<footer class="border-t bg-white py-6 text-center text-sm text-slate-400">
    CovoitGo &middot; Carpooling made simple
</footer>
<script src="assets/app.js"></script>
</body>
</html>
