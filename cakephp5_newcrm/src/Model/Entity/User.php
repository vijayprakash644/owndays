<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Entity;

use Cake\ORM\Entity;

class User extends Entity
{
    protected array $_accessible = [
        '*' => true,
        'id' => false,
        'password' => true,
    ];

    protected function _setPassword(?string $password): ?string
    {
        if ($password === null || $password === '') {
            return $password;
        }

        return password_hash($password, PASSWORD_BCRYPT);
    }
}
