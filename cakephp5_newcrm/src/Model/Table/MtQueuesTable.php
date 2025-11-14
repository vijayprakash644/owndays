<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\ORM\Query;
use Cake\Validation\Validator;

class MtQueuesTable extends AppTable
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('mt_queues');
        $this->setDisplayField('item_name');
        $this->setPrimaryKey('id');

        $this->hasMany('Contacts', [
            'className' => ContactsTable::class,
            'foreignKey' => 'queue_name',
            'bindingKey' => 'item_name',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('item_name')
            ->maxLength('item_name', 200)
            ->requirePresence('item_name', 'create')
            ->notEmptyString('item_name', '名称は必須です。入力してください。');

        $validator
            ->integer('active_flg')
            ->requirePresence('active_flg', 'create')
            ->notEmptyString('active_flg', '有効無効は必須です。選択してください。');

        return $validator;
    }

    public function findActive(Query $query, array $options): Query
    {
        return $query->where([
            $this->getAlias() . '.deleted IS' => null,
            $this->getAlias() . '.active_flg' => 1,
        ])->orderBy([$this->getAlias() . '.disp_cd' => 'ASC']);
    }
}
