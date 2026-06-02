<?php

namespace App\Shared\Application\Validator;

use PDO;

class Validator
{
    private array $errors = [];

    public function __construct(private PDO $db)
    {
    }

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {

            $value = $data[$field] ?? '';

            foreach ($fieldRules as $rule) {

                $parts = explode(':', $rule);
                $method = $parts[0];
                $parameter = $parts[1] ?? null;

                if (method_exists($this, $method)) {
                    $this->$method($field, $value, $parameter, $data);
                }
            }
        }

        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    /* ================= RULES ================= */

    protected function required(string $field, mixed $value): void
    {
        if (empty(trim($value))) {
            $this->addError($field, "$field is required");
        }
    }

    protected function safeString(string $field, mixed $value): void
    {
        if ($value === '' || $value === null) {
            return;
        }

        if (!is_string($value)) {
            $this->addError($field, "$field must be a valid string");
            return;
        }

        if (trim($value) === '') {
            return;
        }

        if ($value !== strip_tags($value)) {
            $this->addError($field, "$field must not contain HTML tags");
        }
    }

    protected function email(string $field, mixed $value): void
    {
        if (empty($value)) {
            return;
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "Invalid email format");
            return;
        }

        $domain = substr(strrchr($value, "@"), 1);

        if (!checkdnsrr($domain, 'MX')) {
            $this->addError($field, "Email domain does not exist");
        }
    }

    protected function min(string $field, mixed $value, string $length): void
    {
        if (strlen($value) < (int) $length) {
            $this->addError($field, "$field must be at least $length characters");
        }
    }

    /* ================= FULLY GENERIC DB RULES ================= */

    protected function unique(string $field, mixed $value, string $parameter): void
    {
        [$table, $column] = explode(',', $parameter);

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$table} WHERE {$column} = :value"
        );

        $stmt->execute(['value' => $value]);

        if ($stmt->fetchColumn() > 0) {
            $this->addError($field, "$field already exists");
        }
    }

    protected function exists(string $field, mixed $value, string $parameter): void
    {
        [$table, $column] = explode(',', $parameter);

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$table} WHERE {$column} = :value"
        );

        $stmt->execute(['value' => $value]);

        if ($stmt->fetchColumn() == 0) {
            $this->addError($field, "$field not found");
        }
    }
}
