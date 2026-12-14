<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class RegisterForm extends Model
{

    public $name;
    public $email;
    public $password;
    public $role = 0;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [

            [['name', 'password', 'email',], 'required'],
            ['email', 'email'],
            [['email'], 'unique', 'targetClass' => '\app\models\User', 'message' => 'Пользователь с такой почтой уже существует'],
            ['password', 'string'],
            ['role', 'in', 'range' => [0, 1]],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Имя'),
            'email' => Yii::t('app', 'Почта'),
            'password' => Yii::t('app', 'Пароль'),
            'role'     => 'Роль'
        ];
    }

    public function register()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->role = ((int) $this->role === 1) ? 2 : 0;
        $user->password = Yii::$app->security->generatePasswordHash($this->password);

        return $user->save();
    }
}
