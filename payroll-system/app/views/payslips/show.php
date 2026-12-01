<div class="page-head no-print">
    <h1>Payslip #<?= (int)$p['payslip_id'] ?></h1>
    <div>
        <?php if ($p['pdf_path']): ?>
            <a class="btn" href="<?= e(url('payslips/download', ['id' => $p['payslip_id']])) ?>" target="_blank" rel="noopener">Open PDF</a>
        <?php endif; ?>
        <button class="btn" type="button" data-print>Print</button>
    </div>
</div>
<section class="card payslip">
    <header>
        <div><h2><?= e(config('app.company')) ?></h2><span class="muted">Employee payslip</span></div>
        <div class="right"><span class="badge <?= e($p['status']) ?>"><?= e($p['status']) ?></span><br>
            <strong>No. <?= e(str_pad((string)$p['payslip_id'], 6, '0', STR_PAD_LEFT)) ?></strong></div>
    </header>
    <dl class="details">
        <dt>Pay period</dt><dd><?= e(month_label($p['month'])) ?></dd>
        <dt>Generated</dt><dd><?= e(date('d M Y', strtotime($p['generated_date']))) ?></dd>
        <dt>Employee</dt><dd><?= e($p['full_name']) ?></dd>
        <dt>Staff number</dt><dd><?= e($p['staff_no']) ?></dd>
        <dt>Position</dt><dd><?= e($p['position']) ?></dd>
        <dt>Department</dt><dd><?= e($p['department']) ?></dd>
    </dl>
    <table class="summary">
        <tr><th>Description</th><th class="num">Amount (<?= e(config('app.currency')) ?>)</th></tr>
        <tr><td>Basic salary</td><td class="num"><?= e(money($p['basic_salary'])) ?></td></tr>
        <tr><td>Allowances</td><td class="num"><?= e(money($p['allowances'])) ?></td></tr>
        <tr><td><strong>Gross pay</strong></td><td class="num"><strong><?= e(money($p['basic_salary'] + $p['allowances'])) ?></strong></td></tr>
        <tr><td>Deductions</td><td class="num"><?= e(money($p['deductions'])) ?></td></tr>
        <tr class="total"><td>Net pay</td><td class="num"><?= e(money($p['net_pay'])) ?></td></tr>
    </table>
</section>
<p class="no-print"><a href="<?= e(url('payslips')) ?>">&laquo; Back to payslips</a></p>
