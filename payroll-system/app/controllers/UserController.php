<?php
class UserController extends Controller
{
    public function index(): void
    {
        $this->render('users/index', ['title' => 'Users', 'users' => User::all(), 'employees' => Employee::options()]);
    }

    public function update(): void
    {
        $uid = $this->intParam('user_id');
        $target = $uid ? User::find($uid) : null;
        $role = is_string($_POST['role'] ?? null) ? $_POST['role'] : '';
        if (!$target || !in_array($role, ['admin', 'hr', 'employee'], true)) {
            flash('error', 'Invalid request.');
            redirect('users');
        }
        if ($uid === Auth::id() && $role !== 'admin') {
            flash('error', 'You cannot remove your own admin role.');
            redirect('users');
        }

        $empId = $this->intParam('employee_id');
        if ($empId) {
            $emp = Employee::find($empId);
            if (!$emp) {
                flash('error', 'Employee not found.');
                redirect('users');
            }
            if ($emp['user_id'] !== null && (int)$emp['user_id'] !== $uid) {
                flash('error', 'That employee is already linked to another account.');
                redirect('users');
            }
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            User::updateRole($uid, $role);
            Employee::unlinkUser($uid);
            if ($empId) {
                Employee::linkUser($empId, $uid);
            }
            $pdo->commit();
        } catch (Throwable $t) {
            $pdo->rollBack();
            throw $t;
        }
        flash('success', 'User ' . $target['username'] . ' updated.');
        redirect('users');
    }
}
