<?php if (($pager['pages'] ?? 1) > 1): ?>
<nav class="pager" id="pager" aria-label="Pagination">
    <?php if ($pager['page'] > 1): ?>
        <a href="<?= e(url($pager['route'], $pager['params'] + ['page' => $pager['page'] - 1])) ?>">&laquo; Previous</a>
    <?php endif; ?>
    <span>Page <?= (int)$pager['page'] ?> of <?= (int)$pager['pages'] ?></span>
    <?php if ($pager['page'] < $pager['pages']): ?>
        <a href="<?= e(url($pager['route'], $pager['params'] + ['page' => $pager['page'] + 1])) ?>">Next &raquo;</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
