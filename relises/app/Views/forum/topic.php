<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
    <div>
        <a class="text-decoration-none small" href="/category?id=<?= (int) $topic['category_id'] ?>"><?= e($topic['category_title']) ?></a>
        <h1 class="h2 mb-1"><?= e($topic['title']) ?></h1><p><small>BBCode: [b][i][quote][code]</small></p>
        <p class="text-muted mb-0">Da <?= e($topic['username']) ?> · <?= e(date('d/m/Y H:i', strtotime($topic['created_at']))) ?></p>
    </div>
    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <form method="post" action="/admin/topic-lock">
            <input type="hidden" name="topic_id" value="<?= (int) $topic['id'] ?>">
            <button class="btn btn-outline-secondary"><?= (int) $topic['locked'] === 1 ? 'Riapri topic' : 'Chiudi topic' ?></button>
        </form>
    <?php endif; ?>
</div>

<div class="post-stack mb-4">
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <aside>
                <?php if(!empty($post['avatar'])): ?><img src="<?= e($post['avatar']) ?>" style="width:60px;height:60px;border-radius:50%;display:block;margin-bottom:8px"><?php endif; ?>
                <strong><a href="/profile?id=<?= (int)$post['user_id'] ?>"><?= e($post['username']) ?></a></strong>
                <span class="badge <?= $post['role'] === 'admin' ? 'text-bg-dark' : 'text-bg-light' ?>"><?= e($post['role']) ?></span>
                <small>Iscritto: <?= e(date('d/m/Y', strtotime($post['user_created']))) ?></small><br><small><?= e(date('d/m/Y H:i', strtotime($post['created_at']))) ?></small>
            </aside>
            <div class="post-body"><?= bbcode($post['body']) ?></div><div class='mt-2'><?php $can=(($_SESSION['user']['id']??0)==$post['user_id'] || in_array($_SESSION['user']['role']??'', ['admin','moderator'])); if($can): ?><a class='btn btn-sm btn-outline-primary' href='/post/edit?id=<?= (int)$post['id'] ?>'>Edit</a><form method='post' action='/post/delete' style='display:inline'><input type='hidden' name='id' value='<?= (int)$post['id'] ?>'><button class='btn btn-sm btn-outline-danger'>Delete</button></form><?php endif; ?> <button type='button' class='btn btn-sm btn-outline-secondary quote-btn' data-user='<?= e($post['username']) ?>'>Quote</button></div>
        </article>
    <?php endforeach; ?>
</div>

<?php if (!empty($_SESSION['user']) && (int) $topic['locked'] === 0): ?>
    <form method="post" action="/reply" class="composer">
        <input type="hidden" name="topic_id" value="<?= (int) $topic['id'] ?>">
        <label class="form-label fw-semibold" for="body">Rispondi</label>
        <textarea class="form-control" id="body" name="body" rows="5" required></textarea>
        <button class="btn btn-primary mt-3">Pubblica risposta</button>
    </form>
<?php elseif ((int) $topic['locked'] === 1): ?>
    <div class="alert alert-secondary">La discussione e chiusa.</div>
<?php else: ?>
    <div class="alert alert-info">Accedi per partecipare alla discussione.</div>
<?php endif; ?>

<?php if(($pages ?? 1)>1): ?><nav class='mt-3'><?php for($i=1;$i<=$pages;$i++): ?><a class='btn btn-sm <?= $i==($page??1)?'btn-primary':'btn-outline-secondary' ?>' href='/topic?id=<?= (int)$topic['id'] ?>&page=<?= $i ?>'><?= $i ?></a> <?php endfor; ?></nav><?php endif; ?>