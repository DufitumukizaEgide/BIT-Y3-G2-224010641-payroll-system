<?php
class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data) { $this->data = $data; }

    public function get(string $f): string
    {
        $v = $this->data[$f] ?? '';
        return is_array($v) ? '' : trim((string)$v);
    }

    public function add(string $f, string $msg): self
    {
        if (!isset($this->errors[$f])) {
            $this->errors[$f] = $msg;
        }
        return $this;
    }

    public function errors(): array { return $this->errors; }
    public function fails(): bool { return !empty($this->errors); }

    public function required(string $f, string $label): self
    {
        if ($this->get($f) === '') {
            $this->add($f, "$label is required.");
        }
        return $this;
    }

    public function minLen(string $f, string $label, int $n): self
    {
        $v = $this->get($f);
        if ($v !== '' && mb_strlen($v) < $n) {
            $this->add($f, "$label must be at least $n characters.");
        }
        return $this;
    }

    public function maxLen(string $f, string $label, int $n): self
    {
        if (mb_strlen($this->get($f)) > $n) {
            $this->add($f, "$label must not exceed $n characters.");
        }
        return $this;
    }

    public function email(string $f, string $label): self
    {
        $v = $this->get($f);
        if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $this->add($f, "$label must be a valid email address.");
        }
        return $this;
    }

    public function regex(string $f, string $pattern, string $msg): self
    {
        $v = $this->get($f);
        if ($v !== '' && !preg_match($pattern, $v)) {
            $this->add($f, $msg);
        }
        return $this;
    }

    public function date(string $f, string $label, bool $notFuture = false): self
    {
        $v = $this->get($f);
        if ($v === '') {
            return $this;
        }
        $d = DateTime::createFromFormat('Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) {
            $this->add($f, "$label must be a valid date.");
        } elseif ($notFuture && $d > new DateTime('today')) {
            $this->add($f, "$label cannot be in the future.");
        }
        return $this;
    }

    public function money(string $f, string $label, bool $positive = false): self
    {
        $v = $this->get($f);
        if ($v === '') {
            return $this;
        }
        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $v)) {
            $this->add($f, "$label must be a valid amount with up to 2 decimals.");
        } elseif ($positive && (float)$v <= 0) {
            $this->add($f, "$label must be greater than 0.");
        }
        return $this;
    }

    public function inList(string $f, string $label, array $options): self
    {
        if (!in_array($this->get($f), $options, true)) {
            $this->add($f, "$label is not valid.");
        }
        return $this;
    }
}
