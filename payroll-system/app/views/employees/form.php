<h1><?= e($title) ?></h1>
<section class="card">
    <form method="post" action="<?= e($id ? url('employees/edit', ['id' => $id]) : url('employees/create')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="staff_no">Staff number</label>
            <input id="staff_no" name="staff_no" type="text" required maxlength="20" pattern="[A-Za-z0-9\-]{3,20}"
                   data-pattern-message="3-20 letters, digits or hyphens." value="<?= e($emp['staff_no']) ?>">
            <?= field_error($errors, 'staff_no') ?>
        </div>
        <div class="field">
            <label for="full_name">Full name</label>
            <input id="full_name" name="full_name" type="text" required maxlength="100" value="<?= e($emp['full_name']) ?>">
            <?= field_error($errors, 'full_name') ?>
        </div>
        <div class="field">
            <label for="position">Position</label>
            <input id="position" name="position" type="text" required maxlength="80" value="<?= e($emp['position']) ?>">
            <?= field_error($errors, 'position') ?>
        </div>
        <div class="field">
            <label for="department">Department</label>
            <input id="department" name="department" type="text" required maxlength="80" value="<?= e($emp['department']) ?>">
            <?= field_error($errors, 'department') ?>
        </div>
        <div class="field">
            <label for="hire_date">Hire date</label>
            <input id="hire_date" name="hire_date" type="date" required max="<?= e(date('Y-m-d')) ?>" value="<?= e($emp['hire_date']) ?>">
            <?= field_error($errors, 'hire_date') ?>
        </div>
        <button class="btn primary" type="submit">Save</button>
        <a class="btn" href="<?= e(url('employees')) ?>">Cancel</a>
    </form>
</section>
