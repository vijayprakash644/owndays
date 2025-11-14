<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class CallbacksTable extends AppTable
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('callbacks');
        $this->setDisplayField('phone');
        $this->setPrimaryKey('id');

        $this->belongsTo('Customers', [
            'className' => CustomersTable::class,
            'foreignKey' => 'customer_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('CreatedUsers', [
            'className' => UsersTable::class,
            'foreignKey' => 'created_user_id',
            'propertyName' => 'creator',
        ]);

        $this->belongsTo('UpdatedUsers', [
            'className' => UsersTable::class,
            'foreignKey' => 'updated_user_id',
            'propertyName' => 'editor',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('customer_id')
            ->requirePresence('customer_id', 'create')
            ->notEmptyString('customer_id', '顧客IDは必須です。');

        $validator
            ->dateTime('callback_datetime')
            ->requirePresence('callback_datetime', 'create')
            ->notEmptyDateTime('callback_datetime', 'コールバック日時を入力してください。');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 200)
            ->requirePresence('phone', 'create')
            ->notEmptyString('phone', '電話番号は必須です。入力してください。');

        $validator
            ->integer('is_done')
            ->allowEmptyString('is_done');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules
            ->add($rules->existsIn(['customer_id'], 'Customers'))
            ->add($rules->existsIn(['created_user_id'], 'CreatedUsers'), ['allowNullableNulls' => true])
            ->add($rules->existsIn(['updated_user_id'], 'UpdatedUsers'), ['allowNullableNulls' => true]);

        return $rules;
    }

    public function findPending(Query $query, array $options): Query
    {
        $query
            ->contain(['Customers'])
            ->where([
                $this->getAlias() . '.deleted IS' => null,
                $this->getAlias() . '.is_done' => 0,
            ])
            ->orderBy([
                $this->getAlias() . '.callback_datetime' => 'ASC',
            ]);

        return $query;
    }

    public function findRecent(Query $query, array $options): Query
    {
        return $query
            ->contain(['Customers'])
            ->where([$this->getAlias() . '.deleted IS' => null])
            ->orderBy([$this->getAlias() . '.created' => 'DESC']);
    }
}
