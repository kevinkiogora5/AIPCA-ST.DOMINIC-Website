<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Ministries extends DbModel
{
    public static function tableName(): string { return 'ministriess'; }

    public function attributes(): array { return []; }
    public function labels(): array { return []; }
    public function rules() { return []; }
}
