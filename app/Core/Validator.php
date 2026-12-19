<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small fluent validator producing human-readable messages.
 */
final class Validator
{
    /** @var array<string, mixed> */
    private array $data;
    /** @var array<string, string> */
    private array $errors = [];

    /** @param array<string, mixed> $data */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    private function value(string $field): string
    {
        $value = $this->data[$field] ?? '';
        return is_scalar($value) ? trim((string) $value) : '';
    }

    private function add(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function required(string $field, string $label): self
    {
        if ($this->value($field) === '') {
            $this->add($field, $label . ' is required.');
        }
        return $this;
    }

    public function max(string $field, int $length, string $label): self
    {
        $value = $this->value($field);
        if ($value !== '' && mb_strlen($value) > $length) {
            $this->add($field, sprintf('%s must not exceed %d characters.', $label, $length));
        }
        return $this;
    }

    public function min(string $field, int $length, string $label): self
    {
        $value = $this->value($field);
        if ($value !== '' && mb_strlen($value) < $length) {
            $this->add($field, sprintf('%s must be at least %d characters.', $label, $length));
        }
        return $this;
    }

    public function email(string $field, string $label): self
    {
        $value = $this->value($field);
        if ($value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->add($field, $label . ' must be a valid email address.');
        }
        return $this;
    }

    public function url(string $field, string $label): self
    {
        $value = $this->value($field);
        if ($value === '') {
            return $this;
        }
        $scheme = parse_url($value, PHP_URL_SCHEME);
        $host = parse_url($value, PHP_URL_HOST);
        if (!is_string($scheme) || !in_array(strtolower($scheme), ['http', 'https'], true) || !is_string($host) || $host === '') {
            $this->add($field, $label . ' must be a valid http or https URL.');
        }
        return $this;
    }

    public function emailOrUrl(string $field, string $label): self
    {
        $value = $this->value($field);
        if ($value === '') {
            return $this;
        }
        if (str_starts_with($value, 'mailto:')) {
            $email = substr($value, 7);
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $this->add($field, $label . ' must be a valid email or URL.');
            }
            return $this;
        }
        return $this->url($field, $label);
    }

    public function slug(string $field, string $label): self
    {
        $value = $this->value($field);
        if ($value !== '' && !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value)) {
            $this->add($field, $label . ' may only contain lowercase letters, numbers, and hyphens.');
        }
        return $this;
    }

    public function date(string $field, string $label): self
    {
        $value = $this->value($field);
        if ($value === '') {
            return $this;
        }
        $date = \DateTimeImmutable::createFromFormat('Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            $this->add($field, $label . ' must be a valid date (YYYY-MM-DD).');
        }
        return $this;
    }

    /** @param array<int, string> $allowed */
    public function in(string $field, array $allowed, string $label): self
    {
        $value = $this->value($field);
        if ($value !== '' && !in_array($value, $allowed, true)) {
            $this->add($field, $label . ' is invalid.');
        }
        return $this;
    }

    public function integer(string $field, string $label): self
    {
        $value = $this->value($field);
        if ($value !== '' && !preg_match('/^-?\d+$/', $value)) {
            $this->add($field, $label . ' must be a whole number.');
        }
        return $this;
    }

    public function addError(string $field, string $message): self
    {
        $this->add($field, $message);
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
