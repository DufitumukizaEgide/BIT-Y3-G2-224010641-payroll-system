<?php
class PayslipPdf
{
    /** Builds the PDF bytes for a row returned by Payslip::find(). */
    public static function render(array $p): string
    {
        $cur = (string)config('app.currency', '');
        $pdf = new PdfBuilder();
        $L = 50;
        $R = 545;

        $pdf->rect(0, 0, 595.28, 90, 0.92);
        $pdf->text($L, 45, (string)config('app.company'), 20, true);
        $pdf->text($L, 66, 'Employee Payslip', 11);
        $pdf->textRight($R, 45, 'PAYSLIP', 20, true);
        $pdf->textRight($R, 66, 'No. ' . str_pad((string)$p['payslip_id'], 6, '0', STR_PAD_LEFT), 11);

        $y = 125;
        $pdf->text($L, $y, 'Pay period', 9);
        $pdf->text($L, $y + 15, month_label($p['month']), 13, true);
        $pdf->textRight($R, $y, 'Generated', 9);
        $pdf->textRight($R, $y + 15, date('d M Y', strtotime($p['generated_date'])), 13, true);

        $y = 185;
        $pdf->line($L, $y - 12, $R, $y - 12);
        $info = [['Employee', $p['full_name']], ['Staff number', $p['staff_no']],
                 ['Position', $p['position']], ['Department', $p['department']],
                 ['Hire date', date('d M Y', strtotime($p['hire_date']))]];
        foreach ($info as $row) {
            $pdf->text($L, $y, $row[0], 10);
            $pdf->text($L + 120, $y, (string)$row[1], 10, true);
            $y += 20;
        }

        $y += 15;
        $pdf->rect($L, $y - 14, $R - $L, 22, 0.85);
        $pdf->text($L + 8, $y + 1, 'Description', 10, true);
        $pdf->textRight($R - 8, $y + 1, "Amount ($cur)", 10, true);
        $y += 30;

        $gross = (float)$p['basic_salary'] + (float)$p['allowances'];
        $lines = [['Basic salary', $p['basic_salary'], false], ['Allowances', $p['allowances'], false],
                  ['Gross pay', $gross, true], ['Deductions', $p['deductions'], false]];
        foreach ($lines as $l) {
            $pdf->text($L + 8, $y, $l[0], 11, $l[2]);
            $pdf->textRight($R - 8, $y, money($l[1]), 11, $l[2]);
            $y += 24;
            $pdf->line($L, $y - 15, $R, $y - 15, 0.3);
        }

        $y += 10;
        $pdf->rect($L, $y - 16, $R - $L, 30, 0.92);
        $pdf->text($L + 8, $y + 3, 'NET PAY', 13, true);
        $pdf->textRight($R - 8, $y + 3, "$cur " . money($p['net_pay']), 13, true);

        $pdf->text($L, 780, 'This payslip was generated electronically and is valid without a signature.', 8);
        return $pdf->output();
    }
}
