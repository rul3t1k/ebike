<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "rental".
 *
 * @property int $id
 * @property int $user_id
 * @property int $bike_id
 * @property string $start_time
 * @property string $end_time
 * @property int $status_id
 *
 * @property Bike $bike
 * @property RentalStatus $status
 * @property User $user
 */
class Rental extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rental';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'bike_id', 'start_time', 'end_time', 'status_id'], 'required'],
            [['user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
            [['bike_id'], 'exist', 'skipOnError' => true, 'targetClass' => Bike::className(), 'targetAttribute' => ['bike_id' => 'id']],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => RentalStatus::className(), 'targetAttribute' => ['status_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
            ['end_time', 'validateDates'],
        ];
    }

    public function validateDates($attribute, $params)
        {
            if ($this->start_time && $this->end_time
                && strtotime($this->end_time) <= strtotime($this->start_time)) {
                $this->addError('end_time', 'Окончание аренды должно быть позже начала.');
            }
        }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
{
    return [
        'id' => 'ID',
        'user_id' => 'Пользователь',
        'bike_id' => 'Электровелосипед',
        'start_time' => 'Начало аренды',
        'end_time' => 'Окончание аренды',
        'status_id' => 'Статус аренды',
    ];
}

    /**
     * Gets query for [[Bike]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBike()
    {
        return $this->hasOne(Bike::className(), ['id' => 'bike_id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(RentalStatus::className(), ['id' => 'status_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
