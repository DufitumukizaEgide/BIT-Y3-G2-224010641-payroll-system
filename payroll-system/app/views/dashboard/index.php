<h1>Dashboard</h1>
<?php if (isset($stats)): ?>
<div class="grid stats">
    <div class="card stat"><span class="num"><?= (int)$stats['employees'] ?></span><span>Employees</span></div>
    <div class="card stat"><span class="num"><?= (int)$stats['salaries'] ?></span><span>Salary records</span></div>
    <div class="card stat"><span class="num"><?= (int)$stats['payslips']['issued'] ?></span><span>Issued payslips</span></div>
    <div class="card stat"><span class="num"><?= (int)$stats['payslips']['draft'] ?></span><span>Draft payslips</span></div>
</div>
<div class="card">
    <h2>Latest payroll month</h2>
    <?php if ($stats['month']): ?>
        <p><strong><?= e(month_label($stats['month']['month'])) ?></strong>:
           <?= (int)$stats['month']['records'] ?> records, total net pay
           <strong><?= e(config('app.currency')) ?> <?= e(money($stats['month']['total_net'])) ?></strong></p>
    <?php else: ?>
        <p class="muted">No salary records yet.</p>
    <?php endif; ?>
    <p>
        <a class="btn" href="<?= e(url('employees/create')) ?>">Add employee</a>
        <a class="btn" href="<?= e(url('salaries/create')) ?>">Add salary record</a>
    </p>
</div>
<?php else: ?>
<div class="card">
    <?php if ($employee): ?>
        <h2><?= e($employee['full_name']) ?></h2>
        <p class="muted"><?= e($employee['position']) ?>, <?= e($employee['department']) ?> (<?= e($employee['staff_no']) ?>)</p>
    <?php else: ?>
        <p>Your account is not linked to an employee record yet. Please ask an administrator to link it.</p>
    <?php endif; ?>
</div>
<?php if ($employee): ?>
<div class="card">
    <h2>Recent payslips</h2>
    <?php if (!$payslips): ?>
        <p class="muted">No payslips issued yet.</p>
    <?php else: ?>
        <ul class="plain">
        <?php foreach ($payslips as $p): ?>
            <li><a href="<?= e(url('payslips/show', ['id' => $p['payslip_id']])) ?>"><?= e(month_label($p['month'])) ?></a>
                &ndash; net <?= e(config('app.currency')) ?> <?= e(money($p['net_pay'])) ?></li>
        <?php endforeach; ?>
        </ul>
        <a href="<?= e(url('payslips')) ?>">View all</a>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>
