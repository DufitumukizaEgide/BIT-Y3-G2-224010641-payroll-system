<div class="page-head">
    <h1>Employees</h1>
    <a class="btn primary" href="<?= e(url('employees/create')) ?>">Add employee</a>
</div>
<div class="card">
    <div class="field">
        <label for="live-search">Live search (name, staff no., position or department)</label>
        <input id="live-search" type="search" maxlength="50" autocomplete="off"
               data-endpoint="<?= e(url('api/employees/search')) ?>" placeholder="Start typing&hellip;">
        <span id="search-status" class="muted" aria-live="polite"></span>
    </div>
    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>Staff no.</th><th>Name</th><th>Position</th><th>Department</th><th>Hired</th><th>Actions</th></tr></thead>
        <tbody id="employee-rows">
        <?php if (!$employees): ?>
            <tr><td colspan="6" class="muted">No employees yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($employees as $emp): ?>
            <tr>
                <td data-label="Staff no."><?= e($emp['staff_no']) ?></td>
                <td data-label="Name"><?= e($emp['full_name']) ?></td>
                <td data-label="Position"><?= e($emp['position']) ?></td>
                <td data-label="Department"><?= e($emp['department']) ?></td>
                <td data-label="Hired"><?= e($emp['hire_date']) ?></td>
                <td data-label="Actions" class="actions">
                    <a href="<?= e(url('employees/show', ['id' => $emp['employee_id']])) ?>">View</a>
                    <a href="<?= e(url('employees/edit', ['id' => $emp['employee_id']])) ?>">Edit</a>
                    <form method="post" action="<?= e(url('employees/delete')) ?>" class="inline"
                          data-confirm="Delete <?= e($emp['full_name']) ?>? This cannot be undone.">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$emp['employee_id'] ?>">
                        <button type="submit" class="link-btn danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php require ROOT . '/app/views/layout/pagination.php'; ?>
</div>
