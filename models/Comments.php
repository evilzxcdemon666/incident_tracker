<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $incident_id
 * @property int    $user_id
 * @property string $comment
 * @property string $created_at
 */
class Comments extends ActiveRecord
{
    public static function tableName()
    {
        return 'comments';
    }

    public function rules()
    {
        return [
            [['incident_id', 'user_id', 'comment'], 'required'],
            [['incident_id', 'user_id'], 'integer'],
            [['comment'], 'string'],
            [['created_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id'          => 'ID',
            'incident_id' => 'Инцидент',
            'user_id'     => 'Пользователь',
            'comment'     => 'Комментарий',
            'created_at'  => 'Создан',
        ];
    }

    public function getIncident()
    {
        return $this->hasOne(Incidents::class, ['id' => 'incident_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getText()
    {
        return $this->comment;
    }

    public function setText($value)
    {
        $this->comment = $value;
    }
}
