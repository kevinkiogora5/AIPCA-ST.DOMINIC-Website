<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Sermons extends DbModel
{
    public int $id = 0;
    public string $title = '';
    public ?string $description = null;
    public ?string $preacher = null;
    public string $date = '';
    public ?string $cover_image = null;
    public string $youtube_link = '';
    public string $created_at = '';
    public string $updated_at = '';
    public ?string $deleted_at = null;

    /**
     * Table name
     */
    public static function tableName(): string
    {
        return 'sermons';
    }

    /**
     * Columns used when inserting/updating
     */
    public function attributes(): array
    {
        return [
            'title',
            'description',
            'preacher',
            'date',
            'cover_image',
            'youtube_link',
            'deleted_at'
        ];
    }

    /**
     * Field labels (optional, can be used in forms)
     */
    public function labels(): array
    {
        return [
            'title' => 'Sermon Title',
            'description' => 'Description',
            'preacher' => 'Preacher',
            'date' => 'Date',
            'cover_image' => 'Cover Image',
            'youtube_link' => 'YouTube Link'
        ];
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'title' => [self::RULE_REQUIRED],
            'date' => [self::RULE_REQUIRED],
            'youtube_link' => [self::RULE_REQUIRED],
        ];
    }

    /**
     * Automatically update timestamps before saving
     */
    public function beforeSave(): void
    {
        $this->updated_at = date('Y-m-d H:i:s');
        if ($this->isNewRecord) {
            $this->created_at = date('Y-m-d H:i:s');
        }
    }
}
