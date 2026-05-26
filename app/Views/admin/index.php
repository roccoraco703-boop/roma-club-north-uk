<div class="mb-3"><a class="btn btn-outline-primary" href="/admin/users">Utenti</a> <a class="btn btn-outline-primary" href="/admin/settings">Settings</a></div><h1 class="h2 mb-4">Pannello amministratore</h1>
<div class="admin-metrics mb-4">
    <div><strong><?= (int) $stats['users'] ?></strong><span>Utenti</span></div>
    <div><strong><?= (int) $stats['topics'] ?></strong><span>Topic</span></div>
    <div><strong><?= (int) $stats['posts'] ?></strong><span>Post</span></div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <h2 class="h5">Categorie</h2>
        <div class="forum-list">
            <?php foreach ($categories as $category): ?>
                <div class="forum-row">
                    <div>
                        <strong><?= e($category['title']) ?></strong>
                        <p class="text-muted mb-0"><?= e($category['description']) ?></p>
                    </div>
                    <span class="text-muted">Ordine <?= (int) $category['position'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-lg-5">
        <form method="post" action="/admin/category" class="form-panel">
            <h2 class="h5 mb-3">Nuova categoria</h2>
            <div class="mb-3">
                <label class="form-label" for="title">Titolo</label>
                <input class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="description">Descrizione</label>
                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label" for="position">Ordine</label>
                <input class="form-control" id="position" name="position" type="number" value="10">
            </div>
            <button class="btn btn-primary">Salva categoria</button>
        </form>
    </div>
</div>
