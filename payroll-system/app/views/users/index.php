<h1>Users</h1>
<div class="card">
    <p class="muted">Set each user's role and link their account to an employee record so they can view their own payslips. Role changes apply immediately.</p>
    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>Username</th><th>Email</th><th>Registered</th><th>Role</th><th>Linked employee</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <?php $fid = 'u' . (int)$u['user_id']; ?>
                <td data-label="Username"><?= e($u['username']) ?></td>
                <td data-label="Email"><?= e($u['email']) ?></td>
                <td data-label="Registered"><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                <td data-label="Role">
                    <select name="role" form="<?= e($fid) ?>" aria-label="Role for <?= e($u['username']) ?>">
                        <?php foreach (['admin', 'hr', 'employee'] as $r): ?>
                            <option value="<?= e($r) ?>"<?= selected($u['role'], $r) ?>><?= e($r) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td data-label="Linked employee">
                    <select name="employee_id" form="<?= e($fid) ?>" aria-label="Employee for <?= e($u['username']) ?>">
                        <option value="">None</option>
                        <?php foreach ($employees as $emp): ?>
                            <?php if ($emp['user_id'] === null || (int)$emp['user_id'] === (int)$u['user_id']): ?>
                                <option value="<?= (int)$emp['employee_id'] ?>"<?= selected($u['employee_id'], $emp['employee_id']) ?>><?= e($emp['full_name']) ?> (<?= e($emp['staff_no']) ?>)</option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <form id="<?= e($fid) ?>" method="post" action="<?= e(url('users/update')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">
                        <button class="btn" type="submit">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
