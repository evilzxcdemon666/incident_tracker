<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m261204_084925_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'email' => $this->string()->notNull(),
            'password'=> $this->string()->notNull(),
            'role' => $this->boolean()->defaultValue(false),

        ]);

         $this->insert('user', [
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Yii::$app->security->generatePasswordHash('123123'),
            'role' => 1,
        ]);
    }
    

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
        $this->delete('user', ['email' => ['admin@admin.com']]);
    }
}
