<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations - CovoitGo</title>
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

<h1 class="mb-6 text-2xl font-bold">My reservations</h1>
<div class="space-y-4">

    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold"><a href="trip.php?id=1" class="hover:text-indigo-600">Casablanca &rarr; Marrakech</a></p>
            <p class="text-sm text-slate-500">2026-12-27 at 08:30 &middot; Driver: Youssef Amrani &middot; 1 seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize bg-amber-100 text-amber-800">pending</span>

                <form method="post" action="#" data-confirm="Cancel this reservation?">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Cancel</button>
                </form>

        </div>
    </div>

    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold"><a href="trip.php?id=2" class="hover:text-indigo-600">Rabat &rarr; Tanger</a></p>
            <p class="text-sm text-slate-500">2026-12-28 at 14:00 &middot; Driver: Nadia Fassi &middot; 2 seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize bg-green-100 text-green-800">confirmed</span>

                <form method="post" action="#" data-confirm="Cancel this reservation?">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Cancel</button>
                </form>

        </div>
    </div>

    <div class="card flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-lg font-bold"><a href="trip.php?id=3" class="hover:text-indigo-600">Fes &rarr; Casablanca</a></p>
            <p class="text-sm text-slate-500">2026-12-30 at 18:00 &middot; Driver: Karim Benali &middot; 1 seat(s)</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize bg-red-100 text-red-800">cancelled</span>

                <form method="post" action="#" data-confirm="Cancel this reservation?">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn-light text-red-600">Cancel</button>
                </form>

        </div>
    </div>

</div>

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

</main>
<footer class="border-t bg-white py-6 text-center text-sm text-slate-400">
    CovoitGo &middot; Carpooling made simple
</footer>
<script src="assets/app.js"></script>
</body>
</html>
