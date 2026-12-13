<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Управление велосипедами';
$this->params['breadcrumbs'][] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-admin">

    <h1 class="section-title mb-3"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить велосипед', ['create'], ['class' => 'btn btn-cta']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered bg-white'],
        'columns' => [
            'id',
            ['attribute' => 'name', 'label' => 'Название'],
            ['attribute' => 'type_id', 'label' => 'Тип', 'value' => 'type.type'],
            ['attribute' => 'status_id', 'label' => 'Статус', 'value' => 'status.status'],
            ['attribute' => 'image', 'label' => 'Фото'],
            ['class' => ActionColumn::class],
        ],
    ]) ?>

</div>