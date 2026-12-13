<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $types */
/** @var array $statuses */
?>

<div class="bike-form form-card">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true])->label('Название') ?>

    <div class="row">
        <div class="col-sm-6">
            <?= $form->field($model, 'type_id')->dropDownList(
                $types,
                ['prompt' => 'Выберите тип']
            )->label('Тип электровелосипеда') ?>
        </div>
        <div class="col-sm-6">
            <?= $form->field($model, 'status_id')->dropDownList(
                $statuses,
                ['prompt' => 'Выберите статус']
            )->label('Статус велосипеда') ?>
        </div>
    </div>

    <?= $form->field($model, 'image')->textInput(['maxlength' => true])
        ->hint('Имя файла из папки web/images, например bike-city.jpg')
        ->label('Фото') ?>

    <div class="form-group mb-0">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-cta btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
