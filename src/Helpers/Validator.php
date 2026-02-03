<?php

namespace App\Helpers;

use App\Config\Database;

class Validator {
    private $errors = [];

    public function validate($data, $rules) {
        foreach ($rules as $field => $ruleString) {
            $rulesArray = explode('|', $ruleString);
            foreach ($rulesArray as $rule) {
                $value = $data[$field] ?? null;
                
                if ($rule === 'required' && empty($value)) {
                    $this->errors[$field] = ucfirst($field) . " is required.";
                }
                
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "Invalid email format.";
                }
                
                if (strpos($rule, 'min:') === 0) {
                    $min = substr($rule, 4);
                    if (strlen($value) < $min) {
                        $this->errors[$field] = ucfirst($field) . " must be at least $min characters.";
                    }
                }
                
                if (strpos($rule, 'max:') === 0) {
                    $max = substr($rule, 4);
                    if (strlen($value) > $max) {
                        $this->errors[$field] = ucfirst($field) . " must not exceed $max characters.";
                    }
                }
                
                if (strpos($rule, 'unique:') === 0) {
                    $params = explode(',', substr($rule, 7));
                    $table = $params[0];
                    $column = $params[1] ?? $field;
                    
                    if ($this->checkUnique($table, $column, $value)) {
                        $this->errors[$field] = ucfirst($field) . " already exists.";
                    }
                }
            }
        }
        
        return empty($this->errors);
    }

    public function errors() {
        return $this->errors;
    }

    private function checkUnique($table, $column, $value) {
        $db = new Database();
        $conn = $db->connect();
        $stmt = $conn->prepare("SELECT COUNT(*) FROM $table WHERE $column = :value");
        $stmt->bindParam(':value', $value);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
}
