<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%incidents}}`.
 */
class m261204_084948_create_incidents_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%incidents}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'description' => $this->text()->notNull(),
            'status' => $this->string()->notNull(),
            'priority' => $this->string()->notNull(),
            'created_at' => $this->dateTime(),
            'updated_at' => $this->dateTime(),
        ]);

        $this->addForeignKey('fk-incidents-user_id', 'incidents', 'user_id', 'user', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%incidents}}');
        $this->dropForeignKey('fk-incidents-user_id', 'incidents');
    }
}
