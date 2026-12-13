<?php

/** @var yii\web\View $this */
/** @var app\models\Bike $model */

use yii\helpers\Html;

// Связи type и status создаются Gii автоматически из внешних ключей
$typeName = $model->type ? $model->type->type : '—';
$statusName = $model->status ? $model->status->status : '—';

// В поле image хранится имя файла из web/images, например bike-city.jpg
$image = $model->image ?: 'bike-city.jpg';

// чередуем цвет бейджа типа (зелёный / голубой)
$tone = ($model->type_id % 2) ? 'green' : 'sky';
?>

<article class="eco-card">
    <?= Html::img('@web/images/' . $image, ['alt' => $model->name, 'class' => 'eco-card__img']) ?>

    <div class="eco-card__body">
        <div class="d-flex align-items-start justify-content-between gap-2">
            <h2 class="eco-card__title mb-0"><?= Html::encode($model->name) ?></h2>
            <span class="badge-soft badge-soft--<?= $tone ?>"><?= Html::encode($typeName) ?></span>
        </div>
        <p class="route-meta">
            <span><span class="material-symbols-outlined">verified</span> <?= Html::encode($statusName) ?></span>
        </p>
    </div>

    <div class="eco-card__footer eco-card__footer--line">
        <?= Html::a('Подробнее', ['view', 'id' => $model->id], ['class' => 'link-more']) ?>
        <?= Html::a('Забронировать', ['/rental/create', 'bike_id' => $model->id], ['class' => 'btn btn-cta btn-sm']) ?>
    </div>
</article>
