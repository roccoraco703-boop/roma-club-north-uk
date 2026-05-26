<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$categories = \ForumCMS\Models\Forum::categories();
if (count($categories) < 3) {
    fwrite(STDERR, "Seed categorie non riuscito\n");
    exit(1);
}

$db = \ForumCMS\Core\Database::connection();
$admin = $db->query("SELECT role FROM users WHERE username = 'admin'")->fetch();
if (!$admin || $admin['role'] !== 'admin') {
    fwrite(STDERR, "Utente admin non disponibile\n");
    exit(1);
}

echo "Smoke test OK: database, categorie e admin pronti.\n";
