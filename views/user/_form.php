<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $roles */
?>

<div class="user-form form-card">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Email') ?>

    <?= $form->field($model, 'password_hash')->passwordInput(['maxlength' => true])->label('Пароль') ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->label('Телефон') ?>

    <?= $form->field($model, 'role_id')->dropDownList(
        $roles,
        ['prompt' => 'Выберите роль']
    )->label('Роль') ?>

    <div class="form-group mb-0">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-cta btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
