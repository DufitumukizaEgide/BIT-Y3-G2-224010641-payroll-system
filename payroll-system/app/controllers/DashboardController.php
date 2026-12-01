<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $data = ['title' => 'Dashboard'];
        if (Auth::hasRole(['admin', 'hr'])) {
            $data['stats'] = [
                'employees' => Employee::count(),
                'salaries'  => Salary::count(null, null),
                'payslips'  => Payslip::countByStatus(),
                'month'     => Salary::latestMonthSummary(),
            ];
        } else {
            $emp = Employee::findByUserId((int)Auth::id());
            $data['employee'] = $emp;
            $data['payslips'] = $emp ? Payslip::paginate((int)$emp['employee_id'], true, 5, 0) : [];
        }
        $this->render('dashboard/index', $data);
    }
}
