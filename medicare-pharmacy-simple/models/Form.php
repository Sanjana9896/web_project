<?php
declare(strict_types=1);

final class Form
{
    public array $values = [];
    public array $errors = [];

    public function __construct(private array $input)
    {
    }

    public static function text(array $input, string $key): string
    {
        return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }

    public function field(string $key, string $label, int $limit, ?string $pattern = null): string
    {
        $value = self::text($this->input, $key);
        if ($value === '' || strlen($value) > $limit) {
            $this->errors[$key] = "Enter $label (up to $limit bytes).";
        } elseif ($pattern !== null && !preg_match($pattern, $value)) {
            $this->errors[$key] = "Enter a valid $label.";
        }
        return $this->values[$key] = $value;
    }

    public function name(): string
    {
        return $this->field('name', 'a full name', 100, "/^[\\p{L}\\p{M}][\\p{L}\\p{M} .’'-]*$/u");
    }

    public function email(): string
    {
        $value = $this->field('email', 'an email address', 254);
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'Enter a valid email address.';
        }
        return $value;
    }

    public function username(): string
    {
        return $this->field('username', 'a username using 3–40 letters, numbers or underscores', 40, '/^[A-Za-z0-9_]{3,40}$/D');
    }

    public function mobile(string $key = 'mobile'): string
    {
        $value = $this->field($key, 'a phone number', 25, '/^\+?[0-9][0-9 -]*[0-9]$/D');
        $digits = strlen(str_replace(['+', ' ', '-'], '', $value));
        if ($digits < 8 || $digits > 15) {
            $this->errors[$key] = 'Enter a phone number with 8–15 digits.';
        }
        return $value;
    }

    public function choice(string $key, array $choices): string
    {
        $value = $this->values[$key] = self::text($this->input, $key);
        if (!in_array($value, $choices, true)) {
            $this->errors[$key] = 'Select a valid option.';
        }
        return $value;
    }

    public function password(string $key, bool $new = false): string
    {
        $value = is_string($this->input[$key] ?? null) ? $this->input[$key] : '';
        if ($value === '' || strlen($value) > 72 || str_contains($value, "\0")) {
            $this->errors[$key] = 'Enter a valid password (up to 72 bytes).';
        } elseif ($new && (strlen($value) < 8 || !preg_match('/[a-z]/i', $value) || !preg_match('/[0-9]/', $value))) {
            $this->errors[$key] = 'Use at least 8 characters with letters and numbers.';
        }
        return $value;
    }
}
