<?php
/**
 * @var string $web_root
 * @var string $seed_status
 * @var string $seed_path
 * @var string $app_time_base
 * @var bool $photos_ok
 * @var string|null $photos_error
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup</title>
    <base href="<?= $web_root ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <h1>Setup</h1>
        <p>The database was imported and simulated time was reset.</p>
        <ul>
            <li class="text-success">The database schema was created.</li>
            <?php if ($seed_status === "imported"): ?>
                <li class="text-success">Seed data was imported.</li>
            <?php elseif ($seed_status === "empty"): ?>
                <li class="text-muted">Seed file is empty (no data yet).</li>
            <?php else: ?>
                <li class="text-muted">Seed file was not found (<code><?= e($seed_path) ?></code>).</li>
            <?php endif; ?>
            <li class="text-success">Simulated time was reset to <code><?= e($app_time_base) ?></code>.</li>
            <?php if ($photos_ok): ?>
                <li class="text-success">Seed photos synced to <code>uploads/patients/</code> and
                    <code>uploads/employees/</code>.</li>
            <?php else: ?>
                <li class="text-warning">
                    Photo sync skipped: <?= e((string) $photos_error) ?>
                    The web server user cannot write to <code>uploads/</code>.
                    Fix the folder permissions, then reopen <code>setup/install</code>.
                    On Unix, for example:
                    <pre class="bg-light border p-2 mt-2 mb-0"><code>chmod -R a+rwX uploads</code></pre>
                    <span class="text-muted small d-block mt-1">On the school Windows kit, give the web server write access to the <code>uploads</code> folder in XAMPP.
                        Or copy <code>database/seed_images/patients/</code> and
                        <code>database/seed_images/employees/</code> into
                        <code>uploads/patients/</code> and <code>uploads/employees/</code>.</span>
                </li>
            <?php endif; ?>
        </ul>
        <p><a class="btn btn-primary" href="<?= e($web_root) ?>">Back to index</a></p>
    </div>
</body>
</html>
