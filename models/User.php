<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Модель таблицы "user".
 *
 * @property int $id
 * @property string $email
 * @property string $password_hash
 * @property string|null $phone
 * @property int $role_id
 *
 * @property Role $role
 * @property Rental[] $rentals
 */
class User extends ActiveRecord implements IdentityInterface
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['email', 'password_hash', 'role_id'], 'required', 'message'=>'Поле не должно быть пустым.'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique'],
            ['phone', 'string', 'max' => 20],
            ['role_id', 'integer'],
            ['role_id', 'exist', 'skipOnError' => true, 'targetClass' => Role::class, 'targetAttribute' => ['role_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'password_hash' => 'Пароль',
            'phone' => 'Телефон',
            'role_id' => 'Роль',
        ];
    }

    // ---------- Связи ----------

    public function getRole()
    {
        return $this->hasOne(Role::class, ['id' => 'role_id']);
    }

    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['user_id' => 'id']);
    }

    // ---------- IdentityInterface ----------

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // токены не используем
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null; // поля auth_key в таблице нет
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    // ---------- Вспомогательные методы ----------

    /**
     * Является ли пользователь администратором (роль с именем 'admin').
     */
    public function isAdmin()
    {
        return $this->role !== null && $this->role->name === 'admin';
    }

    /**
     * Поиск пользователя по email (используется при входе).
     */
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }

    /**
     * Сравнивает введённый пароль с хэшем из БД.
     */
    public function validatePassword($password)
    {
        
        if ($this->password_hash === $password) return $this->password_hash === $password;
        else return Yii::$app->security->validatePassword($password, $this->password_hash);
    }
}