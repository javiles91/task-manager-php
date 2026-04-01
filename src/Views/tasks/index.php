<?php $pageTitle = 'My Tasks — TaskFlow'; require ROOT_PATH . '/src/Views/layout.php'; ?>

<style>
.filters {
    display: flex;
    gap: 8px;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}
.filter-btn {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-family: 'DM Mono', monospace;
    cursor: pointer;
    border: 1px solid var(--border);
    background: transparent;
    color: var(--muted);
    transition: all 0.15s;
    text-decoration: none;
    display: inline-block;
}
.filter-btn:hover, .filter-btn.active {
    border-color: var(--accent);
    color: var(--accent);
    background: rgba(230,57,70,0.08);
}
.task-grid { display: flex; flex-direction: column; gap: 10px; }
.task-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: border-color 0.2s, transform 0.1s;
    position: relative;
}
.task-card:hover { border-color: #333; transform: translateX(2px); }
.task-card.done-card { opacity: 0.55; }
.task-left { flex: 1; min-width: 0; }
.task-title {
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.task-card.done-card .task-title { text-decoration: line-through; }
.task-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.task-desc {
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 500px;
}
.task-due { font-size: 11px; color: var(--muted); }
.task-due.overdue { color: var(--accent); }
.task-attachment { font-size: 11px; color: var(--muted); }
.task-actions { display: flex; gap: 8px; align-items: center; flex-shrink: 0; }
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--muted);
}
.empty-state h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.5rem;
    color: var(--text);
    margin-bottom: 0.5rem;
}
.stats-bar {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
}
.stat {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1rem 1.25rem;
    flex: 1;
    text-align: center;
}
.stat-num {
    font-family: 'Syne', sans-serif;
    font-size: 1.8rem;
    font-weight: 800;
}
.stat-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<div class="page-header">
    <h1 class="page-title">My Tasks</h1>
    <a href="<?= BASE_URL ?>/tasks/create" class="btn btn-primary">+ New Task</a>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

<?php
    $allTasks    = Task::filterForUser($_SESSION['user_id']);
    $pendingCount = count(array_filter($allTasks, fn($t) => $t['status'] === 'pending'));
    $progressCount = count(array_filter($allTasks, fn($t) => $t['status'] === 'in-progress'));
    $doneCount   = count(array_filter($allTasks, fn($t) => $t['status'] === 'done'));
?>

<div class="stats-bar">
    <div class="stat">
        <div class="stat-num"><?= count($allTasks) ?></div>
        <div class="stat-label">Total</div>
    </div>
    <div class="stat">
        <div class="stat-num" style="color:var(--pending)"><?= $pendingCount ?></div>
        <div class="stat-label">Pending</div>
    </div>
    <div class="stat">
        <div class="stat-num" style="color:var(--progress)"><?= $progressCount ?></div>
        <div class="stat-label">In Progress</div>
    </div>
    <div class="stat">
        <div class="stat-num" style="color:var(--done)"><?= $doneCount ?></div>
        <div class="stat-label">Done</div>
    </div>
</div>

<div class="filters">
    <?php $currentStatus = $_GET['status'] ?? 'all'; ?>
    <a href="<?= BASE_URL ?>/tasks?status=all" class="filter-btn ...">All</a>
    <a href="<?= BASE_URL ?>/tasks?status=pending" class="filter-btn ...">Pending</a>
    <a href="<?= BASE_URL ?>/tasks?status=in-progress" class="filter-btn ...">In Progress</a>
    <a href="<?= BASE_URL ?>/tasks?status=done" class="filter-btn ...">Done</a>
</div>

<?php if (empty($tasks)): ?>
    <div class="empty-state">
        <h3>No tasks here</h3>
        <p style="margin-bottom:1.5rem;">Start by creating your first task.</p>
        <a href="<?= BASE_URL ?>/tasks/create" class="btn btn-primary">+ New Task</a>
    </div>
<?php else: ?>
    <div class="task-grid">
        <?php foreach ($tasks as $task): ?>
            <?php
                $isOverdue = !empty($task['due_date']) && $task['status'] !== 'done' && strtotime($task['due_date']) < time();
                $statusMap = ['pending' => 'pending', 'in-progress' => 'progress', 'done' => 'done'];
                $statusClass = $statusMap[$task['status']] ?? 'pending';
                $priorityMap = ['high' => 'high', 'medium' => 'medium', 'low' => 'low'];
                $prioClass = $priorityMap[$task['priority']] ?? 'medium';
            ?>
            <div class="task-card <?= $task['status'] === 'done' ? 'done-card' : '' ?>">
                <div class="task-left">
                    <div class="task-title"><?= htmlspecialchars($task['title']) ?></div>
                    <?php if (!empty($task['description'])): ?>
                        <div class="task-desc"><?= htmlspecialchars($task['description']) ?></div>
                    <?php endif; ?>
                    <div class="task-meta">
                        <span class="badge badge-<?= $statusClass ?>"><?= htmlspecialchars($task['status']) ?></span>
                        <span class="badge badge-<?= $prioClass ?>"><?= htmlspecialchars($task['priority']) ?></span>
                        <?php if (!empty($task['due_date'])): ?>
                            <span class="task-due <?= $isOverdue ? 'overdue' : '' ?>">
                                <?= $isOverdue ? '⚠ ' : '📅 ' ?><?= htmlspecialchars($task['due_date']) ?>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($task['attachment'])): ?>
                            <?php $ext = strtolower(pathinfo($task['attachment'], PATHINFO_EXTENSION)); ?>
                            <?php $isImage = in_array($ext, ['png','jpg','jpeg','gif']); ?>
                            <a href="/taskflow/public/file.php?f=<?= urlencode($task['attachment']) ?>"
                                class="task-attachment" target="_blank">
                                <?= $isImage ? '🖼' : '📎' ?> <?= htmlspecialchars($task['attachment']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="task-actions">
                    <a href="<?= BASE_URL ?>/tasks/edit/<?= $task['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
                    <form method="POST" action="<?= BASE_URL ?>/tasks/delete/<?= $task['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require ROOT_PATH . '/src/Views/layout_end.php'; ?>
