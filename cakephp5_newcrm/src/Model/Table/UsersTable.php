<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class UsersTable extends AppTable
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('user_name');
        $this->setPrimaryKey('id');

        $this->hasMany('Customers', [
            'className' => CustomersTable::class,
            'foreignKey' => 'created_user_id',
        ]);

        $this->hasMany('Contacts', [
            'className' => ContactsTable::class,
            'foreignKey' => 'created_user_id',
        ]);

        $this->hasMany('Callbacks', [
            'className' => CallbacksTable::class,
            'foreignKey' => 'created_user_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('disp_cd')
            ->maxLength('disp_cd', 20)
            ->requirePresence('disp_cd', 'create')
            ->notEmptyString('disp_cd', '表示コードは必須です。');

        $validator
            ->scalar('user_name')
            ->maxLength('user_name', 100)
            ->requirePresence('user_name', 'create')
            ->notEmptyString('user_name', '氏名は必須です。');

        $validator
            ->scalar('loginid')
            ->maxLength('loginid', 100)
            ->requirePresence('loginid', 'create')
            ->notEmptyString('loginid', 'ログインIDは必須です。');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'パスワードは必須です。');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['loginid'], 'ログインIDは既に使用されています。'));

        return $rules;
    }

    public function findActive(Query $query, array $options): Query
    {
        return $query->where([$this->getAlias() . '.deleted IS' => null]);
    }
}
