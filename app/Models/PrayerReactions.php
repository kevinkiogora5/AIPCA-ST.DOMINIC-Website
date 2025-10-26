<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class PrayerReactions extends DbModel
{
    public int $id;
    public int $prayer_id;
    public string $reaction; // emoji or short code
    public string $ip_address; // for anonymous tracking (optional)
    public string $created_at = '';

    public static function tableName(): string
    {
        return 'prayer_reactions';
    }

    public function attributes(): array
    {
        return ['prayer_id', 'reaction', 'ip_address', 'created_at'];
    }

    public function labels(): array
    {
        return [
            'prayer_id' => 'Prayer ID',
            'reaction' => 'Reaction',
            'ip_address' => 'User IP',
            'created_at' => 'Date',
        ];
    }

    public function rules(): array
    {
        return [
            'prayer_id' => [self::RULE_REQUIRED],
            'reaction' => [self::RULE_REQUIRED],
        ];
    }
    
}
