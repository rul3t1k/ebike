<?php

/** @var yii\web\View $this */
/** @var app\models\RentalSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\bootstrap4\LinkPager;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$isAdmin = Yii::$app->user->identity->isAdmin();

$this->title = $isAdmin ? 'Все заявки на аренду' : 'Мои заявки';
$this->params['breadcrumbs'][] = $this->title;

$columns = [
    ['attribute' => 'id', 'label' => '№'],
];

// Колонку «Пользователь» видит только администратор
if ($isAdmin) {
    $columns[] = [
        'attribute' => 'user_id',
        'label' => 'Пользователь',
        'value' => function ($model) {
            return $model->user ? $model->user->email : null;
        },
    ];
}

$columns[] = [
    'attribute' => 'bike_id',
    'label' => 'Электровелосипед',
    'value' => function ($model) {
        return $model->bike ? $model->bike->name : null;
    },
];
$columns[] = [
    'attribute' => 'status_id',
    'label' => 'Статус',
    'value' => function ($model) {
        return $model->status ? $model->status->status : null;
    },
];
$columns[] = [
    'attribute' => 'start_time',
    'label' => 'Начало',
    'format' => ['datetime', 'php:d.m.Y H:i'],
];
$columns[] = [
    'attribute' => 'end_time',
    'label' => 'Окончание',
    'format' => ['datetime', 'php:d.m.Y H:i'],
];
$columns[] = ['class' => ActionColumn::class];
?>
<div class="rental-index">

    <h1 class="section-title mb-3"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Новая заявка', ['create'], ['class' => 'btn btn-cta']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered bg-white'],
        'layout' => "{summary}\n<div class=\"table-responsive\">{items}</div>\n{pager}",
        'summary' => 'Показано {begin}–{end} из {totalCount}',
        'emptyText' => 'Заявок пока нет.',
        'pager' => ['class' => LinkPager::class],
        'columns' => $columns,
    ]) ?>

</div>