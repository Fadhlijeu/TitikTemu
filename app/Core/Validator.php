<?php

namespace App\Core;

class Validator
{
    private const ALLOWED_EXISTS_TABLES = [
        'users'      => ['id', 'email'],
        'categories' => ['id', 'slug'],
        'locations'  => ['id'],
        'reports'    => ['id'],
        'claims'     => ['id'],
    ];

    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data, array $rules): self
    {
        $validator = new self($data);
        $validator->validate($rules);
        return $validator;
    }

    private function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || (is_array($value) && $value === []);
    }

    public static function exists(string $table, string $column, mixed $value): bool
    {
        if (!isset(self::ALLOWED_EXISTS_TABLES[$table]) || !in_array($column, self::ALLOWED_EXISTS_TABLES[$table], true)) {
            throw new \InvalidArgumentException("Invalid exists check target: {$table}.{$column}");
        }

        if ($value === null || $value === '') {
            return false;
        }

        $sql = sprintf('SELECT 1 FROM %s WHERE %s = ? LIMIT 1', $table, $column);
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$value]);
        return $stmt->fetchColumn() !== false;
    }

    private static function isValidDateFormat(string $value, string $format): bool
    {
        $dt = \DateTimeImmutable::createFromFormat('!' . $format, $value);
        if ($dt === false) {
            return false;
        }
        $errors = \DateTimeImmutable::getLastErrors();
        if (is_array($errors) && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) {
            return false;
        }
        return $dt->format($format) === $value;
    }

    public function validate(array $rules): void
    {
        foreach ($rules as $field => $fieldRules) {
            $value = $this->data[$field] ?? null;
            $ruleList = is_string($fieldRules) ? explode('|', $fieldRules) : $fieldRules;

            foreach ($ruleList as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                switch ($rule) {
                    case 'required':
                        if ($this->isEmpty($value)) {
                            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' wajib diisi.');
                        }
                        break;

                    case 'email':
                        if (!$this->isEmpty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $this->addError($field, 'Format email tidak valid.');
                        }
                        break;

                    case 'min':
                        $min = (int)($params[0] ?? 0);
                        if (!$this->isEmpty($value) && mb_strlen((string)$value, 'UTF-8') < $min) {
                            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . " minimal {$min} karakter.");
                        }
                        break;

                    case 'max':
                        $max = (int)($params[0] ?? 255);
                        if (!$this->isEmpty($value) && mb_strlen((string)$value, 'UTF-8') > $max) {
                            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . " maksimal {$max} karakter.");
                        }
                        break;

                    case 'in':
                        if (!$this->isEmpty($value) && !in_array((string)$value, $params, true)) {
                            $this->addError($field, 'Pilihan yang dipilih tidak valid.');
                        }
                        break;

                    case 'positive_int':
                        if (!$this->isEmpty($value)) {
                            $isValidInt = !is_bool($value) && !is_float($value)
                                && filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
                            if (!$isValidInt) {
                                $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' harus berupa bilangan bulat positif.');
                            }
                        }
                        break;

                    case 'date':
                        if (!$this->isEmpty($value) && strtotime((string)$value) === false) {
                            $this->addError($field, 'Format tanggal tidak valid.');
                        }
                        break;

                    case 'date_format':
                        $format = $params[0] ?? 'Y-m-d';
                        if (!$this->isEmpty($value) && !self::isValidDateFormat((string)$value, $format)) {
                            $this->addError($field, 'Format tanggal tidak valid.');
                        }
                        break;

                    case 'time_format':
                        if (!$this->isEmpty($value)) {
                            $formats = !empty($params) ? $params : ['H:i', 'H:i:s'];
                            $strVal = (string)$value;
                            $matched = false;
                            foreach ($formats as $fmt) {
                                if (self::isValidDateFormat($strVal, $fmt)) {
                                    $matched = true;
                                    break;
                                }
                            }
                            if (!$matched) {
                                $this->addError($field, 'Format waktu tidak valid.');
                            }
                        }
                        break;

                    case 'exists':
                        if (!$this->isEmpty($value) && !isset($this->errors[$field])) {
                            $table = $params[0] ?? '';
                            $column = $params[1] ?? 'id';
                            if (!self::exists($table, $column, $value)) {
                                $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' tidak ditemukan.');
                            }
                        }
                        break;

                    case 'matches':
                        $target = $params[0] ?? '';
                        $targetVal = $this->data[$target] ?? null;
                        if ($value !== $targetVal) {
                            $this->addError($field, 'Konfirmasi ' . str_replace('_', ' ', $field) . ' tidak cocok.');
                        }
                        break;
                }
            }
        }
    }

    public function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function first(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }
}
