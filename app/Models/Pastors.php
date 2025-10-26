<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Pastors extends DbModel
{
    public static function tableName(): string { return 'pastorss'; }

    public function attributes(): array { return []; }
    public function labels(): array { return []; }
    public function rules() { return []; }
}
