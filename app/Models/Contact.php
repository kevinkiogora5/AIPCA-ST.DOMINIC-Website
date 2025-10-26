<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Contact extends DbModel
{
    public int $id = 0;
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $inquiry_type = '';
    public string $message = '';
    public string $created_at = '';
    public string $updated_at = '';
    public ?string $deleted_at = null;

    public static function tableName(): string
    {
        return strtolower('contact_messages');
    }

    public function attributes(): array
    {
        return [
            'first_name',
            'last_name',
            'email',
            'inquiry_type',
            'message',
            'deleted_at'
        ];
    }

    public function rules(): array
    {
        return [
            'first_name' => [self::RULE_REQUIRED],
            'last_name' => [self::RULE_REQUIRED],
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL],
            'inquiry_type' => [self::RULE_REQUIRED],
            'message' => [self::RULE_REQUIRED],
        ];
    }

    public function beforeSave(): void
    {
        $this->updated_at = date('Y-m-d H:i:s');
        if ($this->isNewRecord) {
            $this->created_at = date('Y-m-d H:i:s');
        }
    }
}
