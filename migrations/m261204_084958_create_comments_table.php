<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%comments}}`.
 */
class m261204_084958_create_comments_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%comments}}', [
            'id' => $this->primaryKey(),
            'incident_id' => $this->integer(),
            'user_id' => $this-> integer(),
            'comment' => $this->text(),
            'created_at' => $this->dateTime(),
        ]);


        $this->addForeignKey('fk-comments-user_id', 'comments', 'user_id', 'user', 'id', 'CASCADE');
        $this->addForeignKey('fk-comments-incident_id', 'comments', 'incident_id', 'incidents', 'id', 'CASCADE');
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%comments}}');
        $this->dropForeignKey('fk-comments-incident_id', 'comments');
        $this->dropForeignKey('fk-comments-user_id', 'comments');
    }
}
