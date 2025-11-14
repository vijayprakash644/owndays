<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Behavior;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\I18n\FrozenTime;
use Cake\ORM\Behavior;
use Cake\ORM\Query;

class SoftDeleteBehavior extends Behavior
{
    protected array $_defaultConfig = [
        'field' => 'deleted',
        'userField' => 'deleted_user_id',
        'restoreValue' => null,
    ];

    public function beforeDelete(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        if ($options['hardDelete'] ?? false) {
            return;
        }

        $deletedBy = $options['deletedBy'] ?? null;
        if ($this->softDelete($entity, $deletedBy)) {
            $event->stopPropagation();
            $event->setResult(false);
        }
    }

    public function softDelete(EntityInterface $entity, ?int $deletedBy = null): bool
    {
        $field = $this->getConfig('field');
        $userField = $this->getConfig('userField');

        $entity->set($field, FrozenTime::now());
        if ($deletedBy !== null && $userField) {
            $entity->set($userField, $deletedBy);
        }

        return (bool)$this->_table->save($entity, [
            'checkRules' => false,
            'checkExisting' => false,
        ]);
    }

    public function restore(EntityInterface $entity): bool
    {
        $field = $this->getConfig('field');
        $entity->set($field, $this->getConfig('restoreValue'));

        if ($userField = $this->getConfig('userField')) {
            $entity->set($userField, null);
        }

        return (bool)$this->_table->save($entity, [
            'checkRules' => false,
            'checkExisting' => false,
        ]);
    }

    public function findWithTrashed(Query $query, array $options): Query
    {
        return $query;
    }

    public function findOnlyTrashed(Query $query, array $options): Query
    {
        $alias = $this->_table->getAlias();
        $field = $this->getConfig('field');

        return $query->where(function ($exp) use ($alias, $field) {
            return $exp->isNotNull(sprintf('%s.%s', $alias, $field));
        });
    }
}
