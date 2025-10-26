<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Leaders extends DbModel
{
    public static function tableName(): string { return 'leaderss'; }

    public function attributes(): array { return []; }
    public function labels(): array { return []; }
    public function rules() { return []; }
}
