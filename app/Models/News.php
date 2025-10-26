<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class News extends DbModel
{
    public int $id = 0;
    public string $title = '';
    public ?string $subtitle = null;
    public string $content = '';
    public ?string $featured_image = null;
    public ?string $author = null;
    public string $created_at = '';
    public string $updated_at = '';
    public ?string $deleted_at = null;

    /**
     * The database table name
     */
    public static function tableName(): string
    {
        return strtolower('news');
    }

    /**
     * Columns used when inserting/updating
     */
    public function attributes(): array
    {
        return [
            'title',
            'subtitle',
            'content',
            'featured_image',
            'author',
            'deleted_at',
        ];
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'title' => [self::RULE_REQUIRED],
            'content' => [self::RULE_REQUIRED],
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
