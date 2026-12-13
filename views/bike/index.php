<?php

/** @var yii\web\View $this */
/** @var app\models\BikeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\BikeType[] $types */

use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\LinkPager;
use yii\helpers\Html;
use yii\widgets\ListView;

$this->title = 'Каталог электровелосипедов';
$this->params['fullWidth'] = true; // секции на всю ширину, как на главной
?>

<!-- Заголовок страницы -->
<section class="page-head">
    <div class="container">
        <?= Breadcrumbs::widget([
            'homeLink' => ['label' => 'Главная', 'url' => Yii::$app->homeUrl],
            'links' => ['Каталог велосипедов'],
        ]) ?>
        <h1 class="section-title"><?= Html::encode($this->title) ?></h1>
        <p class="section-lead">
            Выберите подходящую модель для лесных троп, парков или длительных прогулок.
            Шлем, замок и инструктаж перед стартом уже включены.
        </p>
    </div>
</section>

<!-- Фильтр по типу велосипеда + список -->
<section class="pb-5">
    <div class="container">

        <div class="filter-bar">
            <div>
                <?= Html::a('Все модели', ['index'], [
                    'class' => 'filter-chip' . (empty($searchModel->type_id) ? ' active' : ''),
                ]) ?>
                <?php foreach ($types as $type): ?>
                    <?= Html::a(Html::encode($type->type), ['index', 'BikeSearch[type_id]' => $type->id], [
                        'class' => 'filter-chip' . ($searchModel->type_id == $type->id ? ' active' : ''),
                    ]) ?>
                <?php endforeach; ?>
            </div>
            <span class="count">Найдено: <?= $dataProvider->getTotalCount() ?></span>
        </div>

        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_card',
            'options' => ['class' => 'catalog-list'],
            'itemOptions' => ['class' => 'col-12 col-md-6 col-lg-4'],
            'layout' => "<div class=\"row g-4\">{items}</div>\n<div class=\"mt-4\">{pager}</div>",
            'pager' => ['class' => LinkPager::class],
            'emptyText' => 'Велосипедов этого типа пока нет.',
        ]) ?>

    </div>
</section>

<!-- Призыв к действию -->
<section class="eco-cta">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
            <div>
                <h2 class="section-title">Нужна помощь с выбором модели?</h2>
                <p class="section-lead mb-0">Оставьте заявку — подберём велосипед под ваш рост и выбранную эко-тропу.</p>
            </div>
            <?= Html::a('Оставить заявку', ['/rental/create'], ['class' => 'btn btn-cta btn-lg']) ?>
        </div>
    </div>
</section>
