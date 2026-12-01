<?php
class EmployeeController extends Controller
{
    public function index(): void
    {
        $pager = $this->pager(Employee::count(), 'employees');
        $this->render('employees/index', [
            'title'     => 'Employees',
            'employees' => Employee::paginate($pager['per'], $pager['offset']),
            'pager'     => $pager,
        ]);
    }

    public function show(): void
    {
        $id = $this->intParam('id');
        $emp = $id ? Employee::find($id) : null;
        if (!$emp) {
            $this->abort(404, 'Employee not found.');
        }
        $this->render('employees/show', [
            'title' => $emp['full_name'], 'emp' => $emp, 'salaries' => Salary::forEmployee((int)$emp['employee_id']),
        ]);
    }

    public function create(): void
    {
        $emp = ['staff_no' => '', 'full_name' => '', 'position' => '', 'department' => '', 'hire_date' => ''];
        $errors = [];
        if ($this->isPost()) {
            $emp = $this->collect();
            $errors = $this->validate($emp, null);
            if (!$errors) {
                try {
                    Employee::create($emp);
                    flash('success', 'Employee created.');
                    redirect('employees');
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors['staff_no'] = 'That staff number is already in use.';
                }
            }
        }
        $this->render('employees/form', ['title' => 'Add employee', 'emp' => $emp, 'errors' => $errors, 'id' => null]);
    }

    public function edit(): void
    {
        $id = $this->intParam('id');
        $existing = $id ? Employee::find($id) : null;
        if (!$existing) {
            $this->abort(404, 'Employee not found.');
        }
        $emp = $existing;
        $errors = [];
        if ($this->isPost()) {
            $emp = $this->collect();
            $errors = $this->validate($emp, $id);
            if (!$errors) {
                try {
                    Employee::update($id, $emp);
                    flash('success', 'Employee updated.');
                    redirect('employees');
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors['staff_no'] = 'That staff number is already in use.';
                }
            }
        }
        $this->render('employees/form', ['title' => 'Edit employee', 'emp' => $emp, 'errors' => $errors, 'id' => $id]);
    }

    public function delete(): void
    {
        $id = $this->intParam('id');
        $emp = $id ? Employee::find($id) : null;
        if (!$emp) {
            flash('error', 'Employee not found.');
        } elseif (Employee::hasSalaries($id)) {
            flash('error', 'Cannot delete ' . $emp['full_name'] . ': salary records exist for this employee.');
        } else {
            Employee::delete($id);
            flash('success', 'Employee deleted.');
        }
        redirect('employees');
    }

    private function collect(): array
    {
        $d = [];
        foreach (['staff_no', 'full_name', 'position', 'department', 'hire_date'] as $k) {
            $d[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        }
        $d['staff_no'] = strtoupper($d['staff_no']);
        return $d;
    }

    private function validate(array $d, ?int $id): array
    {
        $v = new Validator($d);
        $v->required('staff_no', 'Staff number')
          ->regex('staff_no', '/^[A-Za-z0-9-]{3,20}$/', 'Staff number must be 3-20 letters, digits or hyphens.');
        $v->required('full_name', 'Full name')->maxLen('full_name', 'Full name', 100)
          ->regex('full_name', "/^\\p{L}[\\p{L} .'-]*$/u", 'Full name may contain letters, spaces, dots, apostrophes and hyphens only.');
        $v->required('position', 'Position')->maxLen('position', 'Position', 80);
        $v->required('department', 'Department')->maxLen('department', 'Department', 80);
        $v->required('hire_date', 'Hire date')->date('hire_date', 'Hire date', true);
        if (!isset($v->errors()['staff_no']) && Employee::staffNoTaken($d['staff_no'], $id)) {
            $v->add('staff_no', 'That staff number is already in use.');
        }
        return $v->errors();
    }
}
