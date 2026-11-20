<?php

namespace App\Core;

class Validator
{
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
                        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
                            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' wajib diisi.');
                        }
                        break;

                    case 'email':
                        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $this->addError($field, 'Format email tidak valid.');
                        }
                        break;

                    case 'min':
                        $min = (int)($params[0] ?? 0);
                        if ($value && strlen((string)$value) < $min) {
                            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . " minimal {$min} karakter.");
                        }
                        break;

                    case 'max':
                        $max = (int)($params[0] ?? 255);
                        if ($value && strlen((string)$value) > $max) {
                            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . " maksimal {$max} karakter.");
                        }
                        break;

                    case 'in':
                        if ($value && !in_array($value, $params, true)) {
                            $this->addError($field, 'Pilihan yang dipilih tidak valid.');
                        }
                        break;

                    case 'date':
                        if ($value && !strtotime($value)) {
                            $this->addError($field, 'Format tanggal tidak valid.');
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
