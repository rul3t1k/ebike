<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Форма регистрации нового клиента.
 */
class SignupForm extends Model
{
    public $email;
    public $phone;
    public $password;
    public $password_repeat;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'password', 'password_repeat'], 'required'],
            ['email', 'trim'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже зарегистрирован.'],
            ['phone', 'trim'],
            ['phone', 'string', 'max' => 20],
            ['password', 'string', 'min' => 6, 'tooShort' => 'Пароль должен быть не короче 6 символов.'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'email' => 'Email',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
        ];
    }

    /**
     * Создаёт пользователя с ролью "user" и хэширует пароль.
     * @return User|null
     */
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $role = Role::findOne(['name' => 'user']);

        $user = new User();
        $user->email = $this->email;
        $user->phone = $this->phone;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->role_id = $role ? $role->id : 2;

        return $user->save() ? $user : null;
    }
}