<h1 class="h2 mb-4">Nuova discussione</h1>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="/new-topic" class="form-panel">
    <div class="mb-3">
        <label class="form-label" for="category_id">Categoria</label>
        <select class="form-select" id="category_id" name="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"><?= e($category['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="title">Titolo</label>
        <input class="form-control" id="title" name="title" maxlength="160" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="body">Messaggio</label>
        <textarea class="form-control" id="body" name="body" rows="8" required></textarea>
    </div>
    <button class="btn btn-primary">Pubblica topic</button>
</form>
