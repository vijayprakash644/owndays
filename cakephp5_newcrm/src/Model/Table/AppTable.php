<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\I18n\FrozenTime;
use Cake\ORM\Table;
use Cakephp5Newcrm\Model\Behavior\SoftDeleteBehavior;

class AppTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                    'updated' => 'always',
                ],
            ],
        ]);

        $this->addBehavior('SoftDelete', [
            'className' => SoftDeleteBehavior::class,
        ]);
    }

    protected function normalizeDate(?string $value, bool $endOfDay = false): ?FrozenTime
    {
        if ($value === null || $value === '') {
            return null;
        }

        $time = FrozenTime::parse($value);
        if ($time && $endOfDay) {
            $time = $time->endOfDay();
        }

        return $time;
    }
}
