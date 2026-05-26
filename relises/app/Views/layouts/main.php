<?php $currentUser = $_SESSION['user'] ?? null; ?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Roma Community') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/app.css" rel="stylesheet">
</head>
<body class="roma-body">
<header class="roma-topbar">
    <div class="container roma-nav">
        <a class="roma-brand" href="/">Roma Club North UK</a>

        <nav class="roma-links">
            <a href="/">Forum</a>
            <a href="/search">Ricerca</a>
            <?php if(isset($_SESSION["user"]) && in_array($_SESSION["user"]["role"]??"",["admin","moderator"])): ?>
                <a href="/moderator">MCP</a>
            <?php endif; ?>
            <?php if ($currentUser && $currentUser['role'] === 'admin'): ?>
                <a href="/admin">Admin</a>
            <?php endif; ?>
        </nav>

        <div class="roma-user">
            <?php if ($currentUser): ?>
                <a class="roma-btn roma-btn-secondary" href="/new-topic">Nuovo topic</a>
                <form method="post" action="/logout" class="m-0">
                    <button class="roma-btn roma-btn-outline">Esci</button>
                </form>
            <?php else: ?>
                <a class="roma-link" href="/login">Accedi</a>
                <a class="roma-btn" href="/register">Registrati</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="container py-4 py-lg-5">
    <?php require $view; ?>
</main>

<footer class="roma-footer">
    <div class="container roma-footer-grid">
        <div>
            <h5>Roma Club North UK</h5>
            <p class="mb-0">Modern italian community platform.</p>
        </div>
        <div>
            <h6>Navigazione</h6>
            <a href="/">Forum</a>
            <a href="/search">Ricerca</a>
        </div>
        <div>
            <h6>Versione</h6>
            <span>v1.0.0</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>