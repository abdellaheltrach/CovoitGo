




<?php require_once "./components/header.php" ?>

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
<?php require_once "./components/footer.php"?>
