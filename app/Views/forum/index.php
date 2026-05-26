<section class="forum-header mb-4">
    <div>
        <p class="text-uppercase fw-semibold text-primary mb-1">Roma Club North UK</p>
        <h1 class="h2 mb-2">Benvenuto in Roma Club North UK</h1>
        <p class="text-muted mb-0">Categorie ordinate, topic reali, utenti registrati e gestione amministrativa.</p>
    </div>
    <a class="btn btn-primary" href="/new-topic">Apri una discussione</a>
</section>

<div class="forum-list">
    <?php foreach ($categories as $category): ?>
        <a class="forum-row" href="/category?id=<?= (int) $category['id'] ?>">
            <div>
                <h2 class="h5 mb-1"><?= e($category['title']) ?></h2>
                <p class="mb-0 text-muted"><?= e($category['description']) ?></p>
            </div>
            <div class="forum-stats">
                <span><strong><?= (int) $category['topics_count'] ?></strong> topic</span>
                <span><strong><?= (int) $category['posts_count'] ?></strong> post</span>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<?php if(isset($_SESSION['user'])): $new=\ForumCMS\Models\Forum::unreadTopics($_SESSION['user']['id']); ?>
<h3>Nuovi topic</h3><ul><?php foreach($new as $t): ?><li><a href="/t?slug=<?= htmlspecialchars(($t['slug']??'topic').'-'.$t['id']) ?>"><?= htmlspecialchars($t['title']) ?></a></li><?php endforeach; ?></ul><?php endif; ?>