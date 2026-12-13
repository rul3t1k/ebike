<?php

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

use yii\helpers\Html;

$this->title = 'Редактирование заявки №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявка №' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="rental-update">

    <h1 class="section-title mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <?= $this->render('_form', [
                'model' => $model,
                'bikes' => $bikes,
                'statuses' => $statuses,
                'users' => $users,
            ]) ?>
        </div>
    </div>

</div>
