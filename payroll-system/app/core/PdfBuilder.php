<?php
/** Minimal single-page A4 PDF writer (Helvetica only, no external libraries). */
class PdfBuilder
{
    private const H = 841.89;
    private array $ops = [];

    private function esc(string $s): string
    {
        $c = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $s);
        if ($c === false) {
            $c = preg_replace('/[^\x20-\x7E]/', '?', $s);
        }
        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $c);
    }

    /** Approximate text width in points (enough for right-aligning figures). */
    public function width(string $s, float $size, bool $bold = false): float
    {
        $w = 0.0;
        foreach (str_split($s) as $ch) {
            if (ctype_digit($ch)) { $w += 0.556; }
            elseif ($ch === ',' || $ch === '.' || $ch === ' ') { $w += 0.278; }
            else { $w += $bold ? 0.62 : 0.56; }
        }
        return $w * $size;
    }

    /** $y is measured from the top of the page. */
    public function text(float $x, float $y, string $s, float $size = 11, bool $bold = false): self
    {
        $this->ops[] = sprintf('BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET',
            $bold ? 'F2' : 'F1', $size, $x, self::H - $y, $this->esc($s));
        return $this;
    }

    public function textRight(float $xRight, float $y, string $s, float $size = 11, bool $bold = false): self
    {
        return $this->text($xRight - $this->width($s, $size, $bold), $y, $s, $size, $bold);
    }

    public function line(float $x1, float $y1, float $x2, float $y2, float $w = 0.6): self
    {
        $this->ops[] = sprintf('%.2F w %.2F %.2F m %.2F %.2F l S', $w, $x1, self::H - $y1, $x2, self::H - $y2);
        return $this;
    }

    public function rect(float $x, float $y, float $w, float $h, float $gray): self
    {
        $this->ops[] = sprintf('%.2F g %.2F %.2F %.2F %.2F re f 0 g', $gray, $x, self::H - $y - $h, $w, $h);
        return $this;
    }

    public function output(): string
    {
        $content = implode("\n", $this->ops);
        $objs = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595.28 841.89] '
               . '/Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            6 => '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . "\nendstream",
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objs as $n => $body) {
            $offsets[$n] = strlen($pdf);
            $pdf .= "$n 0 obj\n$body\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $o) {
            $pdf .= sprintf("%010d 00000 n \n", $o);
        }
        $pdf .= "trailer\n<< /Size " . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
}
