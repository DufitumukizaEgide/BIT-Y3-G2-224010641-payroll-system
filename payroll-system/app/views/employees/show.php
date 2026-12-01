<div class="page-head">
    <h1><?= e($emp['full_name']) ?></h1>
    <a class="btn" href="<?= e(url('employees/edit', ['id' => $emp['employee_id']])) ?>">Edit</a>
</div>
<section class="card">
    <dl class="details">
        <dt>Staff number</dt><dd><?= e($emp['staff_no']) ?></dd>
        <dt>Position</dt><dd><?= e($emp['position']) ?></dd>
        <dt>Department</dt><dd><?= e($emp['department']) ?></dd>
        <dt>Hire date</dt><dd><?= e($emp['hire_date']) ?></dd>
    </dl>
</section>
<section class="card">
    <h2>Salary history</h2>
    <?php if (!$salaries): ?>
        <p class="muted">No salary records yet.</p>
    <?php else: ?>
    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>Month</th><th class="num">Basic</th><th class="num">Allowances</th><th class="num">Deductions</th><th class="num">Net pay</th><th>Payslip</th></tr></thead>
        <tbody>
        <?php foreach ($salaries as $s): ?>
            <tr>
                <td data-label="Month"><?= e(month_label($s['month'])) ?></td>
                <td data-label="Basic" class="num"><?= e(money($s['basic_salary'])) ?></td>
                <td data-label="Allowances" class="num"><?= e(money($s['allowances'])) ?></td>
                <td data-label="Deductions" class="num"><?= e(money($s['deductions'])) ?></td>
                <td data-label="Net pay" class="num"><?= e(money($s['net_pay'])) ?></td>
                <td data-label="Payslip">
                    <?php if ($s['payslip_id']): ?>
                        <a href="<?= e(url('payslips/show', ['id' => $s['payslip_id']])) ?>"><?= e(ucfirst($s['payslip_status'])) ?></a>
                    <?php else: ?>&ndash;<?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</section>
<p><a href="<?= e(url('employees')) ?>">&laquo; Back to employees</a></p>
