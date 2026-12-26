<?php
require_once __DIR__ . "/func/functions.php";
$page_title = "Log in";
?>


<?php require_once __DIR__ . "/components/header.php" ?>


<div class="mx-auto max-w-md">
    <div class="card">
        <h1 class="mb-6 text-2xl font-bold">Welcome back</h1>
        <form method="post" action="./actions/login.php" class="space-y-4">
            <div>
                <label for="email" class="lbl">Email</label>
                <input id="email" name="email" type="email" class="field" required>
            </div>
            <div>
                <label for="password" class="lbl">Password</label>
                <input id="password" name="password" type="password" class="field" required>
            </div>
            <button type="submit" class="btn w-full">Log in</button>
        </form>
        <p class="mt-4 text-center text-sm text-slate-500">No account yet? <a href="register.php" class="font-semibold text-indigo-600">Sign up</a></p>
    </div>
</div>

<?php require_once __DIR__ . "/components/footer.php"?>
