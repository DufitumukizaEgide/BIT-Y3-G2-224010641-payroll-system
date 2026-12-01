<div class="page-head">
    <h1>Salaries</h1>
    <a class="btn primary" href="<?= e(url('salaries/create')) ?>">Add salary record</a>
</div>
<div class="card">
    <form method="get" action="<?= e(BASE_URL . '/index.php') ?>" class="filters">
        <input type="hidden" name="route" value="salaries">
        <div class="field">
            <label for="f-month">Month</label>
            <select id="f-month" name="month">
                <option value="">All months</option>
                <?php foreach ($months as $m): ?>
                    <option value="<?= e($m) ?>"<?= selected($month, $m) ?>><?= e(month_label($m)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="f-emp">Employee</label>
            <select id="f-emp" name="employee_id">
                <option value="">All employees</option>
                <?php foreach ($employees as $e): ?>
                    <option value="<?= (int)$e['employee_id'] ?>"<?= selected($empId, $e['employee_id']) ?>><?= e($e['full_name']) ?> (<?= e($e['staff_no']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn" type="submit">Filter</button>
    </form>

    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>Month</th><th>Employee</th><th class="num">Basic</th><th class="num">Allowances</th><th class="num">Deductions</th><th class="num">Net pay</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$salaries): ?><tr><td colspan="7" class="muted">No salary records found.</td></tr><?php endif; ?>
        <?php foreach ($salaries as $s): ?>
            <tr>
                <td data-label="Month"><?= e(month_label($s['month'])) ?></td>
                <td data-label="Employee"><?= e($s['full_name']) ?> <span class="muted">(<?= e($s['staff_no']) ?>)</span></td>
                <td data-label="Basic" class="num"><?= e(money($s['basic_salary'])) ?></td>
                <td data-label="Allowances" class="num"><?= e(money($s['allowances'])) ?></td>
                <td data-label="Deductions" class="num"><?= e(money($s['deductions'])) ?></td>
                <td data-label="Net pay" class="num"><strong><?= e(money($s['net_pay'])) ?></strong></td>
                <td data-label="Actions" class="actions">
                    <?php if ($s['payslip_id']): ?>
                        <a href="<?= e(url('payslips/show', ['id' => $s['payslip_id']])) ?>">Payslip (<?= e($s['payslip_status']) ?>)</a>
                    <?php else: ?>
                        <form method="post" action="<?= e(url('payslips/generate')) ?>" class="inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="salary_id" value="<?= (int)$s['salary_id'] ?>">
                            <button type="submit" class="link-btn">Generate payslip</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($s['payslip_status'] !== 'issued'): ?>
                        <a href="<?= e(url('salaries/edit', ['id' => $s['salary_id']])) ?>">Edit</a>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url('salaries/delete')) ?>" class="inline"
                          data-confirm="Delete this salary record?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$s['salary_id'] ?>">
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
