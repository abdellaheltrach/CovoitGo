<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account - CovoitGo</title>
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

<div class="mx-auto max-w-md">
    <div class="card">
        <h1 class="mb-6 text-2xl font-bold">Create an account</h1>
        <form method="post" action="#" class="space-y-4">
            <div>
                <label for="name" class="lbl">Full name</label>
                <input id="name" name="name" type="text" class="field" required>
            </div>
            <div>
                <label for="email" class="lbl">Email</label>
                <input id="email" name="email" type="email" class="field" required>
            </div>
            <div>
                <label for="phone" class="lbl">Phone</label>
                <input id="phone" name="phone" type="tel" placeholder="0612345678" class="field" required>
            </div>
            <div>
                <label for="password" class="lbl">Password</label>
                <input id="password" name="password" type="password" minlength="6" class="field" required>
            </div>
            <button type="submit" class="btn w-full">Sign up</button>
        </form>
        <p class="mt-4 text-center text-sm text-slate-500">Already registered? <a href="login.php" class="font-semibold text-indigo-600">Log in</a></p>
    </div>
</div>

</main>
<footer class="border-t bg-white py-6 text-center text-sm text-slate-400">
    CovoitGo &middot; Carpooling made simple
</footer>
<script src="assets/app.js"></script>
</body>
</html>
