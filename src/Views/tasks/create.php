<?php $pageTitle = 'New Task — TaskFlow'; require ROOT_PATH . '/src/Views/layout.php'; ?>

<style>
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
.back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); font-size: 13px; margin-bottom: 1.5rem; }
.back-link:hover { color: var(--text); }
</style>

<a href="<?= BASE_URL ?>/tasks" class="back-link">← Back to tasks</a>

<div class="page-header">
    <h1 class="page-title">New Task</h1>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="POST" action="<?= BASE_URL ?>/tasks" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" placeholder="What needs to be done?" required autofocus>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Add more details..."></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="pending">Pending</option>
                    <option value="in-progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
            </div>
            <div class="form-group">
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="low">Low</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="date" id="due_date" name="due_date">
            </div>
            <div class="form-group">
                <label for="attachment">Attachment <span style="color:var(--muted);font-size:11px;">(pdf, jpg, png, txt — max 5MB)</span></label>
                <input type="file" id="attachment" name="attachment" accept=".pdf,.png,.jpg,.jpeg,.gif,.txt,.doc,.docx">
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>/tasks" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Task</button>
        </div>
    </form>
</div>

<?php require ROOT_PATH . '/src/Views/layout_end.php'; ?>
