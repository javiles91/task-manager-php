<?php $pageTitle = 'Edit Task — TaskFlow'; require ROOT_PATH . '/src/Views/layout.php'; ?>

<style>
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
.back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); font-size: 13px; margin-bottom: 1.5rem; }
.back-link:hover { color: var(--text); }
.current-attachment {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: rgba(255,255,255,0.04);
    border-radius: 6px;
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 8px;
}
.current-attachment span { color: var(--text); }
</style>

<a href="<?= BASE_URL ?>/tasks" class="back-link">← Back to tasks</a>

<div class="page-header">
    <h1 class="page-title">Edit Task</h1>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="POST" action="<?= BASE_URL ?>/tasks/update/<?= $task['id'] ?>" enctype="multipart/form-data">

        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title"
                   value="<?= htmlspecialchars($task['title']) ?>" required autofocus>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (['pending', 'in-progress', 'done'] as $s): ?>
                        <option value="<?= $s ?>" <?= $task['status'] === $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <?php foreach (['high', 'medium', 'low'] as $p): ?>
                        <option value="<?= $p ?>" <?= $task['priority'] === $p ? 'selected' : '' ?>>
                            <?= ucfirst($p) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="date" id="due_date" name="due_date"
                       value="<?= htmlspecialchars($task['due_date'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="attachment">
                    Attachment
                    <span style="color:var(--muted);font-size:11px;">(upload to replace)</span>
                </label>
                <?php if (!empty($task['attachment'])): ?>
                    <div class="current-attachment">
                        <?php $ext = strtolower(pathinfo($task['attachment'], PATHINFO_EXTENSION)); ?>
                        <?php $isImage = in_array($ext, ['png','jpg','jpeg','gif']); ?>
                        <?= $isImage ? '🖼' : '📎' ?> Current:
                        <a href="/taskflow/public/file.php?f=<?= urlencode($task['attachment']) ?>"
                            target="_blank" style="color:var(--accent)">
                            <?= htmlspecialchars($task['attachment']) ?>
                        </a>
                        <form method="POST" action="<?= BASE_URL ?>/tasks/remove-attachment/<?= $task['id'] ?>"
                                style="display:inline;margin-left:8px;"
                                onsubmit="return confirm('Remove attachment?')">
                            <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </div>
                <?php endif; ?>
                <input type="file" id="attachment" name="attachment"
                       accept=".pdf,.png,.jpg,.jpeg,.gif,.txt,.doc,.docx">
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/tasks" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>

<?php require ROOT_PATH . '/src/Views/layout_end.php'; ?>
