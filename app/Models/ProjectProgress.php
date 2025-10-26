<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class ProjectProgress extends DbModel
{
    public int $id = 0;
    public int $project_id = 0;
    public string $description = '';
    public ?int $progress_percent = 0;
    public string $created_at = '';
    public string $updated_at = '';

    public static function tableName(): string
    {
        return 'project_progress';
    }

    public function attributes(): array
    {
        return [
            'project_id',
            'description',
            'progress_percent'
        ];
    }

    public function labels(): array
    {
        return [
            'project_id' => 'Project ID',
            'description' => 'Progress Description',
            'progress_percent' => 'Progress (%)',
        ];
    }

    public function rules(): array
    {
        return [
            'project_id' => [self::RULE_REQUIRED],
            'description' => [self::RULE_REQUIRED],
            'progress_percent' => [self::RULE_NUMERIC],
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
