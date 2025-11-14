<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\Database\Expression\QueryExpression;
use Cake\I18n\FrozenTime;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class ContactsTable extends AppTable
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('contacts');
        $this->setDisplayField('summary');
        $this->setPrimaryKey('id');

        $this->belongsTo('Customers', [
            'className' => CustomersTable::class,
            'foreignKey' => 'customer_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('MtStatuses', [
            'className' => MtStatusesTable::class,
            'foreignKey' => 'status',
            'joinType' => 'LEFT',
        ]);

        $this->belongsTo('Queues', [
            'className' => MtQueuesTable::class,
            'foreignKey' => 'queue_name',
            'bindingKey' => 'item_name',
            'propertyName' => 'queue',
            'joinType' => 'LEFT',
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
            ->integer('status')
            ->requirePresence('status', 'create')
            ->notEmptyString('status', 'ステータスは必須です。選択してください。');

        $validator
            ->scalar('summary')
            ->maxLength('summary', 1000)
            ->requirePresence('summary', 'create')
            ->notEmptyString('summary', '概要は必須です。入力してください。');

        $validator
            ->scalar('detail')
            ->maxLength('detail', 1000)
            ->requirePresence('detail', 'create')
            ->notEmptyString('detail', '対応内容は必須です。入力してください。');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules
            ->add($rules->existsIn(['customer_id'], 'Customers'))
            ->add($rules->existsIn(['status'], 'MtStatuses'))
            ->add($rules->existsIn(['created_user_id'], 'CreatedUsers'), ['allowNullableNulls' => true])
            ->add($rules->existsIn(['updated_user_id'], 'UpdatedUsers'), ['allowNullableNulls' => true]);

        return $rules;
    }

    public function findSearch(Query $query, array $options): Query
    {
        $filters = $options['filters'] ?? [];
        $alias = $this->getAlias();

        $query
            ->contain(['Customers', 'MtStatuses', 'Queues', 'CreatedUsers', 'UpdatedUsers'])
            ->innerJoinWith('Customers')
            ->where([$alias . '.deleted IS' => null]);

        $tel = $filters['tel'] ?? $filters['s_tel_only'] ?? null;
        if (!empty($tel)) {
            $like = '%' . trim($tel) . '%';
            $query->where(function (QueryExpression $exp) use ($like) {
                return $exp->or_([
                    'Customers.tel_only LIKE' => $like,
                    'Customers.tel LIKE' => $like,
                    'Customers.phone_only LIKE' => $like,
                    'Customers.phone LIKE' => $like,
                ]);
            });
        }

        $nameKj = $filters['name_kj'] ?? $filters['s_name_kj'] ?? null;
        if (!empty($nameKj)) {
            $query->where(['Customers.name_kj LIKE' => '%' . trim($nameKj) . '%']);
        }

        $nameKn = $filters['name_kn'] ?? $filters['s_name_kn'] ?? null;
        if (!empty($nameKn)) {
            $query->where(['Customers.name_kn LIKE' => '%' . trim($nameKn) . '%']);
        }

        $addr = $filters['address'] ?? $filters['s_addr'] ?? null;
        if (!empty($addr)) {
            $like = '%' . trim($addr) . '%';
            $query->where(function (QueryExpression $exp) use ($like) {
                return $exp->or_([
                    'Customers.zip_cd LIKE' => $like,
                    'Customers.addr1 LIKE' => $like,
                    'Customers.addr2 LIKE' => $like,
                    'Customers.addr3 LIKE' => $like,
                ]);
            });
        }

        $createdUsers = $filters['created_user_id'] ?? $filters['s_created_user_id'] ?? null;
        if (!empty($createdUsers)) {
            $ids = array_filter((array)$createdUsers, 'strlen');
            if ($ids) {
                $query->where([$alias . '.created_user_id IN' => $ids]);
            }
        }

        $status = $filters['status'] ?? $filters['s_status'] ?? null;
        if (!empty($status)) {
            $ids = array_filter((array)$status, 'strlen');
            if ($ids) {
                $query->where([$alias . '.status IN' => $ids]);
            }
        }

        $summary = $filters['summary'] ?? $filters['s_summary'] ?? null;
        if (!empty($summary)) {
            $query->where([$alias . '.summary LIKE' => '%' . trim($summary) . '%']);
        }

        $detail = $filters['detail'] ?? $filters['s_detail'] ?? null;
        if (!empty($detail)) {
            $query->where([$alias . '.detail LIKE' => '%' . trim($detail) . '%']);
        }

        $queueName = $filters['queue_name'] ?? null;
        if (!empty($queueName)) {
            $query->where([$alias . '.queue_name' => $queueName]);
        }

        $createdFrom = $this->normalizeDate($filters['created_from'] ?? $filters['s_date_from_create'] ?? null);
        if ($createdFrom instanceof FrozenTime) {
            $query->where([$alias . '.created >=' => $createdFrom]);
        }

        $createdTo = $this->normalizeDate($filters['created_to'] ?? $filters['s_date_to_create'] ?? null, true);
        if ($createdTo instanceof FrozenTime) {
            $query->where([$alias . '.created <=' => $createdTo]);
        }

        $updatedFrom = $this->normalizeDate($filters['updated_from'] ?? $filters['s_date_from_update'] ?? null);
        if ($updatedFrom instanceof FrozenTime) {
            $query->where([$alias . '.updated >=' => $updatedFrom]);
        }

        $updatedTo = $this->normalizeDate($filters['updated_to'] ?? $filters['s_date_to_update'] ?? null, true);
        if ($updatedTo instanceof FrozenTime) {
            $query->where([$alias . '.updated <=' => $updatedTo]);
        }

        return $query->orderBy([
            $alias . '.updated' => 'DESC',
            $alias . '.created' => 'ASC',
        ]);
    }
}
