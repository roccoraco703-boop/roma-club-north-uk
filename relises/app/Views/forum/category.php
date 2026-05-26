<div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-end mb-4">
    <div>
        <a class="text-decoration-none small" href="/">Forum</a>
        <h1 class="h2 mb-1"><?= e($category['title']) ?></h1>
        <p class="text-muted mb-0"><?= e($category['description']) ?></p>
    </div>
    <a class="btn btn-primary" href="/new-topic">Nuovo topic</a>
</div>

<div class="topic-list">
    <?php if (!$topics): ?>
        <div class="empty-state">Nessuna discussione presente in questa categoria.</div>
    <?php endif; ?>
    <?php foreach ($topics as $topic): ?>
        <a class="topic-row" href="/topic?id=<?= (int) $topic['id'] ?>">
            <div>
                <h2 class="h5 mb-1"><?= e($topic['title']) ?> <?= (int) $topic['locked'] === 1 ? '<span class="badge text-bg-secondary">chiuso</span>' : '' ?></h2>
                <p class="mb-0 text-muted">Aperto da <?= e($topic['username']) ?> · aggiornato <?= e(date('d/m/Y H:i', strtotime($topic['updated_at']))) ?></p>
            </div>
            <div class="forum-stats">
                <span><strong><?= (int) $topic['replies'] ?></strong> post</span>
                <span><strong><?= (int) $topic['views'] ?></strong> viste</span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
