<h1><?= e($title) ?></h1>
<div class="card">
<?php if ($noLink): ?>
    <p>Your account is not linked to an employee record yet. Please ask an administrator to link it.</p>
<?php else: ?>
    <div class="table-wrap">
    <table class="responsive">
        <thead><tr><th>No.</th><th>Month</th><?php if ($isStaff): ?><th>Employee</th><?php endif; ?><th class="num">Net pay</th><th>Status</th><th>Generated</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$payslips): ?><tr><td colspan="7" class="muted">No payslips found.</td></tr><?php endif; ?>
        <?php foreach ($payslips as $p): ?>
            <tr>
                <td data-label="No."><?= (int)$p['payslip_id'] ?></td>
                <td data-label="Month"><?= e(month_label($p['month'])) ?></td>
                <?php if ($isStaff): ?><td data-label="Employee"><?= e($p['full_name']) ?></td><?php endif; ?>
                <td data-label="Net pay" class="num"><?= e(money($p['net_pay'])) ?></td>
                <td data-label="Status"><span class="badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span></td>
                <td data-label="Generated"><?= e(date('d M Y', strtotime($p['generated_date']))) ?></td>
                <td data-label="Actions" class="actions">
                    <a href="<?= e(url('payslips/show', ['id' => $p['payslip_id']])) ?>">View</a>
                    <?php if ($p['pdf_path']): ?>
                        <a href="<?= e(url('payslips/download', ['id' => $p['payslip_id']])) ?>" target="_blank" rel="noopener">PDF</a>
                    <?php endif; ?>
                    <?php if ($isStaff && $p['status'] !== 'void'): ?>
                        <form method="post" action="<?= e(url('payslips/void')) ?>" class="inline"
                              data-confirm="Void this payslip? The salary record becomes editable again.">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$p['payslip_id'] ?>">
                            <button type="submit" class="link-btn danger">Void</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php require ROOT . '/app/views/layout/pagination.php'; ?>
<?php endif; ?>
</div>
