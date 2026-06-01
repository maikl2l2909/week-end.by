<?php

namespace common\components\direct;

use Ramsey\Collection\AbstractCollection;
use Biplane\YandexDirect\User;

class UsersCollection extends AbstractCollection
{
    public function getType()
    {
        return User::class;
    }
}
