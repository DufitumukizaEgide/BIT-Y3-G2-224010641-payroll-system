</main>
<?php
$role = $user['role'] ?? null;
$staff = in_array($role, ['admin', 'hr'], true);
$quick = [];
if ($role === null) {
    $quick = [['Sign in', url('auth/login')], ['Register', url('auth/register')]];
} elseif ($staff) {
    $quick = [['Dashboard', url('dashboard')], ['Employees', url('employees')],
              ['Salaries', url('salaries')], ['Payslips', url('payslips')]];
    if ($role === 'admin') {
        $quick[] = ['Users', url('users')];
    }
} else {
    $quick = [['Dashboard', url('dashboard')], ['My payslips', url('payslips')]];
}
$fb = (string)config('contact.facebook', '');
$wa = preg_replace('/\D+/', '', (string)config('contact.whatsapp', ''));
$mail = (string)config('contact.email', '');
$phone = (string)config('contact.phone', '');
$addr = (string)config('contact.address', '');
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <section class="footer-col">
            <h3 class="footer-brand"><?= e(config('app.name')) ?></h3>
            <p>Simple, secure payroll for <?= e(config('app.company')) ?>: employees, salaries and payslips in one place.</p>
            <?php if ($addr !== ''): ?><p class="footer-line"><?= e($addr) ?></p><?php endif; ?>
        </section>

        <nav class="footer-col" aria-label="Quick links">
            <h3>Quick links</h3>
            <ul>
                <?php foreach ($quick as $q): ?>
                    <li><a href="<?= e($q[1]) ?>"><?= e($q[0]) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <section class="footer-col">
            <h3>Contact &amp; follow us</h3>
            <?php if ($mail !== ''): ?>
                <p class="footer-line"><a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a></p>
            <?php endif; ?>
            <?php if ($phone !== ''): ?>
                <p class="footer-line"><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></p>
            <?php endif; ?>
            <div class="social">
                <?php if ($fb !== ''): ?>
                <a href="<?= e($fb) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"/></svg>
                </a>
                <?php endif; ?>
                <?php if ($wa !== ''): ?>
                <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.47 15.04L2 22l5.1-1.34A9.9 9.9 0 1 0 12.04 2zm0 18.1a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.03.8.81-2.95-.2-.31a8.2 8.2 0 1 1 6.9 3.79zm4.5-6.14c-.25-.12-1.46-.72-1.69-.8-.22-.08-.39-.12-.55.12-.16.25-.63.8-.78.96-.14.17-.29.18-.53.06-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.22-1.46-1.37-1.7-.14-.25-.02-.38.1-.5.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.55-1.33-.76-1.82-.2-.48-.4-.41-.55-.42h-.47c-.16 0-.43.06-.65.31-.22.25-.86.84-.86 2.05s.88 2.38 1 2.55c.12.16 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.52.59.19 1.12.16 1.54.1.47-.07 1.46-.6 1.66-1.17.2-.58.2-1.07.14-1.18-.06-.1-.22-.16-.47-.28z"/></svg>
                </a>
                <?php endif; ?>
                <?php if ($mail !== ''): ?>
                <a href="mailto:<?= e($mail) ?>" aria-label="Email" title="Email">
                    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                </a>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="footer-bottom">
        <div class="container bottom-bar">
            <span>&copy; <?= date('Y') ?> <?= e(config('app.company')) ?>. All rights reserved.</span>
            <a href="#top" class="to-top">Back to top &uarr;</a>
        </div>
    </div>
</footer>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<script src="<?= e(asset('js/validation.js')) ?>"></script>
<script src="<?= e(asset('js/search.js')) ?>"></script>
<script src="<?= e(asset('js/salary-calc.js')) ?>"></script>
</body>
</html>
