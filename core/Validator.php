<?php

declare(strict_types=1);

namespace Core;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];
    private array $validated = [];

    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public function passes(): bool
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;

            foreach ($rules as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                $method = 'validate' . str_replace('_', '', ucwords($rule, '_'));
                if (method_exists($this, $method)) {
                    if (!$this->$method($field, $value, $params)) {
                        break;
                    }
                }
            }

            if (!isset($this->errors[$field]) && array_key_exists($field, $this->data)) {
                $this->validated[$field] = $value;
            }
        }
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function validated(): array
    {
        return $this->validated;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    private function validateRequired(string $field, mixed $value, array $params): bool
    {
        if ($value === null || $value === '' || (is_array($value) && empty($value))) {
            $this->addError($field, ucfirst(str_replace('_', ' ', $field)) . ' is required.');
            return false;
        }
        return true;
    }

    private function validateEmail(string $field, mixed $value, array $params): bool
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, 'Please enter a valid email address.');
            return false;
        }
        return true;
    }

    private function validateMin(string $field, mixed $value, array $params): bool
    {
        $min = (int) ($params[0] ?? 0);
        if (is_string($value) && mb_strlen($value) < $min) {
            $this->addError($field, ucfirst($field) . " must be at least {$min} characters.");
            return false;
        }
        if (is_numeric($value) && $value < $min) {
            $this->addError($field, ucfirst($field) . " must be at least {$min}.");
            return false;
        }
        return true;
    }

    private function validateMax(string $field, mixed $value, array $params): bool
    {
        $max = (int) ($params[0] ?? 0);
        if (is_string($value) && mb_strlen($value) > $max) {
            $this->addError($field, ucfirst($field) . " must not exceed {$max} characters.");
            return false;
        }
        return true;
    }

    private function validateConfirmed(string $field, mixed $value, array $params): bool
    {
        $confirm = $this->data[$field . '_confirmation'] ?? null;
        if ($value !== $confirm) {
            $this->addError($field, 'Confirmation does not match.');
            return false;
        }
        return true;
    }

    private function validateNumeric(string $field, mixed $value, array $params): bool
    {
        if ($value !== null && $value !== '' && !is_numeric($value)) {
            $this->addError($field, ucfirst($field) . ' must be a number.');
            return false;
        }
        return true;
    }

    private function validateInteger(string $field, mixed $value, array $params): bool
    {
        if ($value !== null && $value !== '' && filter_var($value, FILTER_VALIDATE_INT) === false) {
            $this->addError($field, ucfirst($field) . ' must be an integer.');
            return false;
        }
        return true;
    }

    private function validateIn(string $field, mixed $value, array $params): bool
    {
        if ($value !== null && $value !== '' && !in_array($value, $params, true)) {
            $this->addError($field, ucfirst($field) . ' is invalid.');
            return false;
        }
        return true;
    }

    private function validateUrl(string $field, mixed $value, array $params): bool
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_URL)) {
            $this->addError($field, 'Please enter a valid URL.');
            return false;
        }
        return true;
    }

    private function validateDate(string $field, mixed $value, array $params): bool
    {
        if ($value && !strtotime($value)) {
            $this->addError($field, 'Please enter a valid date.');
            return false;
        }
        return true;
    }

    private function validateUnique(string $field, mixed $value, array $params): bool
    {
        if (!$value) {
            return true;
        }
        $table = $params[0] ?? '';
        $column = $params[1] ?? $field;
        $except = $params[2] ?? null;

        $sql = "SELECT COUNT(*) as c FROM `{$table}` WHERE `{$column}` = ?";
        $bind = [$value];
        if ($except) {
            $sql .= ' AND id != ?';
            $bind[] = $except;
        }
        $count = (int) (Database::getInstance()->fetch($sql, $bind)['c'] ?? 0);
        if ($count > 0) {
            $this->addError($field, ucfirst($field) . ' is already taken.');
            return false;
        }
        return true;
    }

    private function validateNullable(string $field, mixed $value, array $params): bool
    {
        return true;
    }
}
