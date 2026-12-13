<?php

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var array $types */
/** @var array $statuses */

use yii\helpers\Html;

$this->title = 'Добавить велосипед';
$this->params['breadcrumbs'][] = ['label' => 'Каталог велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-create">

    <h1 class="section-title mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <?= $this->render('_form', [
                'model' => $model,
                'types' => $types,
                'statuses' => $statuses,
            ]) ?>
        </div>
    </div>

</div>