<h1><?= e($title) ?></h1>
<section class="card">
    <form method="post" action="<?= e($id ? url('salaries/edit', ['id' => $id]) : url('salaries/create')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <?php if ($existing): ?>
            <p><strong><?= e($existing['full_name']) ?></strong> (<?= e($existing['staff_no']) ?>) &ndash; <?= e(month_label($existing['month'])) ?></p>
        <?php else: ?>
        <div class="field">
            <label for="employee_id">Employee</label>
            <select id="employee_id" name="employee_id" required>
                <option value="">Select an employee&hellip;</option>
                <?php foreach ($employees as $e): ?>
                    <option value="<?= (int)$e['employee_id'] ?>"<?= selected($s['employee_id'], $e['employee_id']) ?>><?= e($e['full_name']) ?> (<?= e($e['staff_no']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'employee_id') ?>
        </div>
        <div class="field">
            <label for="month">Month (YYYY-MM)</label>
            <input id="month" name="month" type="month" required max="<?= e(date('Y-m')) ?>" pattern="\d{4}-(0[1-9]|1[0-2])"
                   data-pattern-message="Use the format YYYY-MM." value="<?= e($s['month']) ?>">
            <?= field_error($errors, 'month') ?>
        </div>
        <?php endif; ?>
        <div class="field">
            <label for="basic_salary">Basic salary (<?= e(config('app.currency')) ?>)</label>
            <input id="basic_salary" name="basic_salary" type="number" step="0.01" min="0.01" max="9999999999.99" required value="<?= e($s['basic_salary']) ?>">
            <?= field_error($errors, 'basic_salary') ?>
        </div>
        <div class="field">
            <label for="allowances">Allowances</label>
            <input id="allowances" name="allowances" type="number" step="0.01" min="0" max="9999999999.99" value="<?= e($s['allowances']) ?>">
            <?= field_error($errors, 'allowances') ?>
        </div>
        <div class="field">
            <label for="deductions">Deductions</label>
            <input id="deductions" name="deductions" type="number" step="0.01" min="0" max="9999999999.99" value="<?= e($s['deductions']) ?>">
            <?= field_error($errors, 'deductions') ?>
        </div>
        <p class="preview">Net pay preview: <strong><output id="net-preview">0.00</output></strong>
           <span class="muted">(the server recalculates this when saving)</span></p>
        <button class="btn primary" type="submit">Save</button>
        <a class="btn" href="<?= e(url('salaries')) ?>">Cancel</a>
    </form>
</section>
