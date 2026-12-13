<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * RentalSearch: поиск и фильтрация заявок для GridView.
 * Обычный пользователь видит только свои заявки, администратор — все.
 */
class RentalSearch extends Rental
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id', 'bike_id', 'status_id'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * @param array $params
     * @param string|null $formName
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Rental::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        // Фильтр по роли ставим ДО проверки формы поиска,
        // чтобы обычный пользователь не увидел чужие заявки ни при каких условиях
        $currentUser = Yii::$app->user->identity;
        if ($currentUser && !$currentUser->isAdmin()) {
            $query->andWhere(['user_id' => $currentUser->id]);
        }

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'bike_id' => $this->bike_id,
            'status_id' => $this->status_id,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
        ]);

        return $dataProvider;
    }
}