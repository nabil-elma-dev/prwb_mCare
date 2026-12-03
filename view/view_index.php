<?php
/**
 * @var string $web_root
 * @var Employee|null $user
 */
require_once "framework/Configuration.php";
require_once "utils/AppTime.php";
$app_now = AppTime::get_current_datetime();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>mCare</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">

        <?php include "card_time.html" ?>

        <?php if ($user === null): ?>
            <h1 class="mb-4">mCare</h1>
            <nav class="mb-4">
                <a href="main/login" class="btn btn-primary">Log In</a>
            </nav>
            <p>Please log in.</p>
        <?php else: ?>
        
            <?php include "card_employee.html" ?>
           
            <h1 class="mb-3">Home</h1>
            <?php if (!$user->has_service()): ?>
                <div class="alert alert-warning mb-0">
                    You are not assigned to a service yet.
                </div>
            <?php else: ?>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <?php if ($user->has_picture()): ?>
                        <img src="employees/photo/<?= e((string) $user->get_id()) ?>/thumb"
                             alt="Staff photo" class="img-thumbnail" width="72" height="90">
                    <?php endif; ?>
                    <p class="mb-0">Hello, <?= e($user->get_first_name()) ?> <?= e($user->get_last_name()) ?>.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (Configuration::is_dev() && $user === null): ?>
            <hr class="my-4">
            <h2 class="h5 text-warning">Debug logins</h2>
            <ul class="list-unstyled mb-0">
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="physician@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline fw-bold text-primary">
                            ★ Login as physician@mcare.be — Lucie Martin (PHYSICIAN — Cardiology)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="nurse@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline fw-bold text-primary">
                            ★ Login as nurse@mcare.be — Paul Dupont (NURSE — Cardiology)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="sbernard@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as sbernard@mcare.be — Sophie Bernard (NURSE — Cardiology)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="acarlier@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as acarlier@mcare.be — Anne Carlier (NURSE — Cardiology)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="hdubois@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as hdubois@mcare.be — Hélène Dubois (PHYSICIAN — Psychiatry)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="pgilles@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as pgilles@mcare.be — Pierre Gilles (PHYSICIAN — Cardiology)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <span class="text-muted">
                        Login as inactive@mcare.be — Ines Inactive (NURSE — no service), inactive
                    </span>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="mleroy@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as mleroy@mcare.be — Marc Leroy (PHYSICIAN — Cardiology)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="lmoreau@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as lmoreau@mcare.be — Lea Moreau (NURSE — Psychiatry)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="epetit@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as epetit@mcare.be — Eric Petit (NURSE — Psychiatry)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="nsimon@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as nsimon@mcare.be — Noah Simon (NURSE — Psychiatry)
                        </button>
                    </form>
                </li>
                <li class="mb-1">
                    <form action="main/login" method="post" class="d-inline">
                        <input type="hidden" name="debug_email" value="unassigned@mcare.be">
                        <button type="submit" class="btn btn-link p-0 align-baseline">
                            Login as unassigned@mcare.be — Tom Unassigned (NURSE — no service)
                        </button>
                    </form>
                </li>
            </ul>
            <p class="text-muted small mt-2 mb-0">Seed password: Pa2027,!</p>
        <?php endif; ?>
    </div>
</body>
</html>
