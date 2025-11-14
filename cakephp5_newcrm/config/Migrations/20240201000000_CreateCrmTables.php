<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateCrmTables extends AbstractMigration
{
    public function change(): void
    {
        if (!$this->hasTable('customers')) {
            $this->table('customers')
                ->addColumn('disp_no', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('zip_cd', 'string', ['limit' => 8, 'null' => false])
                ->addColumn('addr1', 'string', ['limit' => 100, 'null' => false])
                ->addColumn('addr2', 'string', ['limit' => 200, 'null' => true])
                ->addColumn('addr3', 'string', ['limit' => 200, 'null' => true])
                ->addColumn('name_kj', 'string', ['limit' => 100, 'null' => true])
                ->addColumn('name_kn', 'string', ['limit' => 100, 'null' => true])
                ->addColumn('tel_only', 'string', ['limit' => 20, 'null' => false])
                ->addColumn('tel', 'string', ['limit' => 20, 'null' => true])
                ->addColumn('phone_only', 'string', ['limit' => 20, 'null' => true])
                ->addColumn('phone', 'string', ['limit' => 20, 'null' => true])
                ->addColumn('birth', 'date', ['null' => true])
                ->addColumn('sex', 'string', ['limit' => 100, 'null' => true])
                ->addColumn('remark', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addColumn('ex1', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('ex2', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('ex3', 'string', ['limit' => 1000, 'null' => true])
                ->addIndex(['disp_no'], ['unique' => true, 'name' => 'idx_customers_disp_no'])
                ->create();
        }

        if (!$this->hasTable('contacts')) {
            $this->table('contacts')
                ->addColumn('customer_id', 'integer', ['null' => false])
                ->addColumn('status', 'integer', ['null' => false])
                ->addColumn('summary', 'string', ['limit' => 1000, 'null' => false])
                ->addColumn('detail', 'string', ['limit' => 1000, 'null' => false])
                ->addColumn('remark', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('callback_datetime', 'datetime', ['null' => true])
                ->addColumn('queue_name', 'string', ['limit' => 100, 'null' => true])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addIndex(['customer_id'])
                ->addIndex(['status'])
                ->addIndex(['created_user_id'])
                ->create();
        }

        if (!$this->hasTable('callbacks')) {
            $this->table('callbacks')
                ->addColumn('customer_id', 'integer', ['null' => false])
                ->addColumn('callback_datetime', 'datetime', ['null' => false])
                ->addColumn('phone', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('remark', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('is_done', 'integer', ['null' => false, 'default' => 0])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addIndex(['customer_id'])
                ->create();
        }

        if (!$this->hasTable('core_settings')) {
            $this->table('core_settings')
                ->addColumn('ccid', 'integer', ['null' => false])
                ->addColumn('host_name', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('dnc_lead_id', 'integer', ['null' => false])
                ->addColumn('voicelog_url', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('dnc_api_url', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('ch_api_url', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('dial_api_url', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('ameyo_alert_enabled', 'integer', ['null' => false, 'default' => 0])
                ->addColumn('callback_notice_time', 'integer', ['null' => false, 'default' => 0])
                ->addColumn('memo', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addColumn('limit', 'string', ['limit' => 255, 'null' => true])
                ->create();
        }

        if (!$this->hasTable('mt_queues')) {
            $this->table('mt_queues')
                ->addColumn('disp_cd', 'integer', ['null' => false])
                ->addColumn('item_name', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('item_memo', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('active_flg', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addIndex(['disp_cd'])
                ->create();
        }

        if (!$this->hasTable('mt_statuses')) {
            $this->table('mt_statuses')
                ->addColumn('disp_cd', 'integer', ['null' => false])
                ->addColumn('item_name', 'string', ['limit' => 200, 'null' => false])
                ->addColumn('item_memo', 'string', ['limit' => 1000, 'null' => true])
                ->addColumn('active_flg', 'integer', ['null' => false, 'default' => 1])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addIndex(['disp_cd'])
                ->create();
        }

        if (!$this->hasTable('users')) {
            $this->table('users')
                ->addColumn('disp_cd', 'string', ['limit' => 20, 'null' => false])
                ->addColumn('user_name', 'string', ['limit' => 100, 'null' => false])
                ->addColumn('auth', 'integer', ['null' => true])
                ->addColumn('loginid', 'string', ['limit' => 100, 'null' => false])
                ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
                ->addColumn('remark1', 'string', ['limit' => 200, 'null' => true])
                ->addColumn('remark2', 'string', ['limit' => 200, 'null' => true])
                ->addColumn('remark3', 'string', ['limit' => 200, 'null' => true])
                ->addColumn('created', 'datetime', ['null' => true])
                ->addColumn('created_user_id', 'integer', ['null' => false])
                ->addColumn('updated', 'datetime', ['null' => true])
                ->addColumn('updated_user_id', 'integer', ['null' => true])
                ->addColumn('deleted', 'datetime', ['null' => true])
                ->addColumn('deleted_user_id', 'integer', ['null' => true])
                ->addIndex(['loginid'], ['unique' => true, 'name' => 'idx_users_loginid'])
                ->create();
        }
    }
}
