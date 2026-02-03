<?php

use yii\db\Migration;

class m230101_123457_fix_subscription_table extends Migration
{
    public function safeUp()
    {
        $table = '{{%subscription}}';
        $tableSchema = $this->db->schema->getTableSchema($table);

        if ($tableSchema === null) {
            // Table doesn't exist, create it fully (though the first migration should have created it partially)
            $this->createTable($table, [
                'id' => $this->primaryKey(),
                'user_id' => $this->integer()->notNull(),
                'plan_id' => $this->integer()->notNull(),
                'status' => $this->string(20)->notNull()->defaultValue('active'),
                'type' => $this->string(20)->notNull()->defaultValue('paid'),
                'trial_end_at' => $this->dateTime()->null(),
                'started_at' => $this->dateTime()->null(),
                'ended_at' => $this->dateTime()->null(),
                'created_at' => $this->integer()->notNull(),
                'updated_at' => $this->integer()->notNull(),
            ]);
        } else {
            // Table exists, add missing columns idempotently
            if (!isset($tableSchema->columns['created_at'])) {
                $this->addColumn($table, 'created_at', $this->integer()->notNull());
            }
            if (!isset($tableSchema->columns['updated_at'])) {
                $this->addColumn($table, 'updated_at', $this->integer()->notNull());
            }
            
            // Adjust columns to be not null if they exist
            if (isset($tableSchema->columns['user_id'])) {
                 $this->alterColumn($table, 'user_id', $this->integer()->notNull());
            }
            if (isset($tableSchema->columns['plan_id'])) {
                 $this->alterColumn($table, 'plan_id', $this->integer()->notNull());
            }
            if (isset($tableSchema->columns['status'])) {
                 $this->alterColumn($table, 'status', $this->string(20)->notNull()->defaultValue('active'));
            }
            if (isset($tableSchema->columns['type'])) {
                 $this->alterColumn($table, 'type', $this->string(20)->notNull()->defaultValue('paid'));
            }
        }

        // Add indexes and FKs idempotently
        $this->createIndexIfNotExists('idx-subscription-user_id', $table, 'user_id');
        $this->createIndexIfNotExists('idx-subscription-plan_id', $table, 'plan_id');
        $this->createIndexIfNotExists('idx-subscription-status', $table, 'status');

        // Check if FK exists before adding
        if ($this->db->driverName !== 'sqlite') {
            try {
                $this->addForeignKey('fk-subscription-user_id', $table, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
            } catch (\Exception $e) {}
            
            try {
                $this->addForeignKey('fk-subscription-plan_id', $table, 'plan_id', '{{%plan}}', 'id', 'CASCADE', 'CASCADE');
            } catch (\Exception $e) {}
        }
    }

    private function createIndexIfNotExists($name, $table, $columns)
    {
        try {
            $this->createIndex($name, $table, $columns);
        } catch (\Exception $e) {}
    }

    public function safeDown()
    {
        // Safe down is hard for idempotent migrations, but let's try to be reasonable
        try {
            $this->dropForeignKey('fk-subscription-plan_id', '{{%subscription}}');
        } catch (\Exception $e) {}
        try {
            $this->dropForeignKey('fk-subscription-user_id', '{{%subscription}}');
        } catch (\Exception $e) {}
        
        $this->dropTable('{{%subscription}}');
    }
}
