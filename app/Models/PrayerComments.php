<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class PrayerComments extends DbModel
{
    public int $id;
    public int $prayer_id;
    public string $comment;
    public ?string $commenter_name = null;  // e.g. "John M." or "Anonymous"
    public ?string $church_name = null;     // optional: e.g. "AIPCA St. Dominic Church"
    public string $created_at = '';         // automatically set in DB

    public static function tableName(): string
    {
        return 'prayer_comments';
    }

    public function attributes(): array
    {
        return ['prayer_id', 'comment', 'commenter_name', 'church_name', 'created_at'];
    }

    public function labels(): array
    {
        return [
            'prayer_id' => 'Prayer ID',
            'comment' => 'Comment',
            'commenter_name' => 'Name',
            'church_name' => 'Church',
            'created_at' => 'Date Created',
        ];
    }

    public function rules(): array
    {
        return [
            'prayer_id' => [self::RULE_REQUIRED],
            'comment' => [self::RULE_REQUIRED, [self::RULE_MIN, 'min' => 2]],
        ];
    }

    // ✅ FIXED METHOD SIGNATURE
    public function save(): bool
    {
        // Default commenter name if not provided
        if (empty($this->commenter_name)) {
            $this->commenter_name = 'Anonymous';
        }

        // Optional: sanitize comment before saving
        $this->comment = htmlspecialchars(trim($this->comment));

        // Make sure created_at is always set before saving
        if (empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }

        // Call parent and ensure a boolean is returned
        return parent::save();
    }
}
