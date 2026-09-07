<?php
// public/index.php
// Redirect to the main rental form entry point.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

header('Location: /form.php', true, 302);
exit;