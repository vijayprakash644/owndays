<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Entity;

use Cake\ORM\Entity;

class MtQueue extends Entity
{
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];
}
