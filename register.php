<?php
require_once __DIR__ . "/func/functions.php";
$page_title = "Create an account";
?>


<?php require_once __DIR__ . "/components/header.php" ?>

<div class="mx-auto max-w-md">
    <div class="card">
        <h1 class="mb-6 text-2xl font-bold">Create an account</h1>
        <form method="post" action="./actions/register.php" class="space-y-4">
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
<?php require_once __DIR__ . "/components/footer.php"?>
