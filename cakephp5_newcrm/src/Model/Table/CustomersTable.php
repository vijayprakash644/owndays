<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\Database\Expression\QueryExpression;
use Cake\I18n\FrozenTime;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class CustomersTable extends AppTable
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('customers');
        $this->setDisplayField('disp_no');
        $this->setPrimaryKey('id');

        $this->hasMany('Contacts', [
            'className' => ContactsTable::class,
            'foreignKey' => 'customer_id',
        ]);

        $this->hasMany('Callbacks', [
            'className' => CallbacksTable::class,
            'foreignKey' => 'customer_id',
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
            ->scalar('disp_no')
            ->maxLength('disp_no', 200)
            ->requirePresence('disp_no', 'create')
            ->notEmptyString('disp_no', 'No.は必須です。入力してください。');

        $validator
            ->scalar('zip_cd')
            ->maxLength('zip_cd', 8)
            ->requirePresence('zip_cd', 'create')
            ->notEmptyString('zip_cd', '郵便番号は必須です。入力してください。');

        $validator
            ->scalar('addr1')
            ->maxLength('addr1', 100)
            ->requirePresence('addr1', 'create')
            ->notEmptyString('addr1', '住所1は必須です。入力してください。');

        $validator
            ->scalar('tel_only')
            ->maxLength('tel_only', 20)
            ->requirePresence('tel_only', 'create')
            ->notEmptyString('tel_only', '電話番号（-無）は必須です。入力してください。');

        $validator
            ->scalar('tel')
            ->maxLength('tel', 20)
            ->allowEmptyString('tel');

        $validator
            ->scalar('phone_only')
            ->maxLength('phone_only', 20)
            ->allowEmptyString('phone_only');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 20)
            ->allowEmptyString('phone');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['disp_no'], 'No.は既に登録されています。'));

        return $rules;
    }

    public function findSearch(Query $query, array $options): Query
    {
        $filters = $options['filters'] ?? [];
        $alias = $this->getAlias();

        $query->where([$alias . '.deleted IS' => null]);

        $tel = $filters['tel'] ?? $filters['s_tel_only_cu'] ?? null;
        if (!empty($tel)) {
            $like = '%' . trim($tel) . '%';
            $query->where(function (QueryExpression $exp) use ($alias, $like) {
                return $exp->or_([
                    sprintf('%s.tel_only LIKE', $alias) => $like,
                    sprintf('%s.tel LIKE', $alias) => $like,
                    sprintf('%s.phone_only LIKE', $alias) => $like,
                    sprintf('%s.phone LIKE', $alias) => $like,
                ]);
            });
        }

        $nameKj = $filters['name_kj'] ?? $filters['s_name_kj_cu'] ?? null;
        if (!empty($nameKj)) {
            $query->where([$alias . '.name_kj LIKE' => '%' . trim($nameKj) . '%']);
        }

        $nameKn = $filters['name_kn'] ?? $filters['s_name_kn_cu'] ?? null;
        if (!empty($nameKn)) {
            $query->where([$alias . '.name_kn LIKE' => '%' . trim($nameKn) . '%']);
        }

        $dispNo = $filters['disp_no'] ?? $filters['s_no_cu'] ?? null;
        if (!empty($dispNo)) {
            $query->where([$alias . '.disp_no LIKE' => '%' . trim($dispNo) . '%']);
        }

        $id = $filters['id'] ?? $filters['s_id_cu'] ?? null;
        if (!empty($id)) {
            $query->where([$alias . '.id LIKE' => '%' . trim($id) . '%']);
        }

        $addr = $filters['address'] ?? $filters['s_addr_cu'] ?? null;
        if (!empty($addr)) {
            $like = '%' . trim($addr) . '%';
            $query->where(function (QueryExpression $exp) use ($alias, $like) {
                return $exp->or_([
                    sprintf('%s.zip_cd LIKE', $alias) => $like,
                    sprintf('%s.addr1 LIKE', $alias) => $like,
                    sprintf('%s.addr2 LIKE', $alias) => $like,
                    sprintf('%s.addr3 LIKE', $alias) => $like,
                ]);
            });
        }

        foreach (['ex1', 'ex2', 'ex3'] as $key) {
            $value = $filters[$key] ?? $filters['s_' . $key] ?? null;
            if (!empty($value)) {
                $query->where([$alias . '.' . $key . ' LIKE' => '%' . trim((string)$value) . '%']);
            }
        }

        $createdFrom = $this->normalizeDate($filters['created_from'] ?? $filters['s_date_from_create_cu'] ?? null);
        if ($createdFrom instanceof FrozenTime) {
            $query->where([$alias . '.created >=' => $createdFrom]);
        }

        $createdTo = $this->normalizeDate($filters['created_to'] ?? $filters['s_date_to_create_cu'] ?? null, true);
        if ($createdTo instanceof FrozenTime) {
            $query->where([$alias . '.created <=' => $createdTo]);
        }

        return $query;
    }
}
