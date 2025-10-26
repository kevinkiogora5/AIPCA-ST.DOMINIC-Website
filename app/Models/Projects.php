<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Projects extends DbModel
{
    public int $id = 0;
    public string $title = '';
    public ?string $subtitle = null;
    public ?string $images = null; // JSON array of image paths
    public ?int $progress = 0;
    public ?string $start_date = null;
    public ?string $expected_end_date = null;
    public string $created_at = '';
    public string $updated_at = '';
    public ?string $deleted_at = null;

    public static function tableName(): string
    {
        return 'projects';
    }

    public function attributes(): array
    {
        return [
            'title',
            'subtitle',
            'images',
            'progress',
            'start_date',
            'expected_end_date',
            'deleted_at'
        ];
    }

    public function labels(): array
    {
        return [
            'title' => 'Project Title',
            'subtitle' => 'Short Description',
            'images' => 'Project Images',
            'progress' => 'Completion Progress (%)',
            'start_date' => 'Start Date',
            'expected_end_date' => 'Expected End Date',
        ];
    }

    public function rules(): array
    {
        return [
            'title' => [self::RULE_REQUIRED],
            'progress' => [self::RULE_NUMERIC],
            'start_date' => [self::RULE_DATE],
            'expected_end_date' => [self::RULE_DATE],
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
