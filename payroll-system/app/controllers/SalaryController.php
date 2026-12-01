<?php
class SalaryController extends Controller
{
    public function index(): void
    {
        $month = $_GET['month'] ?? '';
        $month = is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) ? $month : null;
        $empId = $this->intParam('employee_id') ?: null;

        $params = array_filter(['month' => $month, 'employee_id' => $empId]);
        $pager = $this->pager(Salary::count($month, $empId), 'salaries', $params);
        $this->render('salaries/index', [
            'title'     => 'Salaries',
            'salaries'  => Salary::paginate($month, $empId, $pager['per'], $pager['offset']),
            'pager'     => $pager,
            'employees' => Employee::options(),
            'months'    => Salary::months(),
            'month'     => $month,
            'empId'     => $empId,
        ]);
    }

    public function create(): void
    {
        $s = ['employee_id' => '', 'month' => date('Y-m'), 'basic_salary' => '', 'allowances' => '0.00', 'deductions' => '0.00'];
        $errors = [];
        if ($this->isPost()) {
            $s = $this->collect();
            $errors = $this->validate($s, null);
            if (!$errors) {
                try {
                    Salary::create($s);
                    flash('success', 'Salary record created.');
                    redirect('salaries');
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000') {
                        throw $ex;
                    }
                    $errors['month'] = 'A salary record already exists for this employee and month.';
                }
            }
        }
        $this->render('salaries/form', [
            'title' => 'Add salary record', 's' => $s, 'errors' => $errors, 'id' => null,
            'employees' => Employee::options(), 'existing' => null,
        ]);
    }

    public function edit(): void
    {
        $id = $this->intParam('id');
        $existing = $id ? Salary::find($id) : null;
        if (!$existing) {
            $this->abort(404, 'Salary record not found.');
        }
        if (Salary::hasIssuedPayslip($id)) {
            flash('error', 'This record has an issued payslip and cannot be edited. Void the payslip first.');
            redirect('salaries');
        }
        $s = $existing;
        $errors = [];
        if ($this->isPost()) {
            $s = array_merge($existing, $this->collect());
            $s['employee_id'] = $existing['employee_id'];
            $s['month'] = $existing['month'];
            $errors = $this->validate($s, $existing);
            if (!$errors) {
                Salary::update($id, $s);
                flash('success', 'Salary record updated.');
                redirect('salaries');
            }
        }
        $this->render('salaries/form', [
            'title' => 'Edit salary record', 's' => $s, 'errors' => $errors, 'id' => $id,
            'employees' => [], 'existing' => $existing,
        ]);
    }

    public function delete(): void
    {
        $id = $this->intParam('id');
        $s = $id ? Salary::find($id) : null;
        if (!$s) {
            flash('error', 'Salary record not found.');
        } elseif (Salary::hasPayslips($id)) {
            flash('error', 'Cannot delete this record: payslips reference it.');
        } else {
            Salary::delete($id);
            flash('success', 'Salary record deleted.');
        }
        redirect('salaries');
    }

    private function collect(): array
    {
        $d = [];
        foreach (['employee_id', 'month', 'basic_salary', 'allowances', 'deductions'] as $k) {
            $d[$k] = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        }
        foreach (['allowances', 'deductions'] as $k) {
            if ($d[$k] === '') {
                $d[$k] = '0';
            }
        }
        return $d;
    }

    private function validate(array $d, ?array $existing): array
    {
        $v = new Validator($d);
        if ($existing === null) {
            $v->required('employee_id', 'Employee')->regex('employee_id', '/^\d+$/', 'Choose a valid employee.');
            $v->required('month', 'Month')->regex('month', '/^\d{4}-(0[1-9]|1[0-2])$/', 'Month must be in YYYY-MM format.');
            $e = $v->errors();
            if (!isset($e['month']) && $d['month'] > date('Y-m')) {
                $v->add('month', 'Month cannot be in the future.');
            }
            if (!isset($e['employee_id']) && !Employee::find((int)$d['employee_id'])) {
                $v->add('employee_id', 'Choose a valid employee.');
            }
            $e = $v->errors();
            if (!isset($e['month']) && !isset($e['employee_id']) && Salary::monthTaken((int)$d['employee_id'], $d['month'], null)) {
                $v->add('month', 'A salary record already exists for this employee and month.');
            }
        }
        $v->required('basic_salary', 'Basic salary')->money('basic_salary', 'Basic salary', true);
        $v->money('allowances', 'Allowances');
        $v->money('deductions', 'Deductions');
        if (!array_intersect_key($v->errors(), array_flip(['basic_salary', 'allowances', 'deductions']))) {
            $gross = Salary::cents($d['basic_salary']) + Salary::cents($d['allowances']);
            if (Salary::cents($d['deductions']) > $gross) {
                $v->add('deductions', 'Deductions cannot exceed basic salary plus allowances.');
            }
        }
        return $v->errors();
    }
}
