<?php

namespace App\Models;

use sigawa\mvccore\db\DbModel;

class Users extends DbModel
{
    public static function tableName(): string { return 'userss'; }

    public function attributes(): array { return []; }
    public function labels(): array { return []; }
    public function rules() { return []; }
}
