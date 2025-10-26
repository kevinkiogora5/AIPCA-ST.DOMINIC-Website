<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Prayers extends DbModel
{
    public int $id;
    public string $first_name = '';
    public ?string $last_name = null;
    public ?string $email = null;
    public ?string $church_name = null; // optional: church name or parish
    public string $type = 'public'; // 'public' or 'private'
    public string $message = '';
    public string $status = 'pending'; // 'pending', 'approved', or 'rejected'
    public int $reactions = 0;
    public int $comments = 0;
    public string $created_at = '';

    /**
     * Table name
     */
    public static function tableName(): string
    {
        return 'prayers';
    }

    /**
     * Attributes for saving into DB
     */
    public function attributes(): array
    {
        return [
            'first_name',
            'last_name',
            'email',
            'church_name',
            'type',
            'message',
            'status',
            'reactions',
            'comments',
            'created_at',
        ];
    }

    /**
     * Labels for form display
     */
    public function labels(): array
    {
        return [
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'church_name' => 'Church Name',
            'type' => 'Prayer Type',
            'message' => 'Message',
            'status' => 'Status',
            'created_at' => 'Date Created',
        ];
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [
            'first_name' => [self::RULE_REQUIRED],
            'type' => [self::RULE_REQUIRED],
            'message' => [self::RULE_REQUIRED],
        ];
    }
}
