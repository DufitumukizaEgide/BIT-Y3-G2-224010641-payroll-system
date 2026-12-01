<?php
class PayslipController extends Controller
{
    public function index(): void
    {
        $isStaff = Auth::hasRole(['admin', 'hr']);
        $empId = null;
        $noLink = false;
        if (!$isStaff) {
            $emp = Employee::findByUserId((int)Auth::id());
            if (!$emp) {
                $noLink = true;
                $empId = 0; // matches nothing
            } else {
                $empId = (int)$emp['employee_id'];
            }
        }
        $issuedOnly = !$isStaff;
        $pager = $this->pager(Payslip::count($empId, $issuedOnly), 'payslips');
        $this->render('payslips/index', [
            'title'    => $isStaff ? 'Payslips' : 'My payslips',
            'payslips' => Payslip::paginate($empId, $issuedOnly, $pager['per'], $pager['offset']),
            'pager'    => $pager,
            'noLink'   => $noLink,
            'isStaff'  => $isStaff,
        ]);
    }

    public function show(): void
    {
        $p = $this->loadAuthorised();
        $this->render('payslips/show', ['title' => 'Payslip #' . $p['payslip_id'], 'p' => $p]);
    }

    public function download(): void
    {
        $p = $this->loadAuthorised();
        $real = $p['pdf_path'] ? realpath(ROOT . '/' . $p['pdf_path']) : false;
        $base = realpath(ROOT . '/storage/payslips');
        if (!$real || !$base || strpos($real, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($real)) {
            $this->abort(404, 'The PDF file for this payslip is not available. Please contact HR.');
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="payslip-' . (int)$p['payslip_id'] . '.pdf"');
        header('Content-Length: ' . filesize($real));
        header('X-Content-Type-Options: nosniff');
        readfile($real);
        exit;
    }

    public function generate(): void
    {
        $salaryId = $this->intParam('salary_id');
        $salary = $salaryId ? Salary::find($salaryId) : null;
        if (!$salary) {
            flash('error', 'Salary record not found.');
            redirect('salaries');
        }
        if (Payslip::activeExists($salaryId)) {
            flash('error', 'An active payslip already exists for this record. Void it first to regenerate.');
            redirect('salaries');
        }

        $pdo = Database::pdo();
        $file = null;
        try {
            $pdo->beginTransaction();
            $pid = Payslip::createDraft($salaryId);
            $p = Payslip::find($pid);
            $dir = ROOT . '/storage/payslips';
            if (!is_dir($dir) && !mkdir($dir, 0750, true)) {
                throw new RuntimeException('Cannot create payslip storage directory.');
            }
            $file = $dir . '/payslip_' . $pid . '.pdf';
            if (file_put_contents($file, PayslipPdf::render($p)) === false) {
                throw new RuntimeException('Cannot write payslip PDF.');
            }
            Payslip::markIssued($pid, 'storage/payslips/payslip_' . $pid . '.pdf');
            $pdo->commit();
        } catch (Throwable $t) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($file && is_file($file)) {
                @unlink($file);
            }
            error_log((string)$t);
            flash('error', 'Could not generate the payslip. Check that storage/payslips is writable.');
            redirect('salaries');
        }
        flash('success', 'Payslip generated.');
        redirect('payslips/show', ['id' => $pid]);
    }

    public function void(): void
    {
        $id = $this->intParam('id');
        $p = $id ? Payslip::find($id) : null;
        if (!$p) {
            flash('error', 'Payslip not found.');
        } elseif ($p['status'] === 'void') {
            flash('error', 'This payslip is already void.');
        } else {
            Payslip::setStatus($id, 'void');
            flash('success', 'Payslip voided. The salary record can now be corrected and a new payslip generated.');
        }
        redirect('payslips');
    }

    private function loadAuthorised(): array
    {
        $id = $this->intParam('id');
        $p = $id ? Payslip::find($id) : null;
        if (!$p) {
            $this->abort(404, 'Payslip not found.');
        }
        if (!Auth::hasRole(['admin', 'hr'])) {
            // Employees: only their own, and only issued payslips (prevents IDOR).
            if ($p['status'] !== 'issued' || (int)$p['employee_user_id'] !== (int)Auth::id()) {
                $this->abort(403, 'You do not have permission to view this payslip.');
            }
        }
        return $p;
    }
}
