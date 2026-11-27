<?php
declare(strict_types=1);

namespace App\Core;

use DateTime;

/**
 * Validasi input server-side dengan pesan Bahasa Indonesia.
 */
final class Validator
{
    /** @var array<string,mixed> */
    private $data;

    /** @var array<string,string> */
    private $errors = [];

    /** @param array<string,mixed> $data */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * @param array<string,string|array<int,string>> $rules
     * @param array<string,string> $labels
     * @return array<string,string>
     */
    public function validate(array $rules, array $labels = []): array
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleSet) {
            $fieldRules = is_array($ruleSet) ? $ruleSet : explode('|', $ruleSet);
            $raw = $this->data[$field] ?? null;
            $value = is_string($raw) ? trim($raw) : $raw;
            $label = $labels[$field] ?? ucwords(str_replace('_', ' ', $field));
            $required = in_array('required', $fieldRules, true);

            if (!$required && ($value === null || $value === '')) {
                continue;
            }

            foreach ($fieldRules as $rule) {
                $parts = explode(':', $rule, 2);
                $name = $parts[0];
                $param = $parts[1] ?? '';

                if ($name === 'required') {
                    if ($value === null || $value === '') {
                        $this->add($field, $label . ' wajib diisi.');
                    }
                } elseif ($name === 'email') {
                    if (filter_var((string) $value, FILTER_VALIDATE_EMAIL) === false) {
                        $this->add($field, 'Format ' . $label . ' tidak valid.');
                    }
                } elseif ($name === 'numeric') {
                    if (!is_numeric((string) $value)) {
                        $this->add($field, $label . ' harus berupa angka.');
                    }
                } elseif ($name === 'integer') {
                    if (filter_var((string) $value, FILTER_VALIDATE_INT) === false) {
                        $this->add($field, $label . ' harus berupa bilangan bulat.');
                    }
                } elseif ($name === 'minlen') {
                    if (mb_strlen((string) $value) < (int) $param) {
                        $this->add($field, $label . ' minimal ' . (int) $param . ' karakter.');
                    }
                } elseif ($name === 'maxlen') {
                    if (mb_strlen((string) $value) > (int) $param) {
                        $this->add($field, $label . ' maksimal ' . (int) $param . ' karakter.');
                    }
                } elseif ($name === 'min') {
                    if (!is_numeric((string) $value) || (float) $value < (float) $param) {
                        $this->add($field, $label . ' minimal ' . $param . '.');
                    }
                } elseif ($name === 'max') {
                    if (!is_numeric((string) $value) || (float) $value > (float) $param) {
                        $this->add($field, $label . ' maksimal ' . $param . '.');
                    }
                } elseif ($name === 'between') {
                    $range = explode(',', $param);
                    $min = (float) ($range[0] ?? 0);
                    $max = (float) ($range[1] ?? 0);
                    if (!is_numeric((string) $value) || (float) $value < $min || (float) $value > $max) {
                        $this->add($field, $label . ' harus antara ' . $min . ' dan ' . $max . '.');
                    }
                } elseif ($name === 'in') {
                    $allowed = array_map('trim', explode(',', $param));
                    if (!in_array((string) $value, $allowed, true)) {
                        $this->add($field, $label . ' tidak valid.');
                    }
                } elseif ($name === 'date') {
                    $date = DateTime::createFromFormat('Y-m-d', (string) $value);
                    if (!$date || $date->format('Y-m-d') !== (string) $value) {
                        $this->add($field, 'Format ' . $label . ' tidak valid.');
                    }
                } elseif ($name === 'same') {
                    $other = $this->data[$param] ?? null;
                    if ((string) $value !== (string) $other) {
                        $otherLabel = $labels[$param] ?? ucwords(str_replace('_', ' ', $param));
                        $this->add($field, $label . ' harus sama dengan ' . $otherLabel . '.');
                    }
                } elseif ($name === 'unique') {
                    $uniqueParts = explode(',', $param);
                    $table = $uniqueParts[0] ?? '';
                    $column = $uniqueParts[1] ?? $field;
                    $ignoreId = $uniqueParts[2] ?? null;
                    if (!preg_match('/^[A-Za-z0-9_]+$/', $table) || !preg_match('/^[A-Za-z0-9_]+$/', $column)) {
                        continue;
                    }
                    if ($this->isDuplicate($table, $column, (string) $value, $ignoreId)) {
                        $this->add($field, $label . ' sudah digunakan.');
                    }
                }

                if (isset($this->errors[$field])) {
                    break;
                }
            }
        }

        return $this->errors;
    }

    private function add(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    private function isDuplicate(string $table, string $column, string $value, ?string $ignoreId): bool
    {
        if ($value === '') {
            return false;
        }

        $sql = 'SELECT COUNT(*) FROM `' . $table . '` WHERE `' . $column . '` = :value';
        $params = [':value' => $value];

        if ($ignoreId !== null && $ignoreId !== '' && ctype_digit((string) $ignoreId)) {
            $sql .= ' AND id <> :ignore_id';
            $params[':ignore_id'] = (int) $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}
