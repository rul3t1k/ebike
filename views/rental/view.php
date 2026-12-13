<?php

/** @var yii\web\View $this */
/** @var app\models\Rental $model */

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Заявка №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="rental-view">

    <h1 class="section-title mb-4"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Удалить эту заявку?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => $model->user ? $model->user->email : null,
            ],
            [
                'attribute' => 'bike_id',
                'label' => 'Электровелосипед',
                'value' => $model->bike ? $model->bike->name : null,
            ],
            [
                'attribute' => 'status_id',
                'label' => 'Статус аренды',
                'value' => $model->status ? $model->status->status : null,
            ],
            ['attribute' => 'start_time', 'label' => 'Начало аренды'],
            ['attribute' => 'end_time', 'label' => 'Окончание аренды'],
        ],
    ]) ?>

</div>