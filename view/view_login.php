<?php
/**
 * @var string $web_root
 * @var string $email
 * @var string $password
 * @var array<string, list<string>> $errors
 */
require_once "framework/Configuration.php";
require_once "utils/AppTime.php";
$app_now = AppTime::get_current_datetime();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log In — mCare</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <div class="d-flex flex-wrap align-items-center gap-2 px-3 py-2 mb-2 rounded bg-secondary-subtle"
             style="min-height:3rem;box-sizing:border-box;"
             role="status"
             aria-label="App time">
            <span class="me-2"><strong>App time:</strong> <?= e($app_now) ?></span>
            <form action="time/add" method="post" class="d-inline-flex mb-0">
                <input type="hidden" name="amount" value="1">
                <input type="hidden" name="unit" value="hour">
                <button type="submit" class="btn btn-sm btn-outline-primary">+1 hour</button>
            </form>
            <form action="time/add" method="post" class="d-inline-flex mb-0">
                <input type="hidden" name="amount" value="1">
                <input type="hidden" name="unit" value="day">
                <button type="submit" class="btn btn-sm btn-outline-primary">+1 day</button>
            </form>
            <form action="time/add" method="post" class="d-inline-flex mb-0">
                <input type="hidden" name="amount" value="1">
                <input type="hidden" name="unit" value="week">
                <button type="submit" class="btn btn-sm btn-outline-primary">+1 week</button>
            </form>
            <form action="time/reset" method="post" class="d-inline-flex mb-0">
                <button type="submit" name="reset" value="1" class="btn btn-sm btn-outline-secondary">Reset time</button>
            </form>
            <?php if (Configuration::is_dev()): ?>
                <form action="setup/install" method="post" class="d-inline-flex mb-0">
                    <button type="submit" name="install" value="1" class="btn btn-sm btn-outline-danger">Reset database and time</button>
                </form>
            <?php endif; ?>
        </div>

        <h1 class="mb-4">Log In</h1>
        <nav class="mb-4">
            <a href="main/index" class="btn btn-secondary">Home</a>
        </nav>
        <?php if (($errors["_form"] ?? []) !== []): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors["_form"] as $msg): ?>
                        <li><?= e($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="main/login" method="post" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email"
                       class="form-control<?= ($errors["email"] ?? []) !== [] ? " is-invalid"
                           : ($errors !== [] && $email !== "" ? " is-valid" : "") ?>"
                       value="<?= e($email) ?>">
                <?php foreach ($errors["email"] ?? [] as $msg): ?>
                    <div class="invalid-feedback d-block"><?= e($msg) ?></div>
                <?php endforeach; ?>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password"
                       class="form-control<?= ($errors["password"] ?? []) !== [] ? " is-invalid"
                           : ($errors !== [] && $password !== "" ? " is-valid" : "") ?>"
                       value="<?= e($password) ?>">
                <?php foreach ($errors["password"] ?? [] as $msg): ?>
                    <div class="invalid-feedback d-block"><?= e($msg) ?></div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-primary">Log In</button>
        </form>

        <?php if (Configuration::is_dev()): ?>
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
