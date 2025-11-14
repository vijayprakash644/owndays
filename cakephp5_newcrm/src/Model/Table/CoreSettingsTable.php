<?php
declare(strict_types=1);

namespace Cakephp5Newcrm\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\Validation\Validator;

class CoreSettingsTable extends AppTable
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('core_settings');
        $this->setDisplayField('host_name');
        $this->setPrimaryKey('id');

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
            ->integer('ccid')
            ->requirePresence('ccid', 'create')
            ->notEmptyString('ccid', 'CCIDを入力してください。');

        $validator
            ->integer('dnc_lead_id')
            ->requirePresence('dnc_lead_id', 'create')
            ->notEmptyString('dnc_lead_id', 'DNCデフォルトリードIDを入力してください。');

        foreach (['voicelog_url', 'dnc_api_url', 'ch_api_url', 'dial_api_url'] as $field) {
            $validator
                ->scalar($field)
                ->maxLength($field, 200)
                ->requirePresence($field, 'create')
                ->notEmptyString($field, sprintf('%s は必須です。', strtoupper($field)));
        }

        $validator
            ->integer('ameyo_alert_enabled')
            ->requirePresence('ameyo_alert_enabled', 'create')
            ->notEmptyString('ameyo_alert_enabled');

        $validator
            ->integer('callback_notice_time')
            ->requirePresence('callback_notice_time', 'create')
            ->notEmptyString('callback_notice_time');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules
            ->add($rules->existsIn(['created_user_id'], 'CreatedUsers'), ['allowNullableNulls' => true])
            ->add($rules->existsIn(['updated_user_id'], 'UpdatedUsers'), ['allowNullableNulls' => true]);

        return $rules;
    }
}
