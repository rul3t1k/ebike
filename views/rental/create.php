<?php

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

use yii\helpers\Html;

$this->title = 'Заявка на аренду электровелосипеда';
$this->params['breadcrumbs'][] = ['label' => 'Оформление аренды'];
?>
<div class="rental-create">

    <h1 class="section-title"><?= Html::encode($this->title) ?></h1>
    <p class="section-lead mb-4">
        Заполнение займёт 2 минуты. Оплата — на месте перед стартом, без залога и предоплаты.
    </p>

    <div class="row">
        <div class="col-lg-8">
            <?= $this->render('_form', [
                'model' => $model,
                'bikes' => $bikes,
                'statuses' => $statuses,
                'users' => $users,
            ]); ?>
        </div>
    </div>

</div>
