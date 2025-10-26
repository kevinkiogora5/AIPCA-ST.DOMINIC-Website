<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Gallery extends DbModel
{
    // Public properties with datatypes
    public int $id = 0;
    public string $file = '';
    public ?string $alt = null;
    public string $event = '';
    public ?string $weekly_link = null; // link to Google Photos album
    public string $created_at = '';
    public string $updated_at = '';
    public ?string $deleted_at = null;

    // Database table name
    public static function tableName(): string 
    { 
        return 'gallery'; 
    }

    // Attributes to be saved/updated in DB
    public function attributes(): array 
    { 
        return [
            'file',
            'alt',
            'event',
            'weekly_link',
            'deleted_at',
        ]; 
    }

    // Labels for forms or display
    public function labels(): array 
    { 
        return [
            'file' => 'Image File',
            'alt' => 'Alt Text',
            'event' => 'Event Name',
            'weekly_link' => 'Album Link',
        ]; 
    }

    // Validation rules
    public function rules(): array 
    { 
        return [
            'file' => [self::RULE_REQUIRED],
            'event' => [self::RULE_REQUIRED],
        ]; 
    }

    // Automatically update timestamps
    public function beforeSave(): void
    {
        $this->updated_at = date('Y-m-d H:i:s');
        if ($this->isNewRecord) {
            $this->created_at = date('Y-m-d H:i:s');
        }
    }
}
