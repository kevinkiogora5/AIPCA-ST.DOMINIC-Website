<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class ProjectMedia extends DbModel
{
    public int $id = 0;
    public int $progress_id = 0;
    public string $file_path = '';
    public string $file_type = 'image';
    public string $uploaded_at = '';

    public static function tableName(): string
    {
        return 'project_media';
    }

    public function attributes(): array
    {
        return [
            'progress_id',
            'file_path',
            'file_type'
        ];
    }

    public function labels(): array
    {
        return [
            'progress_id' => 'Progress ID',
            'file_path' => 'File Path',
            'file_type' => 'File Type',
        ];
    }

    public function rules(): array
    {
        return [
            'progress_id' => [self::RULE_REQUIRED],
            'file_path' => [self::RULE_REQUIRED],
        ];
    }

    public function beforeSave(): void
    {
        if ($this->isNewRecord) {
            $this->uploaded_at = date('Y-m-d H:i:s');
        }
    }
}